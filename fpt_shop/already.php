<?php
$session = $_GET["session"];
?>

<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>エラー</title>
    </head>
    <body>
        <h1>承諾済みの申請です。</h1>
        <p>既に処理が完了しているため、キャンセルできませんでした。</p>
        <br>
        自動で画面が切り替わります。
        <meta http-equiv="refresh" content=" 3; url=../mypage.php?session=<?php echo $session; ?>">
    </body>
</html>