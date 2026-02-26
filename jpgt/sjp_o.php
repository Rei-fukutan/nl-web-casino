<?php
$session = $_GET["session"];
$pay = $_GET["pay"];
?>

<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../css/style.css">
        <title>JPガチャ結果</title>
    </head>
    <body>
        <h1><span class="gold">S JP当選！</span></h1>
        <h3><span class="gold">当選金額 : <?php echo number_format($pay) ?> N</span></h3>
        <h3><font color="#BE3232">+10,000 fpt</font></h3>
        <br>
        <font color=#ff66ff>称号が購入可能になりました。</font>
        <br>
        自動で画面が切り替わります。
        <meta http-equiv="refresh" content=" 10; url=jpgt_top_o.php?session=<?php echo $session; ?>">
    </body>
</html>