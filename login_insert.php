<?php
session_start();

ini_set('display_errors', 1);
date_default_timezone_set('Asia/Tokyo');

try {
    $pdo = new PDO('sqlite:user.db');
} catch (PDOException $e) {
    die('DB Error');
}

if (isset($_POST["mcid"]) && isset($_POST["password"])) {
    $mcid = $_POST["mcid"];
    $password = $_POST["password"];

    // ユーザー情報の確認
    $sql = "SELECT * FROM t_user WHERE mcid = :mcid AND password = :password";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':mcid', $mcid);
    $stmt->bindValue(':password', $password);
    $stmt->execute();
    
    if ($row = $stmt->fetch()) {
        // ログイン成功：サーバー側に「誰がログインしたか」を安全に記憶させる
        session_regenerate_id(true); // セキュリティ強化（古いセッションを破棄）
        $_SESSION['login_mcid'] = $row['mcid']; // MCIDをセッションに保存
        
        $current_session = session_id();
        
        // 既存の重複チェックシステム用にDBのsessionも更新しておく
        $sql_update = "UPDATE t_user SET session = :session WHERE mcid = :mcid";
        $update = $pdo->prepare($sql_update);
        $update->bindValue(':session', $current_session);
        $update->bindValue(':mcid', $mcid);
        $update->execute();

        // 「記憶する」にチェックが入っていればCookieを保存する
        if (isset($_POST['save']) && $_POST['save'] === 'on') {
            setcookie('save_mcid', $mcid, time() + 60 * 60 * 24 * 9999, '/');
            setcookie('save_pass', $password, time() + 60 * 60 * 24 * 9999, '/');
        } else {
            // チェックが外れていたら、過去のCookieを削除する
            setcookie('save_mcid', '', time() - 3600, '/');
            setcookie('save_pass', '', time() - 3600, '/');
        }

        // URLに ?session=... を付けずに移動！
        header("Location: mypage.php");
        exit();
    } else {
        // ログイン失敗
        echo "IDとパスワードが一致しません。<br>自動で画面が切り替わります。";
        echo '<meta http-equiv="refresh" content="3; url=login_form.php">';
        exit();
    }
} else {
    header("Location: login_form.php");
    exit();
}
?>