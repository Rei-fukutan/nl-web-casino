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
$mcid = $_SESSION['login_mcid']; // POSTではなくセッションから特定（なりすまし完全防止）
$value = (int)($_POST["value"] ?? 0); // マイナスで送られてくる価格（例: -500）
$info = $_POST["info"] ?? ''; // 購入内容の詳細
$buy_content = $_POST["buy_content"] ?? ''; // namespan_01 や trophy_900001 などのID

$ts = date("Y/m/d H:i:s");
$ip = $_SERVER["REMOTE_ADDR"];
$current_session = session_id();

// 残高チェック用に絶対値（プラスの価格）にしておく
$cost = abs($value);

// 3. 購入アイテムのテーブルとカラムの安全な判定（バリデーション）
// 送られてきたID（$buy_content）が、どのテーブルのどのカラムかを自動判別し、
// 不正な文字列（SQLインジェクション）はここで弾き落とします。
$target_table = '';

if (preg_match('/^namespan_(0[0-9]|10)$/', $buy_content)) {
    // namespan_00 〜 namespan_10 は t_namespan テーブル
    $target_table = 't_namespan';
} elseif (preg_match('/^trophy_90000[1-3]$/', $buy_content)) {
    // trophy_900001 〜 900003 は t_trophy テーブル
    $target_table = 't_trophy';
} elseif ($buy_content === 're_cntmemory') {
    // re_cntmemory は t_permission テーブル
    $target_table = 't_permission';
} else {
    die('不正なアイテムリクエストです。');
}

try {
    // 4. トランザクション開始（VIPpt減算とアイテム付与のズレを防ぐ）
    $pdo->beginTransaction();

    // 5. VIPptの残高確認
    $stmt_user = $pdo->prepare("SELECT vippt FROM t_user WHERE mcid = ?");
    $stmt_user->execute([$mcid]);
    $user_data = $stmt_user->fetch();

    if (!$user_data || $user_data['vippt'] < $cost) {
        $pdo->rollBack();
        header('Location: shortage.php'); // 不足している場合はエラー画面へ
        exit();
    }

    // 6. 二重購入の防止（既に所有しているかをチェック）
    // 安全が確認された $target_table と $buy_content を直接SQLに組み込む
    $stmt_check = $pdo->prepare("SELECT {$buy_content} FROM {$target_table} WHERE mcid = ?");
    $stmt_check->execute([$mcid]);
    $owned_data = $stmt_check->fetch();

    if ($owned_data && $owned_data[$buy_content] == 1) {
        $pdo->rollBack();
        die('既に所有しているアイテムです。');
    }

    // 7. VIPptの引き落としと履歴の保存
    // $value はマイナスの値なのでそのまま渡します
    // ※function.phpで修正済みの「VIPptUpdate()」を有効化して活用します
    VIPptUpdate($mcid, $value, $ts, $ip, $info, $current_session, $pdo);

    // 8. アイテムの付与（対象テーブルのフラグを1にする）
    $sql_update = "UPDATE {$target_table} SET {$buy_content} = 1 WHERE mcid = ?";
    $stmt_update = $pdo->prepare($sql_update);
    $stmt_update->execute([$mcid]);

    // セッション情報の更新
    sessionUpdate($mcid, $pdo);

    // すべて成功したら確定
    $pdo->commit();

    // 完了ページへ（URLの ?session=... を削除）
    header('Location: buy_comp.php');
    exit();

} catch (Exception $e) {
    // エラーが起きたらすべて無かったことにする（返金）
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    die('購入処理中にエラーが発生しました。');
}
?>