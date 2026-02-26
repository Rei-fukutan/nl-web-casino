<?php
$session = $_GET["session"];
?>

<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>所持FPT不足</title>
    </head>
    <body>
        <h1>所持fptが不足しています。</h1>
        <p>fpt獲得後に再度お試しください。</p>
        <br>
        自動で画面が切り替わります。
        <meta http-equiv="refresh" content=" 2; url=../mypage.php?session=<?php echo $session; ?>">
    </body>
</html>