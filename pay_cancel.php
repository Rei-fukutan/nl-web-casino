<?php
session_start();

// 関数ファイルを読み込む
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
$mcid = $_SESSION['login_mcid'];
$id = $_POST["id"] ?? '';
$ts = date("Y/m/d H:i:s");
$ip = $_SERVER["REMOTE_ADDR"];
$current_session = session_id();

if (empty($id)) {
    die('不正なリクエストです。');
}

try {
    // 3. トランザクション開始
    $pdo->beginTransaction();

    // 対象の申請データを取得（本人確認を含む）
    $sql = "SELECT * FROM t_pay WHERE id = :id AND mcid = :mcid";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', $id);
    $stmt->bindValue(':mcid', $mcid);
    $stmt->execute();
    $row = $stmt->fetch();

    if (!$row) {
        $pdo->rollBack();
        die('指定された申請が見つかりません。');
    }

    $info = $row['info'];
    $division = $row['division'];
    $value = $row['value'];

    // 4. 既に処理済み（infoが0以外）の場合はエラー画面へ
    if ($info != 0) {
        $pdo->rollBack();
        header('Location: already.php');
        exit();
    }

    // 5. 申請を「取消（info=2）」に更新
    $sql_update = "UPDATE t_pay SET info = 2 WHERE id = :id";
    $stmt_update = $pdo->prepare($sql_update);
    $stmt_update->bindValue(':id', $id);
    $stmt_update->execute();

    // 6. 出金申請のキャンセルの場合、ネバーをユーザーに返却する
    if ($division == "出金") {
        // neverUpdate 関数を使って、所持金を増やし、履歴を残す
        neverUpdate($mcid, $value, $ts, $ip, '取消', '出金申請の取消', $current_session, $pdo);
    }

    // セッションIDの更新
    sessionUpdate($mcid, $pdo);

    // すべて成功したら確定
    $pdo->commit();

    // マイページへ戻る
    header('Location: mypage.php');
    exit();

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    die('キャンセル処理中にエラーが発生しました。');
}
?>