<?php
    $mcid = $_POST["mcid"];
    $cnt = $_POST["cnt"];

    $url = 'lottery.php?mcid='.$mcid.'&cnt='.$cnt;
    //header('Location: '.$url);
?>

<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>処理中</title>
    </head>
    <body>
        <h1>処理中です。しばらくお待ちください。</h1>
        <h3><font color="red">※この画面をリロードすると重複購入の恐れがあります。</font></h3>
        <meta http-equiv="refresh" content="0; url=<?php echo $url; ?>">
    </body>
</html>