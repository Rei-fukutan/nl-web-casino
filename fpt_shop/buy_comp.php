<?php
$session = $_GET["session"];
?>

<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>完了画面</title>
    </head>
    <body>
        <h1><font color="green">購入が完了しました。</font></h1>
        <p>ご購入ありがとうございます。<br>
        確認次第アイテムのお渡しを行います。<br>
        お急ぎの場合は @fukutan までご連絡をお願い致します。</p>
        <br>
        自動で画面が切り替わります。
        <meta http-equiv="refresh" content=" 3; url=../mypage.php?session=<?php echo $session; ?>">
    </body>
</html>