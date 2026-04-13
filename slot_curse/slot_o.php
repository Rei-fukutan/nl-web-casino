<?php
session_start();
include '../function/function.php';

date_default_timezone_set('Asia/Tokyo');
ini_set('display_errors', 1);

// 1. ログインチェック（URLの ?session= を排除し、安全なセッションで認証）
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
} catch(PDOException $e) {
    die('DB Error');
}

try {
    // 2. トランザクション開始（連打バグや残高マイナスを完全に防ぐ）
    $pdo->beginTransaction();

    // ユーザー情報の取得（残高チェック用）
    $stmt_user = $pdo->prepare("SELECT never FROM t_user WHERE mcid = :mcid");
    $stmt_user->execute([':mcid' => $mcid]);
    $user = $stmt_user->fetch();
    if (!$user) throw new Exception("User not found");
    $never = (int)$user['never'];

    // スロット状態の取得
    $stmt_slot = $pdo->prepare("SELECT * FROM t_curse_o WHERE mcid = :mcid");
    $stmt_slot->execute([':mcid' => $mcid]);
    $slot = $stmt_slot->fetch();
    if (!$slot) throw new Exception("Slot data not found");

    $situation = (int)$slot['situation'];
    $count = (int)$slot['count'];
    $art_count = (int)$slot['art_count'];
    $czp = (int)$slot['czp'];
    $step = (int)$slot['step'];
    $role = $slot['role'];
    $rt = (int)$slot['rt'];
    $art = (int)$slot['art'];
    $get = (int)$slot['get'];
    $hit = (int)$slot['hit'];
    $staging = (int)$slot['staging'];
    $log = $slot['log'];

    // 設定の取得
    $stmt_setting = $pdo->query("SELECT setting FROM t_setting WHERE name = 'curse_o'");
    $setting_row = $stmt_setting->fetch();
    $setting = $setting_row ? (int)$setting_row['setting'] : 1;

    // 3. 残高・RTチェック
    if ($rt == 0 && $never < 1500000) {
        $pdo->rollBack();
        header('Location: ../shortage.php');
        exit();
    }

    // --- ここからPHP内での変数計算（DBへのクエリ送信を1回に減らす） ---
    
    $new_situation = $situation;
    $new_count = $count;
    $new_art_count = $art_count;
    $new_czp = $czp;
    $new_step = $step;
    $new_role = "None";
    $new_rt = $rt;
    $new_art = $art;
    $new_get = $get;
    $new_hit = $hit;
    $new_staging = 0;
    $new_log = $log;
    
    $add_never = 0;
    $log_info = "";

    // スピン処理（消費とカウントの更新）
    if ($new_rt == 0) {
        $add_never -= 1500000;
        $new_get -= 1500000;
        $log_info = "SPIN";
    }
    
    if ($new_art >= 1 && $new_situation == 6) {
        $new_art--;
    }
    if ($new_rt >= 1) {
        $new_rt--;
    }
    
    $new_count++;
    $new_art_count++;

    // 4. 第一抽選（役の決定）
    $weight_list = [];
    if($new_situation == 0){ //通常
        if($setting == 1) $weight_list = ['None' => 7807, 'Bell' => 1000, 'Replay' => 1000, '10CZP' => 100, '100CZP' => 40, '300CZP' => 5, '500CZP' => 5, 'Bonus' => 42, 'ART' => 1];
        if($setting == 2) $weight_list = ['None' => 7804, 'Bell' => 1000, 'Replay' => 1000, '10CZP' => 100, '100CZP' => 40, '300CZP' => 5, '500CZP' => 5, 'Bonus' => 45, 'ART' => 1];
        if($setting == 3) $weight_list = ['None' => 7806, 'Bell' => 1000, 'Replay' => 1000, '10CZP' => 100, '100CZP' => 40, '300CZP' => 5, '500CZP' => 5, 'Bonus' => 47, 'ART' => 1];
        if($setting == 4) $weight_list = ['None' => 7799, 'Bell' => 1000, 'Replay' => 1000, '10CZP' => 100, '100CZP' => 40, '300CZP' => 5, '500CZP' => 5, 'Bonus' => 50, 'ART' => 1];
        if($setting == 5) $weight_list = ['None' => 7796, 'Bell' => 1000, 'Replay' => 1000, '10CZP' => 100, '100CZP' => 40, '300CZP' => 5, '500CZP' => 5, 'Bonus' => 53, 'ART' => 1];
        if($setting == 6) $weight_list = ['None' => 7791, 'Bell' => 1000, 'Replay' => 1000, '10CZP' => 100, '100CZP' => 40, '300CZP' => 5, '500CZP' => 5, 'Bonus' => 58, 'ART' => 1];
        if($setting == 7) $weight_list = ['None' => 7784, 'Bell' => 1000, 'Replay' => 1000, '10CZP' => 100, '100CZP' => 40, '300CZP' => 5, '500CZP' => 5, 'Bonus' => 65, 'ART' => 1];
    }
    else if($new_situation >= 1 && $new_situation <= 3){ //各種ボーナス
        $weight_list = ['B_Bell10' => 850, 'B_Bell50' => 100, 'B_Bell100' => 35, 'B_Bell500' => 9, 'B_Bell1000' => 1, 'ART' => 5];
    }
    else if($new_situation == 4){ //CZ
        if($setting == 1) $weight_list = ['CZ_None' => 840, 'Step1' => 130, 'Step2' => 18, 'Step3' => 7, 'Step10' => 5];
        if($setting == 2) $weight_list = ['CZ_None' => 830, 'Step1' => 135, 'Step2' => 20, 'Step3' => 8, 'Step10' => 7];
        if($setting == 3) $weight_list = ['CZ_None' => 817, 'Step1' => 140, 'Step2' => 25, 'Step3' => 9, 'Step10' => 9];
        if($setting == 4) $weight_list = ['CZ_None' => 800, 'Step1' => 150, 'Step2' => 30, 'Step3' => 10, 'Step10' => 10];
        if($setting == 5) $weight_list = ['CZ_None' => 782, 'Step1' => 160, 'Step2' => 35, 'Step3' => 12, 'Step10' => 13];
        if($setting == 6) $weight_list = ['CZ_None' => 750, 'Step1' => 170, 'Step2' => 45, 'Step3' => 20, 'Step10' => 15];
        if($setting == 7) $weight_list = ['CZ_None' => 700, 'Step1' => 200, 'Step2' => 50, 'Step3' => 30, 'Step10' => 20];
    }
    else if($new_situation == 5){ //CZJudge
        $CZ_None = max(0, 10 - $new_step);
        $weight_list = ['JudgeNone' => $CZ_None, 'JudgeHit' => $new_step];
    }
    else if($new_situation == 6){ //RUSH
        $weight_list = ['Bell' => 4500, 'Replay' => 5270, '10CZP' => 100, '100CZP' => 40, '300CZP' => 5, '500CZP' => 5, 'Bonus' => 50, 'GPlus30' => 20, 'GPlus50' => 6, 'GPlus100' => 3, 'GPlus200' => 1];
    }
    else if($new_situation == 7){ //引き戻し
        $weight_list = ['None' => 6797, 'Bell' => 1500, 'Replay' => 1500, '10CZP' => 100, '100CZP' => 40, '300CZP' => 5, '500CZP' => 5, 'Bonus' => 50, 'ART' => 3];
    }
    else if($new_situation == 8){ //ARTCZ
        $heaven = $new_step * 1;
        $void = $new_step * 99;
        $lost = max(0, 1000 - ($new_step * 100));
        $weight_list = ['JudgeNone' => $lost, 'JudgeVoid' => $void, 'JudgeHeaven' => $heaven];
    }
    else if($new_situation == 9){ //Void
        $weight_list = ['VoidEND' => 200, 'GPlus10' => 300, 'GPlus20' => 230, 'GPlus30' => 200, 'GPlus50' => 60, 'GPlus100' => 7, 'GPlus200' => 3];
    }
    else if($new_situation == 10){ //Heaven
        $weight_list = ['HeavenNone' => 630, 'HGPlus30' => 100, 'HGPlus50' => 100, 'HGPlus100' => 100, 'HGPlus200' => 50, 'HGPlus300' => 15, 'HGPlus500' => 5];
    }

    $result_number = random_int(1, array_sum($weight_list));
    $total_weight = 0;
    foreach ($weight_list as $name => $weight) {
        $total_weight += $weight;
        if ($result_number <= $total_weight) {
            $new_role = $name; break;
        }
    }

    // 5. 第二抽選（演出と役に応じた処理の反映）
    $result_list = [];
    
    switch ($new_role) {
        case "None":
            $result_list = ['0' => 996, '1' => 3, '2' => 1];
            break;
        case "Bell":
            $result_list = ['0' => 995, '1' => 3, '2' => 1, '3' => 1];
            $new_czp += 1; $add_never += 3000000; $new_get += 3000000;
            if($log_info == "SPIN") $log_info = "Bell";
            break;
        case "Replay":
            $result_list = ['0' => 995, '1' => 3, '2' => 1, '3' => 1];
            $new_czp += 1; $new_rt += 1;
            break;
        case "10CZP":
            $result_list = ['0' => 850, '1' => 80, '2' => 50, '3' => 15, '4' => 5];
            $new_czp += 10; $new_rt += 1;
            break;
        case "100CZP":
            $result_list = ['0' => 850, '1' => 80, '2' => 50, '3' => 15, '4' => 5];
            $new_czp += 100; $new_rt += 1;
            break;
        case "300CZP":
            $result_list = ['2' => 2, '3' => 3, '4' => 5];
            $new_czp += 300; $new_rt += 1;
            break;
        case "500CZP":
            $result_list = ['3' => 3, '4' => 7];
            $new_czp += 500; $new_rt += 1;
            break;
        case "Bonus":
            $result_list = ['1' => 100, '2' => 250, '3' => 250, '4' => 250, '5' => 150];
            $new_hit = 1;
            
            // ボーナス時のログ抽選
            $log_list = [];
            if($setting == 1) {
                $log_list = [
                    '引き続きお楽しみください' => 1785, //デフォルト１
                    'まだまだこれから' => 1785, //デフォルト２
                    '資金は足りてる？' => 1785, //デフォルト３
                    'CZP獲得を目指して！' => 1785, //デフォルト４
                    '計算しやすい' => 400, //偶数示唆(弱)
                    '偶数を数えて落ち着くんだ' => 50, //偶数示唆(強)
                    '死を避ければ残すは単純' => 0, //偶数確定
                    '見栄えが良い' => 1200, //奇数示唆(弱)
                    '奇数を数えて落ち着くんだ' => 500, //奇数示唆(強)
                    '生と死は隣り合わせ' => 100, //奇数確定
                    '過度な期待は厳禁' => 100, //高設定示唆(弱)
                    'やる価値がある、少なくとも今は' => 10, //高設定示唆(強)
                    '今日も風が気持ちいいですね。' => 0, //設定3以上確定
                    '温風発生！' => 0, //設定4以上確定
                    '真惨劇回避' => 0, //設定5以上確定
                    '我に従え' => 0, //設定6以上確定
                    '絶対遵守' => 0, //設定7以上確定
                    '惨劇回避' => 0, //設定1否定
                    '地獄と天国' => 125, //設定2否定
                    '中途半端は嫌だ' => 125, //設定3否定
                    'アップデート' => 125, //設定4否定
                    '天国と地獄' => 125, //設定5否定
                ];
            }
            if($setting == 2) {
                $log_list = [
                    '引き続きお楽しみください' => 1785, //デフォルト１
                    'まだまだこれから' => 1785, //デフォルト２
                    '資金は足りてる？' => 1785, //デフォルト３
                    'CZP獲得を目指して！' => 1785, //デフォルト４
                    '計算しやすい' => 1200, //偶数示唆(弱)
                    '偶数を数えて落ち着くんだ' => 500, //偶数示唆(強)
                    '死を避ければ残すは単純' => 100, //偶数確定
                    '見栄えが良い' => 400, //奇数示唆(弱)
                    '奇数を数えて落ち着くんだ' => 50, //奇数示唆(強)
                    '生と死は隣り合わせ' => 0, //奇数確定
                    '過度な期待は厳禁' => 100, //高設定示唆(弱)
                    'やる価値がある、少なくとも今は' => 10, //高設定示唆(強)
                    '今日も風が気持ちいいですね。' => 0, //設定3以上確定
                    '温風発生！' => 0, //設定4以上確定
                    '真惨劇回避' => 0, //設定5以上確定
                    '我に従え' => 0, //設定6以上確定
                    '絶対遵守' => 0, //設定7以上確定
                    '惨劇回避' => 125, //設定1否定
                    '地獄と天国' => 0, //設定2否定
                    '中途半端は嫌だ' => 125, //設定3否定
                    'アップデート' => 125, //設定4否定
                    '天国と地獄' => 125, //設定5否定
                ];
            }
            if($setting == 3) {
                $log_list = [
                    '引き続きお楽しみください' => 1720, //デフォルト１
                    'まだまだこれから' => 1720, //デフォルト２
                    '資金は足りてる？' => 1720, //デフォルト３
                    'CZP獲得を目指して！' => 1720, //デフォルト４
                    '計算しやすい' => 400, //偶数示唆(弱)
                    '偶数を数えて落ち着くんだ' => 50, //偶数示唆(強)
                    '死を避ければ残すは単純' => 0, //偶数確定
                    '見栄えが良い' => 1200, //奇数示唆(弱)
                    '奇数を数えて落ち着くんだ' => 500, //奇数示唆(強)
                    '生と死は隣り合わせ' => 100, //奇数確定
                    '過度な期待は厳禁' => 200, //高設定示唆(弱)
                    'やる価値がある、少なくとも今は' => 20, //高設定示唆(強)
                    '今日も風が気持ちいいですね。' => 150, //設定3以上確定
                    '温風発生！' => 0, //設定4以上確定
                    '真惨劇回避' => 0, //設定5以上確定
                    '我に従え' => 0, //設定6以上確定
                    '絶対遵守' => 0, //設定7以上確定
                    '惨劇回避' => 125, //設定1否定
                    '地獄と天国' => 125, //設定2否定
                    '中途半端は嫌だ' => 0, //設定3否定
                    'アップデート' => 125, //設定4否定
                    '天国と地獄' => 125, //設定5否定
                ];
            }
            if($setting == 4) {
                $log_list = [
                    '引き続きお楽しみください' => 1660, //デフォルト１
                    'まだまだこれから' => 1660, //デフォルト２
                    '資金は足りてる？' => 1660, //デフォルト３
                    'CZP獲得を目指して！' => 1660, //デフォルト４
                    '計算しやすい' => 1200, //偶数示唆(弱)
                    '偶数を数えて落ち着くんだ' => 500, //偶数示唆(強)
                    '死を避ければ残すは単純' => 100, //偶数確定
                    '見栄えが良い' => 400, //奇数示唆(弱)
                    '奇数を数えて落ち着くんだ' => 50, //奇数示唆(強)
                    '生と死は隣り合わせ' => 0, //奇数確定
                    '過度な期待は厳禁' => 400, //高設定示唆(弱)
                    'やる価値がある、少なくとも今は' => 60, //高設定示唆(強)
                    '今日も風が気持ちいいですね。' => 75, //設定3以上確定
                    '温風発生！' => 75, //設定4以上確定
                    '真惨劇回避' => 0, //設定5以上確定
                    '我に従え' => 0, //設定6以上確定
                    '絶対遵守' => 0, //設定7以上確定
                    '惨劇回避' => 125, //設定1否定
                    '地獄と天国' => 125, //設定2否定
                    '中途半端は嫌だ' => 125, //設定3否定
                    'アップデート' => 0, //設定4否定
                    '天国と地獄' => 125, //設定5否定
                ];
            }
            if($setting == 5) {
                $log_list = [
                    '引き続きお楽しみください' => 1590, //デフォルト１
                    'まだまだこれから' => 1590, //デフォルト２
                    '資金は足りてる？' => 1590, //デフォルト３
                    'CZP獲得を目指して！' => 1590, //デフォルト４
                    '計算しやすい' => 400, //偶数示唆(弱)
                    '偶数を数えて落ち着くんだ' => 50, //偶数示唆(強)
                    '死を避ければ残すは単純' => 0, //偶数確定
                    '見栄えが良い' => 1200, //奇数示唆(弱)
                    '奇数を数えて落ち着くんだ' => 500, //奇数示唆(強)
                    '生と死は隣り合わせ' => 100, //奇数確定
                    '過度な期待は厳禁' => 600, //高設定示唆(弱)
                    'やる価値がある、少なくとも今は' => 140, //高設定示唆(強)
                    '今日も風が気持ちいいですね。' => 50, //設定3以上確定
                    '温風発生！' => 50, //設定4以上確定
                    '真惨劇回避' => 50, //設定5以上確定
                    '我に従え' => 0, //設定6以上確定
                    '絶対遵守' => 0, //設定7以上確定
                    '惨劇回避' => 125, //設定1否定
                    '地獄と天国' => 125, //設定2否定
                    '中途半端は嫌だ' => 125, //設定3否定
                    'アップデート' => 125, //設定4否定
                    '天国と地獄' => 0, //設定5否定
                ];
            }
            if($setting == 6) {
                $log_list = [
                    '引き続きお楽しみください' => 1500, //デフォルト１
                    'まだまだこれから' => 1500, //デフォルト２
                    '資金は足りてる？' => 1500, //デフォルト３
                    'CZP獲得を目指して！' => 1500, //デフォルト４
                    '計算しやすい' => 1200, //偶数示唆(弱)
                    '偶数を数えて落ち着くんだ' => 500, //偶数示唆(強)
                    '死を避ければ残すは単純' => 100, //偶数確定
                    '見栄えが良い' => 400, //奇数示唆(弱)
                    '奇数を数えて落ち着くんだ' => 50, //奇数示唆(強)
                    '生と死は隣り合わせ' => 0, //奇数確定
                    '過度な期待は厳禁' => 800, //高設定示唆(弱)
                    'やる価値がある、少なくとも今は' => 300, //高設定示唆(強)
                    '今日も風が気持ちいいですね。' => 40, //設定3以上確定
                    '温風発生！' => 40, //設定4以上確定
                    '真惨劇回避' => 40, //設定5以上確定
                    '我に従え' => 30, //設定6以上確定
                    '絶対遵守' => 0, //設定7以上確定
                    '惨劇回避' => 100, //設定1否定
                    '地獄と天国' => 100, //設定2否定
                    '中途半端は嫌だ' => 100, //設定3否定
                    'アップデート' => 100, //設定4否定
                    '天国と地獄' => 100, //設定5否定
                ];
            }
            if($setting == 7) {
                $log_list = [
                    '引き続きお楽しみください' => 1500, //デフォルト１
                    'まだまだこれから' => 1500, //デフォルト２
                    '資金は足りてる？' => 1500, //デフォルト３
                    'CZP獲得を目指して！' => 1500, //デフォルト４
                    '計算しやすい' => 400, //偶数示唆(弱)
                    '偶数を数えて落ち着くんだ' => 50, //偶数示唆(強)
                    '死を避ければ残すは単純' => 0, //偶数確定
                    '見栄えが良い' => 1200, //奇数示唆(弱)
                    '奇数を数えて落ち着くんだ' => 500, //奇数示唆(強)
                    '生と死は隣り合わせ' => 100, //奇数確定
                    '過度な期待は厳禁' => 800, //高設定示唆(弱)
                    'やる価値がある、少なくとも今は' => 300, //高設定示唆(強)
                    '今日も風が気持ちいいですね。' => 30, //設定3以上確定
                    '温風発生！' => 30, //設定4以上確定
                    '真惨劇回避' => 30, //設定5以上確定
                    '我に従え' => 30, //設定6以上確定
                    '絶対遵守' => 30, //設定7以上確定
                    '惨劇回避' => 100, //設定1否定
                    '地獄と天国' => 100, //設定2否定
                    '中途半端は嫌だ' => 100, //設定3否定
                    'アップデート' => 100, //設定4否定
                    '天国と地獄' => 100, //設定5否定
                ];
            }
            
            $log_number = random_int(1, array_sum($log_list));
            $l_weight = 0;
            foreach ($log_list as $name => $weight) {
                $l_weight += $weight;
                if ($log_number <= $l_weight) { $new_log = $name; break; }
            }
            break;
        case "B_Bell10":
            $result_list = ['0' => 4975, '1' => 15, '2' => 7, '3' => 3];
            $new_czp += 10; $add_never += 7000000; $new_get += 7000000; $log_info = "BONUS";
            break;
        case "B_Bell50":
            $result_list = ['0' => 4950, '1' => 15, '2' => 25, '3' => 8, '4' => 2];
            $new_czp += 50; $add_never += 7000000; $new_get += 7000000; $log_info = "BONUS";
            break;
        case "B_Bell100":
            $result_list = ['0' => 4900, '1' => 30, '2' => 50, '3' => 15, '4' => 5];
            $new_czp += 100; $add_never += 7000000; $new_get += 7000000; $log_info = "BONUS";
            break;
        case "B_Bell500":
            $result_list = ['2' => 2, '3' => 4, '4' => 4];
            $new_czp += 500; $add_never += 7000000; $new_get += 7000000; $log_info = "BONUS";
            break;
        case "B_Bell1000":
            $result_list = ['3' => 2, '4' => 8];
            $new_czp += 1000; $add_never += 7000000; $new_get += 7000000; $log_info = "BONUS";
            break;
        case "CZ_None":
            $result_list = ['0' => 1]; $new_rt += 1;
            break;
        case "Step1":
            $result_list = ['0' => 1]; $new_step = min(10, $new_step + 1); $new_rt += 1;
            break;
        case "Step2":
            $result_list = ['0' => 1]; $new_step = min(10, $new_step + 2); $new_rt += 1;
            break;
        case "Step3":
            $result_list = ['0' => 1]; $new_step = min(10, $new_step + 3); $new_rt += 1;
            break;
        case "Step10":
            $result_list = ['0' => 1]; $new_step = 10; $new_rt += 1;
            break;
        case "JudgeNone":
            $result_list = ['1' => 60, '2' => 25, '3' => 10, '4' => 5]; $new_rt += 1;
            $new_situation = ($new_art >= 1) ? 6 : 0;
            break;
        case "JudgeHit":
            $result_list = ['1' => 10, '2' => 10, '3' => 40, '4' => 30, '5' => 10];
            $new_rt += 1; $new_hit = 2; $new_czp = 0; $new_get = 0;
            break;
        case "JudgeVoid":
            $result_list = ['1' => 10, '2' => 15, '3' => 45, '4' => 20, '5' => 10];
            $new_rt += 1; $new_hit = 3;
            break;
        case "JudgeHeaven":
            $result_list = ['1' => 10, '2' => 15, '3' => 45, '4' => 20, '5' => 10];
            $new_rt += 1; $new_hit = 4;
            break;
        case "ART":
            $result_list = ['1' => 10, '2' => 10, '3' => 10, '4' => 40, '5' => 30];
            $new_rt += 1; $new_hit = 2;
            if($new_art == 0) $new_czp = 0;
            if($new_get < 0) $new_get = 0;
            break;
        case "VoidEND":
            $result_list = ['1' => 80, '2' => 15, '3' => 4, '4' => 1];
            $new_rt += 1; $new_situation = 6;
            break;
        case "GPlus10":
            $result_list = ['1' => 15, '2' => 30, '3' => 45, '4' => 7, '5' => 3]; $new_art += 10; $new_hit = 5; $new_rt += 1; break;
        case "GPlus20":
            $result_list = ['1' => 10, '2' => 20, '3' => 50, '4' => 15, '5' => 5]; $new_art += 20; $new_hit = 5; $new_rt += 1; break;
        case "GPlus30":
            $result_list = ['1' => 10, '2' => 15, '3' => 50, '4' => 20, '5' => 5]; $new_art += 30; $new_hit = 5; $new_rt += 1; break;
        case "GPlus50":
            $result_list = ['1' => 5, '2' => 10, '3' => 45, '4' => 30, '5' => 10]; $new_art += 50; $new_hit = 5; $new_rt += 1; break;
        case "GPlus100":
            $result_list = ['1' => 5, '2' => 5, '3' => 10, '4' => 50, '5' => 30]; $new_art += 100; $new_hit = 5; $new_rt += 1; break;
        case "GPlus200":
            $result_list = ['1' => 5, '2' => 5, '3' => 10, '4' => 50, '5' => 30]; $new_art += 200; $new_hit = 5; $new_rt += 1; break;
        case "HeavenNone":
            $result_list = ['0' => 70, '1' => 20, '2' => 6, '3' => 3, '4' => 1]; $new_rt += 1; break;
        case "HGPlus30":
            $result_list = ['1' => 15, '2' => 30, '3' => 45, '4' => 7, '5' => 3]; $new_art += 30; $new_hit = 6; $new_rt += 1; break;
        case "HGPlus50":
            $result_list = ['1' => 10, '2' => 20, '3' => 50, '4' => 15, '5' => 5]; $new_art += 50; $new_hit = 6; $new_rt += 1; break;
        case "HGPlus100":
            $result_list = ['1' => 10, '2' => 15, '3' => 50, '4' => 20, '5' => 5]; $new_art += 100; $new_hit = 6; $new_rt += 1; break;
        case "HGPlus200":
            $result_list = ['1' => 5, '2' => 10, '3' => 45, '4' => 30, '5' => 10]; $new_art += 200; $new_hit = 6; $new_rt += 1; break;
        case "HGPlus300":
            $result_list = ['1' => 5, '2' => 5, '3' => 10, '4' => 50, '5' => 30]; $new_art += 300; $new_hit = 6; $new_rt += 1; break;
        case "HGPlus500":
            $result_list = ['1' => 5, '2' => 5, '3' => 10, '4' => 50, '5' => 30]; $new_art += 500; $new_hit = 6; $new_rt += 1; break;
    }

    if (!empty($result_list)) {
        $result_number = random_int(1, array_sum($result_list));
        $total_weight = 0;
        foreach ($result_list as $name => $weight) {
            $total_weight += $weight;
            if ($result_number <= $total_weight) {
                $new_staging = (int)$name; break;
            }
        }
    }

    // 6. 状況（ゲーム数消化やCZP）による状態移行判定
    if($new_situation == 1 && $new_count >= 5) { $new_situation = ($new_art >= 1) ? 6 : 0; $new_count = 0; }
    if($new_situation == 2 && $new_count >= 10) { $new_situation = ($new_art >= 1) ? 6 : 0; $new_count = 0; }
    if($new_situation == 3 && $new_count >= 20) { $new_situation = ($new_art >= 1) ? 6 : 0; $new_count = 0; }
    
    if($new_situation == 4 && $new_count >= 10 && $new_art == 0) { $new_situation = 5; $new_count = 0; }
    if($new_situation == 4 && $new_count >= 10 && $new_art >= 1) { $new_situation = 8; $new_count = 0; }
    
    if($new_situation == 5 && $new_count >= 22) { $new_situation = 0; $new_count = 0; }
    if($new_situation == 6 && $new_art <= 0) { $new_situation = 7; $new_count = 0; $new_art_count = 0; }
    if($new_situation == 7 && $new_count >= 500) { $new_situation = 0; }
    if($new_situation == 8 && $new_count >= 100) { $new_situation = 3; $new_count = 0; }
    if($new_situation == 10 && $new_count >= 5 && $new_role == "HeavenNone") { $new_situation = 6; }

    // CZPポイントMAXによるCZ突入判定
    if(($new_situation == 0 || $new_situation == 7) && $new_czp >= 1000 && $new_role != "Bonus") {
        $new_czp -= 1000; $new_situation = 4; $new_step = 1; $new_count = 0;
    }
    if($new_situation == 6 && $new_czp >= 300 && $new_role != "Bonus") {
        $new_czp -= 300; $new_situation = 4; $new_step = 1; $new_count = 0;
    }

    // 7. データベースの一括更新（ここで初めて1回だけクエリを飛ばす！）
    $sql_update = "UPDATE t_curse_o SET 
        situation = :situation, count = :count, art_count = :art_count, 
        czp = :czp, step = :step, role = :role, rt = :rt, art = :art, 
        get = :get, hit = :hit, staging = :staging, log = :log 
        WHERE mcid = :mcid";
    $stmt_update = $pdo->prepare($sql_update);
    $stmt_update->execute([
        ':situation' => $new_situation, ':count' => $new_count, ':art_count' => $new_art_count,
        ':czp' => $new_czp, ':step' => $new_step, ':role' => $new_role, ':rt' => $new_rt,
        ':art' => $new_art, ':get' => $new_get, ':hit' => $new_hit, ':staging' => $new_staging,
        ':log' => $new_log, ':mcid' => $mcid
    ]);

    // お金（ネバー）の更新
    if ($add_never != 0) {
        neverUpdate($mcid, $add_never, $ts, $ip, "SLOT[Curse・絶]", $log_info, $current_session, $pdo);
    }

    sessionUpdate($mcid, $pdo);
    
    // 8. すべて成功したらコミット
    $pdo->commit();

    // 演出画面へのリダイレクト
    if ($new_staging == 0 && $new_hit == 0) {
        header('Location: slot_top_o.php');
    } else {
        header('Location: slot_staging_o.php');
    }
    exit();

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    header('Location: slot_top_o.php');
    die('処理中にエラーが発生しました。');
}
?>