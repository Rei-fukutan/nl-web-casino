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

$mcid = $_SESSION['login_mcid'];
$cnt = (int)($_POST["cnt"] ?? 0);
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

if ($cnt <= 0) die('不正なリクエストです。');

try {
    // 2. トランザクション開始
    $pdo->beginTransaction();

    // ユーザー情報の取得と残高チェック
    $never = neverSelect($mcid, $pdo);
    $bet = $cnt * 100000;

    if ($never < $bet) {
        $pdo->rollBack();
        header('Location: shortage.php');
        exit();
    }

    // [絶]用の総ハマり回数を t_jpgt_o から取得
    $stmt_jp = $pdo->query("SELECT SUM(cnt) as total_cnt FROM t_jpgt_o");
    $jp_data = $stmt_jp->fetch();
    $current_sum = (int)($jp_data['total_cnt'] ?? 0);

    // 今回の回転データを記録
    $stmt_insert = $pdo->prepare("INSERT INTO t_jpgt_o(mcid, cnt, sum, ts, ip, session) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt_insert->execute([$mcid, $cnt, $current_sum, $ts, $ip, $current_session]);

    // 抽選用重み設定（[絶]仕様：1倍の1/10の難易度）
    $weight_list = [];
    if ($cnt == 1)    $weight_list = ['Lost' => 999990, 'SJP' => 5, 'LJP' => 5];
    if ($cnt == 10)   $weight_list = ['Lost' => 99990,  'SJP' => 5, 'LJP' => 5];
    if ($cnt == 100)  $weight_list = ['Lost' => 9990,   'SJP' => 5, 'LJP' => 5];
    if ($cnt == 1000) $weight_list = ['Lost' => 900,    'SJP' => 5, 'LJP' => 5];
    if ($cnt == 10000) $weight_list = ['Lost' => 90,    'SJP' => 5, 'LJP' => 5];

    $result_number = random_int(1, array_sum($weight_list));
    $total_weight = 0;
    $result = "Lost";

    foreach ($weight_list as $name => $weight) {
        $total_weight += $weight;
        if ($result_number <= $total_weight) {
            $result = $name;
            break;
        }
    }

    // ネバー消費処理
    neverUpdate($mcid, -$bet, $ts, $ip, "JPGT", "Lost", $current_session, $pdo);

    if ($result === "Lost") {
        $pdo->commit();
        header('Location: lost_o.php');
        exit();
    }

    // --- 当選時の処理 ---
    $pay = 0;
    $info = "";
    $trophy_col = "";

    // [絶]用配当計算
    if ($result === "SJP") {
        $pay = 6500000000 + ($current_sum * 10000); // 65億〜
        $info = "S JP [絶]";
        $trophy_col = "trophy_300000";
    } else if ($result === "LJP") {
        $pay = 2500000000 + ($current_sum * 50000); // 25億〜
        $info = "L JP [絶]";
        $trophy_col = "trophy_300001";
    }

    // 当選金の付与（[絶]は報酬も10倍の +10,000 fpt）
    neverUpdate($mcid, $pay, $ts, $ip, "JPGT", $info, $current_session, $pdo);
    fptUpdate($mcid, 10000, $ts, $ip, $info, $current_session, $pdo);

    // JP履歴に保存
    $stmt_his = $pdo->prepare("INSERT INTO t_jphis(mcid, cnt, sum, jp, pay, ts, ip, session) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt_his->execute([$mcid, $cnt, $current_sum, $info, $pay, $ts, $ip, $current_session]);

    // [絶]用JPデータの初期化
    $pdo->exec("DELETE FROM t_jpgt_o");
    $pdo->exec("UPDATE sqlite_sequence SET seq = 0 WHERE name = 't_jpgt_o'");

    // 称号の付与チェック
    $stmt_t = $pdo->prepare("SELECT * FROM t_trophy WHERE mcid = ?");
    $stmt_t->execute([$mcid]);
    $trophies = $stmt_t->fetch();

    if ($trophies) {
        if ($trophies[$trophy_col] == 0) {
            $pdo->prepare("UPDATE t_trophy SET $trophy_col = 2 WHERE mcid = ?")->execute([$mcid]);
        }
        // 「JPの支配者」(150億以上 で判定)
        if ($trophies['trophy_300002'] == 0 && $pay >= 15000000000) {
            $pdo->prepare("UPDATE t_trophy SET trophy_300002 = 2 WHERE mcid = ?")->execute([$mcid]);
        }
    }

    sessionUpdate($mcid, $pdo);
    $pdo->commit();

    // 10倍専用の当選画面へ
    $redirect = ($result === "SJP") ? "sjp_o.php" : "ljp_o.php";
    header("Location: $redirect?pay=$pay");
    exit();
} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    die('処理中にエラーが発生しました。');
}
