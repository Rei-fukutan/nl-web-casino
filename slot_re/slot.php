<?php
session_start();
include '../function/function.php';

date_default_timezone_set('Asia/Tokyo');
ini_set('display_errors', 1);

// 1. ログインチェック
if (!isset($_SESSION['login_mcid'])) {
    header('Location: ../login_form.php');
    exit();
}

$mcid = $_SESSION['login_mcid']; // POSTではなくセッションから取得（なりすまし防止）
$ts = date("Y/m/d H:i:s");
$ip = $_SERVER["REMOTE_ADDR"];
$current_session = session_id();

try {
    $pdo = new PDO('sqlite:../user.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die('DB Error');
}

try {
    // 2. トランザクション開始（連打によるバグ・残高マイナスを完全に防ぐ）
    $pdo->beginTransaction();

    // ユーザー情報の取得（残高チェック用）
    $stmt_user = $pdo->prepare("SELECT never FROM t_user WHERE mcid = :mcid");
    $stmt_user->execute([':mcid' => $mcid]);
    $user = $stmt_user->fetch();
    if (!$user) throw new Exception("User not found");
    $never = (int)$user['never'];

    // スロット状態の取得
    $stmt_slot = $pdo->prepare("SELECT * FROM t_slot WHERE mcid = :mcid");
    $stmt_slot->execute([':mcid' => $mcid]);
    $slot = $stmt_slot->fetch();
    if (!$slot) throw new Exception("Slot data not found");

    $mode = (int)$slot['mode'];
    $situation = (int)$slot['situation'];
    $count = (int)$slot['count'];
    $role = $slot['role'];
    $rt = (int)$slot['rt'];
    $hit = (int)$slot['hit'];
    $staging = (int)$slot['staging'];
    $bonus_cnt = (int)$slot['bonus_cnt'];
    $spin_cnt = (int)$slot['spin_cnt'];

    // 設定の取得
    $setting = getSetting("re", $pdo);

    // 3. 残高・RTチェック
    if ($rt == 0 && $never < 300000) {
        $pdo->rollBack();
        header('Location: ../shortage.php');
        exit();
    }

    // --- ここからPHP内での変数計算（DBへのクエリ送信を減らすための処理） ---
    
    // スピンによる状態更新
    $new_rt = $rt;
    if ($new_rt >= 1) $new_rt--;
    $new_count = $count + 1;
    
    $new_spin_cnt = $spin_cnt;
    if ($situation == 0) $new_spin_cnt++;

    $new_role = "None";
    $new_staging = 0;
    $new_hit = $hit;
    $new_situation = $situation;
    $new_bonus_cnt = $bonus_cnt;
    
    $add_never = ($rt == 0) ? -300000 : 0; // 消費
    $add_fpt = 0;
    $log_info = ($rt == 0) ? "SPIN" : "RT_SPIN";

    // 4. 第一抽選（役の決定）
    $weight_list = [];
    if($situation == 0){ //通常
        if($setting == 1) $weight_list = ['None'=>6330, 'Bell'=>1660, 'Replay'=>1370, 'Melon'=>370, 'Cherry'=>230, 'N_Bonus'=>40];
        if($setting == 2) $weight_list = ['None'=>6327, 'Bell'=>1660, 'Replay'=>1370, 'Melon'=>370, 'Cherry'=>230, 'N_Bonus'=>43];
        if($setting == 3) $weight_list = ['None'=>6323, 'Bell'=>1660, 'Replay'=>1370, 'Melon'=>370, 'Cherry'=>230, 'N_Bonus'=>47];
        if($setting == 4) $weight_list = ['None'=>6320, 'Bell'=>1660, 'Replay'=>1370, 'Melon'=>370, 'Cherry'=>230, 'N_Bonus'=>50];
        if($setting == 5) $weight_list = ['None'=>6318, 'Bell'=>1660, 'Replay'=>1370, 'Melon'=>370, 'Cherry'=>230, 'N_Bonus'=>52];
        if($setting == 6) $weight_list = ['None'=>6315, 'Bell'=>1660, 'Replay'=>1370, 'Melon'=>370, 'Cherry'=>230, 'N_Bonus'=>55];
        if($setting == 7) $weight_list = ['None'=>6300, 'Bell'=>1660, 'Replay'=>1370, 'Melon'=>370, 'Cherry'=>230, 'N_Bonus'=>70];
    }
    if($situation == 1 || $situation == 3){ //RT or InfRT
        $weight_list = ['None'=>152, 'Bell'=>166, 'Replay'=>617, 'Melon'=>37, 'Cherry'=>23, 'Bonus'=>5];
    }
    if($situation == 2){ //CZ
        $weight_list = ['InfNone'=>870, 'Inf'=>130];
    }
    if($situation >= 4 && $situation <= 7){ // 各種BB・RB
        $w_bell = 9995 - $setting;
        $w_void = 5 + $setting;
        $weight_list = ['B_Bell'=>$w_bell, 'B_Void'=>$w_void];
    }
    if($situation == 8){ //BB-V
        $weight_list = ['B_Bell'=>980, 'B_GPlus'=>20];
    }
        
    $result_number = random_int(1, array_sum($weight_list));
    $total_weight = 0;
    foreach ($weight_list as $name => $weight) {
        $total_weight += $weight;
        if ($result_number <= $total_weight) {
            $new_role = $name; break;
        }
    }

    // 5. 第二抽選（演出と配当の決定）
    $result_list = [];
    if ($new_role == "None" || $new_role == "InfNone") {
        if($mode == 0) $result_list = ['0'=>982, '1'=>10, '2'=>6, '3'=>2];
        if($mode == 1) $result_list = ['0'=>990, '1'=>6, '2'=>3, '3'=>1];
        if($mode == 2) $result_list = ['0'=>996, '1'=>3, '2'=>1];
        if($mode == 3) $result_list = ['0'=>999, '1'=>1];
    }
    if ($new_role == "Bell" || $new_role == "Replay") {
        if($mode == 0) $result_list = ['0'=>975, '1'=>15, '2'=>7, '3'=>3];
        if($mode == 1) $result_list = ['0'=>985, '1'=>10, '2'=>4, '3'=>1];
        if($mode == 2) $result_list = ['0'=>995, '1'=>3, '2'=>1, '3'=>1];
        if($mode == 3) $result_list = ['0'=>998, '1'=>1, '2'=>1];
    }
    if ($new_role == "Melon") {
        if($mode == 0) $result_list = ['0'=>500, '1'=>300, '2'=>150, '3'=>45, '4'=>5];
        if($mode == 1) $result_list = ['0'=>750, '1'=>140, '2'=>70, '3'=>35, '4'=>5];
        if($mode == 2) $result_list = ['0'=>850, '1'=>80, '2'=>50, '3'=>15, '4'=>5];
        if($mode == 3) $result_list = ['0'=>981, '1'=>10, '2'=>5, '3'=>3, '4'=>1];
    }
    if ($new_role == "Cherry") {
        if($mode == 0) $result_list = ['0'=>400, '1'=>300, '2'=>200, '3'=>90, '4'=>10];
        if($mode == 1) $result_list = ['0'=>700, '1'=>150, '2'=>90, '3'=>50, '4'=>10];
        if($mode == 2) $result_list = ['0'=>900, '1'=>50, '2'=>30, '3'=>15, '4'=>5];
        if($mode == 3) $result_list = ['0'=>968, '1'=>15, '2'=>10, '3'=>5, '4'=>2];
    }
    if ($new_role == "N_Bonus" || $new_role == "Bonus") {
        if($mode == 0) $result_list = ['1'=>50, '2'=>100, '3'=>500, '4'=>300, '5'=>50];
        if($mode == 1) $result_list = ['1'=>50, '2'=>150, '3'=>400, '4'=>300, '5'=>100];
        if($mode == 2) $result_list = ['1'=>100, '2'=>250, '3'=>250, '4'=>250, '5'=>150];
        if($mode == 3) $result_list = ['1'=>200, '2'=>200, '3'=>200, '4'=>200, '5'=>200];
    }
    if ($new_role == "B_Bell") {
        $result_list = ['0'=>4950, '1'=>30, '2'=>16, '3'=>3, '4'=>1];
    }
    if ($new_role == "B_Void") {
        $result_list = ['1'=>100, '2'=>150, '3'=>150, '4'=>200, '5'=>400];
    }
    if ($new_role == "B_GPlus") {
        $result_list = ['1'=>10, '2'=>10, '3'=>10, '4'=>60, '5'=>10];
    }
    if ($new_role == "Inf") {
        $result_list = ['1'=>100, '2'=>200, '3'=>300, '4'=>200, '5'=>200];
    }

    $result_number = random_int(1, array_sum($result_list));
    $total_weight = 0;
    foreach ($result_list as $name => $weight) {
        $total_weight += $weight;
        if ($result_number <= $total_weight) {
            $new_staging = (int)$name; break;
        }
    }

    // --- 役に応じた配当と状態変化の処理 ---
    if ($new_role == "Bell")   { $add_never += 600000; $log_info = "Bell"; }
    if ($new_role == "Melon")  { $add_never += 600000; $log_info = "Melon"; }
    if ($new_role == "Cherry") { $add_never += 400000; $log_info = "Cherry"; }
    if ($new_role == "Replay") { $new_rt += 1; }
    
    if ($new_role == "N_Bonus") { $new_hit = 1; $new_bonus_cnt++; }
    if ($new_role == "Bonus")   { $new_hit = 1; }
    
    if ($new_role == "B_Bell")  { $add_never += 1400000; $add_fpt += 1; $log_info = "BONUS"; }
    if ($new_role == "B_Void")  { $new_hit = 3; }
    if ($new_role == "B_GPlus") { $new_hit = 4; }
    if ($new_role == "Inf")     { $new_hit = 2; }

    // --- 状況（ゲーム数消化）の終了判定 ---
    if($new_situation == 1 && $new_count >= 30) { $new_situation = 0; }
    if($new_situation == 2 && $new_count >= 5)  { $new_situation = 0; }
    if($new_situation == 3 && $new_count >= 9999){ $new_situation = 0; }
    
    if($new_situation >= 4 && $new_situation <= 7) {
        $end_counts = [4 => 10, 5 => 22, 6 => 18, 7 => 14]; // 各BB/RBの終了ゲーム数
        if($new_count >= $end_counts[$new_situation]) {
            $new_situation = ($new_situation == 6) ? 1 : (($new_situation == 7) ? 2 : 0);
            $new_count = 0;
        }
    }
    if($new_situation == 8 && $new_count >= 100) { $new_situation = 3; $new_count = 0; }

    // 6. データベースの一括更新（ここでようやく1回だけクエリを飛ばす）
    
    // スロット状態の保存
    $sql_update = "UPDATE t_slot SET count = :count, rt = :rt, role = :role, situation = :situation, hit = :hit, staging = :staging, bonus_cnt = :bonus_cnt, spin_cnt = :spin_cnt WHERE mcid = :mcid";
    $stmt_update = $pdo->prepare($sql_update);
    $stmt_update->execute([
        ':count' => $new_count, ':rt' => $new_rt, ':role' => $new_role, 
        ':situation' => $new_situation, ':hit' => $new_hit, ':staging' => $new_staging, 
        ':bonus_cnt' => $new_bonus_cnt, ':spin_cnt' => $new_spin_cnt, ':mcid' => $mcid
    ]);

    // お金（ネバー）の増減と履歴保存
    if ($add_never != 0) {
        neverUpdate($mcid, $add_never, $ts, $ip, "SLOT", $log_info, $current_session, $pdo);
    }
    
    // fptの増加と履歴保存
    if ($add_fpt != 0) {
        fptUpdate($mcid, $add_fpt, $ts, $ip, "SLOT", $current_session, $pdo);
    }

    // セッション更新
    sessionUpdate($mcid, $pdo);

    // 7. すべて成功したら確定（コミット）
    $pdo->commit();

    // 8. 演出に応じた画面へ遷移
    if ($new_staging == 0) {
        header('Location: slot_top.php');
    } else {
        header('Location: slot_staging.php?staging=' . $new_staging);
    }
    exit();

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    header('Location: slot_top.php');
    die('スピン処理中にエラーが発生しました。');
}
?>