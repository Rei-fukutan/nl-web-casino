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
} catch (PDOException $e) {
    die('DB Error');
}

// 2. データの受け取り
$mcid = $_SESSION['login_mcid']; // POSTではなくセッションから取得してなりすまし防止
$namespan = $_POST["namespan"] ?? ''; // 選択された色のクラス名

try {
    // 3. 権限チェック：その色が本当に所有済みかを確認（セキュリティ強化）
    if ($namespan !== '') {
        $stmt_check = $pdo->prepare("SELECT * FROM t_namespan WHERE mcid = ?");
        $stmt_check->execute([$mcid]);
        $spans = $stmt_check->fetch();

        // 逆引き用の配列（安全な値のみを許可）
        $valid_spans = [
            'vip' => 'namespan_01',
            'gold' => 'namespan_02',
            'gaming_font' => 'namespan_03',
            'example' => 'namespan_04', // 追加の名前色があればここに定義
            'example' => 'namespan_05', // 追加の名前色があればここに定義
            'example' => 'namespan_06', // 追加の名前色があればここに定義
            'example' => 'namespan_07', // 追加の名前色があればここに定義
            'example' => 'namespan_08', // 追加の名前色があればここに定義
            'example' => 'namespan_09', // 追加の名前色があればここに定義
            'example' => 'namespan_10', // 追加の名前色があればここに定義
        ];

        if (!isset($valid_spans[$namespan]) || $spans[$valid_spans[$namespan]] != 1) {
            die('指定された名前色を所有していません。');
        }
    }

    // 4. 名前色の更新
    $sql = "UPDATE t_user SET name_span = :namespan WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':namespan', $namespan);
    $all->bindValue(':mcid', $mcid);
    $all->execute();

    // 5. セッション情報の更新（function.php の関数を使用）
    sessionUpdate($mcid, $pdo);

    // 6. マイページへ戻る（URLから ?session=... を削除）
    header('Location: ../mypage.php');
    exit();

} catch (Exception $e) {
    die('更新処理中にエラーが発生しました。');
}
?>