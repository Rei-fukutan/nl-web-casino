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
$mcid = $_SESSION['login_mcid']; // POSTではなくセッションから取得（なりすまし防止）
$cnt = (int)($_POST["cnt"] ?? 0); // 換金するfptの数
$ts = date("Y/m/d H:i:s");
$ip = $_SERVER["REMOTE_ADDR"];
$current_session = session_id();

// 不正な値（0以下の換金）をブロック
if ($cnt <= 0) {
    die('不正なリクエストです。');
}

try {
    // 3. トランザクション開始（fpt減算とネバー加算の不整合を防ぐ）
    $pdo->beginTransaction();

    // 4. fptの残高確認 (function.php の関数を使用)
    $current_fpt = fptSelect($mcid, $pdo);

    // 所持fpt以上の換金を行おうとした場合はエラー画面へ弾く（無限増殖バグの防止）
    if ($current_fpt < $cnt) {
        $pdo->rollBack();
        header('Location: shortage.php');
        exit();
    }

    // 5. 計算処理
    // fptUpdate には減らす数（マイナス）を渡す
    $deduct_fpt = $cnt * -1;
    // 1fpt = 100,000 N のレートで計算
    $add_never = 100000 * $cnt;

    // 6. fptの引き落としと履歴保存
    fptUpdate($mcid, $deduct_fpt, $ts, $ip, "FPT売却", $current_session, $pdo);

    // 7. ネバーの加算と履歴保存
    neverUpdate($mcid, $add_never, $ts, $ip, "FPT売却", "{$cnt} fpt換金", $current_session, $pdo);

    // 8. セッションIDの更新
    sessionUpdate($mcid, $pdo);

    // すべて成功したら確定
    $pdo->commit();

    // 完了ページへ（URLから ?session=... を削除）
    header('Location: fpt_buy_comp.php');
    exit();

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    die('換金処理中にエラーが発生しました。');
}
?>