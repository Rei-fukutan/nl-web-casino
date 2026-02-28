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
$mcid = $_SESSION['login_mcid']; // POSTではなくセッションから特定（なりすまし防止）
$value = (int)($_POST["value"] ?? 0); // 価格（マイナスの値で送られてきます）
$info = $_POST["info"] ?? ''; // 称号名
$change_trophy = $_POST["change_trophy"] ?? ''; // trophy_100000 などのID
$ts = date("Y/m/d H:i:s");
$ip = $_SERVER["REMOTE_ADDR"];
$current_session = session_id();

// 3. 対象の称号カラム名のバリデーション（セキュリティ強化）
// 送られてきた文字列が「trophy_」に続く「数字6桁」であるかを厳密にチェックします。
// これにより、SQLインジェクションや不正なカラム名でのアクセスを100%防ぎます。
if (!preg_match('/^trophy_\d{6}$/', $change_trophy)) {
    die('不正なリクエストです。');
}

try {
    // 4. トランザクション開始（お金と称号の不整合を防ぐ）
    $pdo->beginTransaction();

    // 自分の残高確認 (function.php の関数を使用)
    $never = neverSelect($mcid, $pdo);

    // $value はマイナスで送られてくるため、絶対値（abs）に変換して所持金と比較
    $cost = abs($value);

    if ($never < $cost) {
        $pdo->rollBack();
        header('Location: ../shortage.php'); // 残高不足エラーページへ
        exit();
    }

    // 5. すでに購入済みかどうかの確認
    $stmt_check = $pdo->prepare("SELECT * FROM t_trophy WHERE mcid = ?");
    $stmt_check->execute([$mcid]);
    $trophies = $stmt_check->fetch();

    // 購入しようとしている称号のフラグが既に「1（所有）」の場合はエラー
    if (!$trophies || $trophies[$change_trophy] == 1) {
        $pdo->rollBack();
        die('既に所有しているか、購入できない称号です。');
    }

    // 6. ネバーの減算と履歴の保存 (function.php の関数を使用)
    // $value はマイナスの値なので、そのまま渡せば引き算処理されます
    neverUpdate($mcid, $value, $ts, $ip, 'Trophy', $info, $current_session, $pdo);

    // 7. 称号の付与（フラグを1にする）
    // バリデーション済みの安全な $change_trophy を直接SQLに組み込みます
    $sql_update = "UPDATE t_trophy SET {$change_trophy} = 1 WHERE mcid = :mcid";
    $stmt_update = $pdo->prepare($sql_update);
    $stmt_update->bindValue(':mcid', $mcid);
    $stmt_update->execute();

    // セッションIDの更新
    sessionUpdate($mcid, $pdo);

    // すべて成功したら確定
    $pdo->commit();

    // 完了ページへ（URLからsessionを削除）
    header('Location: buy_comp.php');
    exit();

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    die('購入処理中にエラーが発生しました。');
}
?>