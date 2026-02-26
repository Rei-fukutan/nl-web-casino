<?php
$session = $_GET["session"];
$gatya = $_GET["gatya"];
$span = $_GET["span"];
$result = $_GET["result"];
$pass = $_GET["pass"];
?>

<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../css/style.css">
        <title>ガチャ結果</title>
    </head>
    <body>
        <h1><span class="metal_green"><?php echo $gatya; ?> 結果</span></h1>
        <?php
            if($result == "ハズレ"){
                echo "<h3>残念...ハズレ...</h3><p>また遊んでね！</p>";
            }
            else{
                echo "<h3><span class=\"$span\"><b>$result</b> を獲得しました！</span></h3>";
            }
        ?>
        <br>

        <?php
            if(($result == "50億N") || ($result == "マナサプライヤーⅡ") || ($result == "ジュエリー3個")){
                echo "<font color=#ff66ff>称号が購入可能になりました。</font>";
            }
        ?>

        <br>
        自動で画面が切り替わります。
        <meta http-equiv="refresh" content="1; url=<?php echo $pass; ?>?session=<?php echo $session; ?>">
    </body>
</html>