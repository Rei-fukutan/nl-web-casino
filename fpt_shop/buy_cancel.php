<?php
session_start();

// 関数ファイルを読み込む
include '../function/function.php';

ini_set('display_errors', 1);
date_default_timezone_set('Asia/Tokyo');

// 1. ログインチェック
if (!isset($_SESSION['login_mcid'])) {
    header('Location: ../login_form.php');
    exit();
}

try {
    $pdo = new PDO('sqlite:../user.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die('DB Error');
}

// 2. データの受け取り
$mcid = $_SESSION['login_mcid']; // POSTではなくセッションから取得（他人のキャンセルを防止）
$id = $_POST["id"] ?? '';
$ts = date("Y/m/d H:i:s");
$ip = $_SERVER["REMOTE_ADDR"];
$current_session = session_id();

if (empty($id)) {
    die('不正なリクエストです。');
}

try {
    // 3. トランザクション開始（返金とステータス変更の不整合を防ぐ）
    $pdo->beginTransaction();

    // 4. キャンセル対象の申請データを取得
    // WHERE句に mcid = :mcid を追加し、他人の申請を絶対に操作できないようにする
    $sql = "SELECT * FROM t_buy WHERE id = :id AND mcid = :mcid";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', $id);
    $stmt->bindValue(':mcid', $mcid);
    $stmt->execute();
    
    $row = $stmt->fetch();

    if (!$row) {
        $pdo->rollBack();
        die('指定された申請データが見つかりません。');
    }

    $info = $row['info'];
    $value = (int)$row['value']; // 支払った金額（マイナスの値）

    // 5. ステータスチェック (0: 未処理 のみキャンセル可能)
    if ($info != 0) {
        $pdo->rollBack();
        // すでに処理済み、またはキャンセル済みの場合はエラー画面へ
        header('Location: ../already.php'); 
        exit();
    }

    // 6. 申請ステータスを「2（キャンセル）」に更新
    $sql_update = "UPDATE t_buy SET info = 2 WHERE id = :id";
    $stmt_update = $pdo->prepare($sql_update);
    $stmt_update->bindValue(':id', $id);
    $stmt_update->execute();

    // 7. fptの返金処理
    // t_buy の value はマイナスなので、絶対値（abs）を使ってプラスの返金額に変換する
    $refund_fpt = abs($value); 
    
    // function.php の fptUpdate を使用して、返金と履歴保存を同時に行う
    fptUpdate($mcid, $refund_fpt, $ts, $ip, "SHOP CANCEL", $current_session, $pdo);

    // 8. セッションIDの更新
    sessionUpdate($mcid, $pdo);

    // すべて成功したら確定
    $pdo->commit();

    // ショップトップページへ戻る（URLから ?session=... を削除）
    header('Location: shop_top.php');
    exit();

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    die('キャンセル処理中にエラーが発生しました。');
}
?>