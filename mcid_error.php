<?php
$session = $_GET["session"];
?>

<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>MCIDエラー</title>
    </head>
    <body>
        <h1>MCIDエラー</h1>
        <p>送金相手のMCIDをご確認ください。</p>
        <br>
        自動で画面が切り替わります。
        <meta http-equiv="refresh" content=" 2; url=mypage.php?session=<?php echo $session; ?>">
    </body>
</html>