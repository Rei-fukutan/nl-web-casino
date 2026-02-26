<?php
@session_destroy();
?>
<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>新規アカウント登録</title>
    </head>
    <body>
        <div class="wrapper">
            <h1>新規アカウント登録</h1>
            <hr>

            <form method="POST" action="register_insert.php">

                <dl>
                    <dt>MCID</dt>
                    <dd><input type="text" name="mcid" required class="text" placeholder="MCID"></dd>

                    <dt>パスワード</dt>
                    <dd><input type="password" name="password" required class="text" placeholder="パスワード"></dd>

                    <dt>パスワード確認</dt>
                    <dd><input type="password" name="password_check" required class="text" placeholder="パスワード確認"></dd>
                </dl>

                <p><input type="submit" value="登録"></p>
            </form>
            <hr>
            <a href="index.php">
            戻る
            </a>
       
    </div>
</body>
</html>