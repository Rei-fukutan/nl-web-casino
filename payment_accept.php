<?php
session_start();

// 修正した関数ファイルを読み込む
include 'function/function.php';

ini_set('display_errors', 1);
date_default_timezone_set('Asia/Tokyo');

// 1. ログインチェック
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

// 2. データの受け取り
$login_mcid = $_SESSION['login_mcid']; // 受理操作をしている本人
$id = $_POST["id"] ?? ''; // 申請ID
$ts = date("Y/m/d H:i:s");
$ip = $_SERVER["REMOTE_ADDR"];
$current_session = session_id();

if (empty($id)) {
    die('不正なリクエストです。');
}

try {
    // 3. 権限チェック (function.php の関数を使用)
    // 操作している本人が Premium 権限を持っているか確認
    $premium = permissionCheck($login_mcid, "premium", $pdo);
    if ($premium == 0) {
        header('Location: permission_error.php');
        exit();
    }

    // 4. トランザクション開始
    $pdo->beginTransaction();

    // 対象の申請データを取得
    $stmt = $pdo->prepare("SELECT * FROM t_pay WHERE id = ?");
    $stmt->execute([$id]);
    $pay_data = $stmt->fetch();

    if (!$pay_data) {
        $pdo->rollBack();
        die('指定された申請が見つかりません。');
    }

    $target_mcid = $pay_data['mcid']; // 申請をしたユーザー
    $value = $pay_data['value'];
    $info = $pay_data['info'];
    $division = $pay_data['division'];

    // 自分の申請を自分で受理することはできない（不正防止）
    if ($login_mcid === $target_mcid) {
        $pdo->rollBack();
        die('自分の申請を受理することはできません。');
    }

    // 5. 既に処理済み（infoが0以外）の場合はエラー画面へ
    if ($info != 0) {
        $pdo->rollBack();
        header('Location: already.php');
        exit();
    }

    // 入金申請以外は受理できない
    if ($division !== "入金") {
        $pdo->rollBack();
        die('入金申請以外は受理できません。');
    }

    // 6. 申請を「貸金中（info=3）」に更新
    $stmt_update = $pdo->prepare("UPDATE t_pay SET info = 3 WHERE id = ?");
    $stmt_update->execute([$id]);

    // 7. 申請者のネバーを増やし、履歴を残す (function.php の関数を使用)
    // 受理された側にネバーを付与します
    neverUpdate($target_mcid, $value, $ts, $ip, '受理', $login_mcid, $current_session, $pdo);

    // 8. 受理した側（自分）にも履歴を残す（誰の申請を助けたか）
    $sql_hist = "INSERT INTO t_history (mcid, value, ts, ip, division, info, session) VALUES (:mcid, 0, :ts, :ip, '貸金受理', :info, :session)";
    $stmt_hist = $pdo->prepare($sql_hist);
    $stmt_hist->execute([
        ':mcid' => $login_mcid,
        ':ts' => $ts,
        ':ip' => $ip,
        ':info' => $target_mcid, // 誰の申請を受理したか
        ':session' => $current_session
    ]);

    // セッションIDの更新
    sessionUpdate($login_mcid, $pdo);

    // すべて成功したら確定
    $pdo->commit();

    // マイページへ戻る
    header('Location: mypage.php');
    exit();

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    die('受理処理中にエラーが発生しました。');
}
?>