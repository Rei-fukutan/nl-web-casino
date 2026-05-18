<?php
session_start();
include '../function/function.php';

date_default_timezone_set('Asia/Tokyo');
ini_set('display_errors', 1);

// 1. ログインチェック（URLの ?session= を排除）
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
    // 2. トランザクション開始
    $pdo->beginTransaction();

    // ユーザー情報の取得（残高チェック用）
    $stmt_user = $pdo->prepare("SELECT never FROM t_user WHERE mcid = :mcid");
    $stmt_user->execute([':mcid' => $mcid]);
    $user = $stmt_user->fetch();
    if (!$user) throw new Exception("User not found");
    $never = (int)$user['never'];

    // パチンコ状態の取得
    $stmt_slot = $pdo->prepare("SELECT * FROM t_roar_o WHERE mcid = :mcid");
    $stmt_slot->execute([':mcid' => $mcid]);
    $slot = $stmt_slot->fetch();
    if (!$slot) throw new Exception("Data not found");

    $mode = (int)$slot['mode'];
    $situation = (int)$slot['situation'];
    $count = (int)$slot['count'];
    $role = $slot['role'];
    $rt = (int)$slot['rt'];
    $get = (int)$slot['get'];
    $hit = (int)$slot['hit'];

    // 設定の取得
    $stmt_setting = $pdo->query("SELECT setting FROM t_setting WHERE name = 'roar_o'");
    $setting_row = $stmt_setting->fetch();
    $setting = $setting_row ? (int)$setting_row['setting'] : 1;

    // 3. 残高・RTチェック (1回 2,500,000 N消費)
    if ($rt == 0 && $never < 2500000) {
        $pdo->rollBack();
        header('Location: ../shortage.php');
        exit();
    }

    // --- ここからPHP内での変数計算 ---
    $new_situation = $situation;
    $new_count = $count;
    $new_role = "None";
    $new_rt = $rt;
    $new_get = $get;
    $new_hit = $hit;
    $new_staging = 0;
    
    $add_never = 0;
    $log_info = ""; // fpt付与は廃止

    // プレイ消費と回転数の更新
    if ($new_rt == 0 && ($new_situation == 0 || $new_situation == 5)) {
        $add_never -= 2500000;
        $log_info = "SPIN";
    }
    
    if ($new_rt >= 1) {
        $new_rt--;
    }
    $new_count++;

    // 4. 第一抽選（大当り判定）
    $weight_list = [];

    // 通常時 ＆ 時短中（設定差ありのダイレクト抽選）
    if ($new_situation == 0 || $new_situation == 5) { 
        if ($setting == 1) $weight_list = ['None' => 348, 'Hit' => 1]; // 約1/349.0
        if ($setting == 2) $weight_list = ['None' => 328, 'Hit' => 1]; // 約1/329.0
        if ($setting == 3) $weight_list = ['None' => 318, 'Hit' => 1]; // 約1/319.0
        if ($setting == 4) $weight_list = ['None' => 298, 'Hit' => 1]; // 約1/299.0
        if ($setting == 5) $weight_list = ['None' => 278, 'Hit' => 1]; // 約1/279.0
        if ($setting == 6) $weight_list = ['None' => 268, 'Hit' => 1]; // 約1/269.0
        if ($setting == 7) $weight_list = ['None' => 258, 'Hit' => 1]; // 約1/259.0 (エクストラ)
    }
    // ST中（設定差なし：1/99）
    else if ($new_situation == 6) { 
        $weight_list = ['RushNone' => 98, 'RushHit' => 1];
    }
    // 大当り消化中
    else if ($new_situation == 2 || $new_situation == 4) { 
        $weight_list = ['Reward' => 1];
    }
    // RUSH突入ジャッジ（通常大当り後）
    else if ($new_situation == 3) { 
        $weight_list = ['Miss' => 50, 'RUSH' => 50]; // RUSH突入率 50%
    }

    // 万が一配列が空の場合の安全装置（クラッシュ防止）
    if (empty($weight_list) || array_sum($weight_list) <= 0) {
        $weight_list = ['None' => 1];
        $new_situation = 0;
    }

    $result_number = random_int(1, array_sum($weight_list));
    $total_weight = 0;
    foreach ($weight_list as $name => $weight) {
        $total_weight += $weight;
        if ($result_number <= $total_weight) {
            $new_role = $name; break;
        }
    }

    // 5. 第二抽選（演出の決定と処理の反映）
    $result_list = [];

    switch ($new_role) {
        case "None":
            $result_list = ['0' => 78000, '1' => 1100, '2' => 500, '3' => 300, '4' => 90, '5' => 1];
            break;
        case "Hit":
            $result_list = ['1' => 30, '2' => 120, '3' => 300, '4' => 500, '5' => 50];
            $new_hit = 1;
            break;
        case "RushNone":
            $result_list = ['0' => 19000, '1' => 500, '2' => 300, '3' => 150, '4' => 40, '5' => 1];
            break;
        case "RushHit":
            $result_list = ['1' => 30, '2' => 120, '3' => 300, '4' => 500, '5' => 50];
            $new_hit = 3;
            break;
        case "Reward":
            $result_list = ['0' => 1];
            // 獲得ネバーを元の 2,000,000 N に戻す (fptは廃止のまま)
            $add_never += 20000000;
            $new_get += 20000000;
            $log_info = "BONUS";
            break;
        case "Miss":
            $result_list = ['1' => 50, '2' => 30, '3' => 15, '4' => 4, '5' => 1];
            $new_rt = 100;
            $new_situation = 5; // 時短100回へ
            break;
        case "RUSH":
            $result_list = ['1' => 10, '2' => 20, '3' => 35, '4' => 25, '5' => 10];
            $new_hit = 2; // RUSH確定
            break;
    }

    if (!empty($result_list)) {
        $r_num = random_int(1, array_sum($result_list));
        $tw = 0;
        foreach ($result_list as $name => $weight) {
            $tw += $weight;
            if ($r_num <= $tw) { $new_staging = (int)$name; break; }
        }
    }

    // 6. 状況・ゲーム数消化による状態移行判定
    if ($new_situation == 2 && $new_count >= 3) {
        $new_situation = 3; $new_count = 0; // ジャッジへ
    }
    if ($new_situation == 3 && $new_count >= 9998) {
        $new_situation = 0; // 安全対策
    }
    if ($new_situation == 4 && $new_count >= 10) {
        $new_situation = 6; $new_count = 0; $new_rt = 163; // ST163回へ
    }
    if ($new_situation == 5 && $new_rt <= 0 && $new_role != "Hit") {
        $new_situation = 0; $new_get = 0; // 時短抜け
    }
    if ($new_situation == 6 && $new_rt <= 0 && $new_role != "RushHit") {
        $new_situation = 0; $new_count = 0; // ST抜け
        if ($new_get >= 3000000000) {
            // トロフィー付与条件（30億N獲得）
            $stmt_t = $pdo->prepare("SELECT trophy_600001 FROM t_trophy WHERE mcid = :mcid");
            $stmt_t->execute([':mcid' => $mcid]);
            $t_row = $stmt_t->fetch();
            if ($t_row && $t_row['trophy_600001'] == 0) {
                $pdo->prepare("UPDATE t_trophy SET trophy_600001 = 2 WHERE mcid = :mcid")->execute([':mcid' => $mcid]);
            }
        }
        $new_get = 0;
    }

    // 7. データベースの一括更新（クエリは1回だけ！）
    $sql_update = "UPDATE t_roar_o SET 
        situation = :situation, count = :count, role = :role, 
        rt = :rt, get = :get, hit = :hit, staging = :staging 
        WHERE mcid = :mcid";
    $stmt_update = $pdo->prepare($sql_update);
    $stmt_update->execute([
        ':situation' => $new_situation, ':count' => $new_count, ':role' => $new_role,
        ':rt' => $new_rt, ':get' => $new_get, ':hit' => $new_hit, ':staging' => $new_staging,
        ':mcid' => $mcid
    ]);

    // ネバーの更新 (fptの処理は削除)
    if ($add_never != 0) {
        neverUpdate($mcid, $add_never, $ts, $ip, "ROAR", $log_info, $current_session, $pdo);
    }

    sessionUpdate($mcid, $pdo);
    $pdo->commit();

    // 演出画面へのリダイレクト
    if ($new_staging == 0) {
        header('Location: roar_top_o.php');
    } else {
        header('Location: staging_o.php');
    }
    exit();

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    header('Location: roar_top_o.php');
    die('処理中にエラーが発生しました。');
}
?>