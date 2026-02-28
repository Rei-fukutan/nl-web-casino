<?php
session_start();

// 先ほど修正した関数ファイルを読み込む
include 'function/function.php';

ini_set('display_errors', 1);
date_default_timezone_set('Asia/Tokyo');

// 1. ログインチェック（なりすまし防止）
if (!isset($_SESSION['login_mcid'])) {
    header('Location: login_form.php');
    exit();
}

try {
    $pdo = new PDO('sqlite:user.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die('DB Error');
}

// 2. 安全なセッションからデータを取得
$mcid = $_SESSION['login_mcid'];
$value = (int)($_POST["value"] ?? 0);
$division = $_POST["division"] ?? '';
$ts = date("Y/m/d H:i:s");
$ip = $_SERVER["REMOTE_ADDR"];
$current_session = session_id();

// 不正な金額や申請をブロック
if ($value <= 0 || ($division !== "入金" && $division !== "出金")) {
    die('不正なリクエストです。');
}

try {
    // 3. トランザクション開始（お金の消滅バグを防ぐ）
    $pdo->beginTransaction();

    // 先ほど作った function.php の関数を使って所持金を取得！
    $never = neverSelect($mcid, $pdo);

    // 4. 出金時の処理
    if ($division === "出金") {
        if ($never < $value) {
            $pdo->rollBack();
            header('Location: shortage.php'); // URLからsession除去
            exit();
        } else {
            // 残高を減らす（データベース側で直接減算して連打バグ防止）
            $stmt_update = $pdo->prepare("UPDATE t_user SET never = never - ? WHERE mcid = ?");
            $stmt_update->execute([$value, $mcid]);
            
            // ※もし「出金」の時も t_history（全体の履歴）に記録を残したい場合は、
            // 上の2行の代わりに function.php の neverUpdate() を使って、
            // neverUpdate($mcid, -$value, $ts, $ip, "出金", "", $current_session, $pdo);
            // と書くことも可能です。（今回は元の仕様に合わせてt_payへの登録のみにしています）
        }
    }

    // 5. 申請データ（t_pay）の作成
    $sql_pay = "INSERT INTO t_pay (ts, ip, mcid, value, division, session) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt_pay = $pdo->prepare($sql_pay);
    $stmt_pay->execute([$ts, $ip, $mcid, $value, $division, $current_session]);

    // セッションIDの更新（先ほど直した function.php の関数を使用！）
    sessionUpdate($mcid, $pdo);

    // すべて成功したら確定
    $pdo->commit();

    header('Location: pay_completion.php');
    exit();

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    die('処理中にエラーが発生しました。');
}
?>