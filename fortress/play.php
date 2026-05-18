<?php
session_start();
include '../function/function.php';

date_default_timezone_set('Asia/Tokyo');
ini_set('display_errors', 1);

if (!isset($_SESSION['login_mcid'])) {
    header('Location: ../login_form.php');
    exit();
}

$mcid = $_SESSION['login_mcid'];
$ts = date("Y/m/d H:i:s");
$ip = $_SERVER["REMOTE_ADDR"];
$current_session = session_id();

try {
    $pdo = new PDO('sqlite:../user.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('DB Error');
}

try {
    $pdo->beginTransaction();

    $stmt_user = $pdo->prepare("SELECT never FROM t_user WHERE mcid = :mcid");
    $stmt_user->execute([':mcid' => $mcid]);
    $user = $stmt_user->fetch();
    if (!$user) throw new Exception("User not found");
    $never = (int)$user['never'];

    $stmt_slot = $pdo->prepare("SELECT * FROM t_fortress WHERE mcid = :mcid");
    $stmt_slot->execute([':mcid' => $mcid]);
    $slot = $stmt_slot->fetch();
    if (!$slot) throw new Exception("Data not found");

    $situation = (int)$slot['situation'];
    $count = (int)$slot['count'];
    $role = $slot['role'];
    $get = (int)$slot['get'];
    $pt_red = (int)$slot['pt_red'];
    $pt_green = (int)$slot['pt_green'];
    $pt_blue = (int)$slot['pt_blue'];
    $lamp_red = (int)$slot['lamp_red'];
    $lamp_green = (int)$slot['lamp_green'];
    $lamp_blue = (int)$slot['lamp_blue'];
    $attack_g = (int)$slot['attack_g'];
    $bonus_get = (int)$slot['bonus_get'];
    // ★新設した CZ専用ステータス
    $cz_state = isset($slot['cz_state']) ? (int)$slot['cz_state'] : 0; 

    $consume_amount = ($situation <= 3) ? 300000 : 0;

    if ($consume_amount > 0 && $never < $consume_amount) {
        $pdo->rollBack();
        header('Location: ../shortage.php');
        exit();
    }

    $new_situation = $situation;
    $new_count = $count;
    $new_role = "None";
    $new_get = $get;
    $new_pt_red = $pt_red;
    $new_pt_green = $pt_green;
    $new_pt_blue = $pt_blue;
    $new_lamp_red = $lamp_red;
    $new_lamp_green = $lamp_green;
    $new_lamp_blue = $lamp_blue;
    $new_attack_g = $attack_g;
    $new_bonus_get = $bonus_get;
    $new_cz_state = $cz_state; // ★更新用変数
    
    $add_never = -$consume_amount;

    if ($situation == 7) {
        $win_rate = 25;
        $is_super = false;

        if (strpos($role, 'Red') !== false) {
            if ($lamp_red == 2) $is_super = true; elseif ($lamp_red == 1 && $win_rate < 60) $win_rate = 60;
        }
        if (strpos($role, 'Green') !== false) {
            if ($lamp_green == 2) $is_super = true; elseif ($lamp_green == 1 && $win_rate < 75) $win_rate = 75;
        }
        if (strpos($role, 'Blue') !== false) {
            if ($lamp_blue == 2) $is_super = true; elseif ($lamp_blue == 1 && $win_rate < 90) $win_rate = 90;
        }
        if ($role == 'AllStar') $is_super = true;
        if ($is_super) $win_rate = 100;

        if (random_int(1, 100) <= $win_rate) {
            $new_situation = 5;
            $new_attack_g = (random_int(1, 100) <= 5) ? 6 : 4; 
            $new_bonus_get = 0;
            $new_role = "Bonus";

            $new_lamp_red = random_int(0, 1);
            $new_lamp_green = random_int(0, 1);
            $new_lamp_blue = random_int(0, 1);
            if ($new_lamp_red==0 && $new_lamp_green==0 && $new_lamp_blue==0) $new_lamp_red = 1;
            if (random_int(1, 100) <= 10) {
                $r = random_int(1, 3);
                if($r==1) $new_lamp_red = 2; if($r==2) $new_lamp_green = 2; if($r==3) $new_lamp_blue = 2;
            }
        } else {
            $new_situation = 4;
            $new_role = "None";
        }
    } 
    else {
        $weight_list = [];

        if ($situation <= 3) {
            $weight_list = [
                'Replay' => 8977, 'Bell' => 13107, 'Red' => 1685, 'Green' => 1473, 'Blue' => 844, 
                'RedBlue' => 120, 'RedGreen' => 120, 'BlueGreen' => 120, 'AllStar' => 9, 'None' => 39081
            ];
            if ($situation > 0) $new_count--; 
        } elseif ($situation == 4) {
            $weight_list = [
                'Replay' => 8977, 'Bell' => 26214, 'Red' => 7650, 'Green' => 6687, 'Blue' => 3831, 
                'RedBlue' => 545, 'RedGreen' => 545, 'BlueGreen' => 545, 'AllStar' => 41, 'None' => 10461
            ];
            if ($get >= 300000000) {
                $weight_list['Red'] *= 2; $weight_list['Green'] *= 2; $weight_list['Blue'] *= 2; $weight_list['None'] -= 18168;
            }
            $new_count--;
        } elseif ($situation == 5) {
            $weight_list = [
                'Replay' => 8977, 'Bell' => 15000, 'Red' => 12637, 'Green' => 11047, 'Blue' => 6330, 
                'RedBlue' => 900, 'RedGreen' => 900, 'BlueGreen' => 900, 'AllStar' => 68, 'None' => 8777
            ];
            $new_attack_g--;
        }

        $result_number = random_int(1, array_sum($weight_list));
        $total_weight = 0;
        foreach ($weight_list as $name => $weight) {
            $total_weight += $weight;
            if ($result_number <= $total_weight) { $new_role = $name; break; }
        }

        if ($new_role == 'Replay') { $add_never += 300000; }
        if ($new_role == 'Bell') { $add_never += 400000; }

        $is_chance = in_array($new_role, ['Red', 'Green', 'Blue', 'RedBlue', 'RedGreen', 'BlueGreen', 'AllStar']);

        if ($situation == 0) {
            if ($new_lamp_red > 0) $new_lamp_red--;
            if ($new_lamp_green > 0) $new_lamp_green--;
            if ($new_lamp_blue > 0) $new_lamp_blue--;

            if (!$is_chance && random_int(1, 40) == 1) {
                $r = random_int(1, 3);
                if ($r == 1) $new_lamp_red = 20;
                if ($r == 2) $new_lamp_green = 20;
                if ($r == 3) $new_lamp_blue = 20;
            }

            if (strpos($new_role, 'Red') !== false || $new_role == 'AllStar') {
                $new_pt_red += ($new_lamp_red > 0) ? random_int(5, 30) : random_int(1, 10);
            }
            if (strpos($new_role, 'Green') !== false || $new_role == 'AllStar') {
                $new_pt_green += ($new_lamp_green > 0) ? random_int(5, 30) : random_int(1, 10);
            }
            if (strpos($new_role, 'Blue') !== false || $new_role == 'AllStar') {
                $new_pt_blue += ($new_lamp_blue > 0) ? random_int(5, 30) : random_int(1, 10);
            }

            // CZ突入判定 (突入時に専用カラム cz_state を初期化)
            if ($new_pt_blue >= 100) { $new_situation = 3; $new_count = 10; $new_pt_blue = 0; }
            elseif ($new_pt_green >= 100) { $new_situation = 2; $new_count = 20; $new_pt_green = 0; $new_cz_state = 3; } // 翠玉: ライフ3
            elseif ($new_pt_red >= 100) { $new_situation = 1; $new_count = 10; $new_pt_red = 0; $new_cz_state = 0; }   // 朱玉: Lv0
        } 
        elseif ($situation >= 1 && $situation <= 3) {
            $is_cz_hit = false;
            
            if ($situation == 1) { 
                // 【朱玉CZ】
                $level_up = 0;
                if ($new_role == 'Replay' || $new_role == 'Bell') $level_up = 1;
                elseif (in_array($new_role, ['Red', 'Green', 'Blue'])) $level_up = 2;
                elseif (in_array($new_role, ['RedBlue', 'RedGreen', 'BlueGreen'])) $level_up = 4;
                elseif ($new_role == 'AllStar') $level_up = 10;

                if ($level_up > 0) {
                    $new_cz_state += $level_up;
                    if ($new_cz_state > 10) $new_cz_state = 10;
                    $new_count++; // Lv増加時はゲーム数減算停止
                }

                if ($new_count <= 0 && $level_up == 0) {
                    $win_rate = 0;
                    if ($new_cz_state == 1) $win_rate = 3;
                    elseif ($new_cz_state == 2) $win_rate = 5;
                    elseif ($new_cz_state == 3) $win_rate = 10;
                    elseif ($new_cz_state == 4) $win_rate = 15;
                    elseif ($new_cz_state == 5) $win_rate = 25;
                    elseif ($new_cz_state == 6) $win_rate = 40;
                    elseif ($new_cz_state == 7) $win_rate = 50;
                    elseif ($new_cz_state == 8) $win_rate = 65;
                    elseif ($new_cz_state == 9) $win_rate = 80;
                    elseif ($new_cz_state >= 10) $win_rate = 100;

                    if (random_int(1, 100) <= $win_rate) {
                        $is_cz_hit = true;
                    } else {
                        $new_situation = 0; 
                        $new_lamp_red = 0; $new_lamp_green = 0; $new_lamp_blue = 0; 
                    }
                }
            } 
            elseif ($situation == 2) { 
                // 【翠玉CZ】
                if ($new_role == 'None') {
                    if ($new_cz_state <= 0) {
                        $new_situation = 0; 
                        $new_lamp_red = 0; $new_lamp_green = 0; $new_lamp_blue = 0; 
                    } else {
                        if (random_int(1, 100) <= 60) {
                            $new_cz_state--;
                        }
                    }
                } else {
                    $new_cz_state = 3; 
                    if (in_array($new_role, ['RedBlue', 'RedGreen', 'BlueGreen'])) {
                        $new_count -= 10;
                    } elseif ($new_role == 'AllStar') {
                        $new_count -= 20;
                    }
                }

                if ($new_situation == 2 && $new_count <= 0) {
                    $is_cz_hit = true;
                }
            }
            elseif ($situation == 3) { 
                // 【蒼玉CZ】
                if ($is_chance) {
                    $is_cz_hit = true;
                } elseif ($new_count <= 0) {
                    $new_situation = 0;
                    $new_lamp_red = 0; $new_lamp_green = 0; $new_lamp_blue = 0; 
                }
            }
            
            if ($is_cz_hit) {
                if (random_int(1, 100) <= 35) {
                    $add_never += 5000000;
                    $new_situation = 4; $new_count = 25; $new_get = 0; $new_role = "Bonus"; $new_bonus_get = 5000000;
                    $new_lamp_red = 1; $new_lamp_green = 0; $new_lamp_blue = 0; 
                } else {
                    $add_never += 3000000;
                    $new_situation = 0; $new_count = 0; $new_role = "Bonus"; $new_bonus_get = 3000000;
                    $new_lamp_red = 0; $new_lamp_green = 0; $new_lamp_blue = 0; 
                }
            }
        } 
        elseif ($situation == 4) {
            if ($is_chance) {
                $new_situation = 7; 
            } elseif ($new_count <= 0) {
                $new_situation = 0; 
                $new_lamp_red = 0; $new_lamp_green = 0; $new_lamp_blue = 0;
            }
        } 
        elseif ($situation == 5) {
            $add_amount = 0;
            if ($new_role == 'Replay') $add_amount = 1000000;
            elseif ($new_role == 'Bell') $add_amount = 2000000;
            elseif ($new_role == 'Red' || $new_role == 'Green') $add_amount = 5000000;
            elseif ($new_role == 'Blue') $add_amount = 10000000;
            elseif (in_array($new_role, ['RedBlue', 'RedGreen', 'BlueGreen'])) $add_amount = 20000000;
            elseif ($new_role == 'AllStar') $add_amount = 50000000;
            
            $new_bonus_get += $add_amount;
            
            if ($new_attack_g <= 0) {
                $add_never += $new_bonus_get;
                $new_get += $new_bonus_get;
                $new_situation = 4;
                $new_role = "Bonus"; 
                
                if ($new_get >= 300000000) {
                    $new_count = 15; 
                } elseif ($new_get >= 100000000) {
                    $new_count = 20; 
                } else {
                    $new_count = 25; 
                }
            }
        }
    }

    $sql_update = "UPDATE t_fortress SET 
        situation = :situation, count = :count, role = :role, get = :get,
        pt_red = :pt_red, pt_green = :pt_green, pt_blue = :pt_blue,
        lamp_red = :lamp_red, lamp_green = :lamp_green, lamp_blue = :lamp_blue,
        attack_g = :attack_g, bonus_get = :bonus_get, cz_state = :cz_state
        WHERE mcid = :mcid";
    
    $stmt_update = $pdo->prepare($sql_update);
    $stmt_update->execute([
        ':situation' => $new_situation, ':count' => $new_count, ':role' => $new_role, ':get' => $new_get,
        ':pt_red' => $new_pt_red, ':pt_green' => $new_pt_green, ':pt_blue' => $new_pt_blue,
        ':lamp_red' => $new_lamp_red, ':lamp_green' => $new_lamp_green, ':lamp_blue' => $new_lamp_blue,
        ':attack_g' => $new_attack_g, ':bonus_get' => $new_bonus_get, ':cz_state' => $new_cz_state,
        ':mcid' => $mcid
    ]);

    if ($add_never != 0) {
        neverUpdate($mcid, $add_never, $ts, $ip, "FORTRESS", "PLAY", $current_session, $pdo);
    }

    sessionUpdate($mcid, $pdo);
    $pdo->commit();

    header('Location: fortress_top.php');
    exit();

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    header('Location: fortress_top.php');
    die('処理中にエラーが発生しました。');
}
?>