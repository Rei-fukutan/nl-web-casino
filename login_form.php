<?php
@session_destroy();
?>
<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>ログインページ</title>
    </head>
    <body>
        <div class="wrapper">
            <h1>ログインページ</h1>
            <hr>

            <form method="POST" action="mypage.php">

                <dl>

                <dt>MCID</dt>
                <dd><input type="text" name="mcid" required class="text" placeholder="MCID"></dd>

                <dt>パスワード</dt>
                <dd><input type="password" name="password" required class="text" placeholder="パスワード"></dd>
                </dl>

                <p><input type="submit" value="ログイン"></p>
            </form>
       
            <hr>
            <a href="index.php">
            戻る
            </a>
    </div>
</body>
</html>