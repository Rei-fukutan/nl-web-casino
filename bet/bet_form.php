<?php
    ini_set( 'display_errors', 1 );

    try{     
        $pdo = new PDO('sqlite:../user.db');
    }catch (PDOException $e){
        die ('DB Error');
    }

    $mcid = $_POST["mcid"];
    $bet_player = $_POST["bet_player"];
    $session = $_POST["session"];

    $sql = "SELECT * FROM t_user WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':mcid', "$mcid");
        $all->execute(); 

        while ($row = $all->fetch()) {
            $never= htmlspecialchars($row['never']);
            $set_trophy= $row['set_trophy'];  
        }   

    $sql = "SELECT * FROM t_bet_config";
    $all = $pdo->query($sql);
    while ($row = $all->fetch()) {
        $bet_time= htmlspecialchars($row['bet_time']);
    }

if($bet_time == 1)
{
?>

<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../css/style.css">
        <title>BETページ</title>
    </head>
    <body>
        <h1><span class="purple"><?php echo $bet_player; ?> | BETページ</span></h1>
        <hr>
        <h3>《<?php echo $set_trophy; ?>》<?php echo $mcid; ?></h3>
        <br>所持ネバー : <?php echo number_format($never); ?> N  
        <hr>

        <form method="POST" action="bet_insert.php">

            <dl>
            <dt>MCID ※変更不可</dt>
            <dd><input type="text" readonly name="mcid" required class="text" placeholder="MCID" value="<?php echo $mcid; ?>"></dd>

            <dt>BET金額 ※10万~5億まで|10万の倍数でのみBET可能</dt>
            <dd><input type="number" min="100000" max="500000000" step="100000" name="bet_value" value="100000" required class="text" placeholder="BET金額"></dd>

            <dt>投票ユーザー ※変更不可</dt>
            <dd><input type="text" readonly name="bet_player" required class="text" placeholder="投票ユーザー" value="<?php echo $bet_player; ?>"></dd>
            <br>
            
            <dt>確認ボタン</dt>
            <dd><input type="checkbox" required></dd>

            </dl>

            <p><input type="submit" value="BET確定"></p>
        </form>
        <hr>
        <a href="bet_top.php?session=<?php echo $session; ?>">
        戻る
        </a>   
    </body>
</html>

<?php
}

else if($bet_time == 0) 
{
    ?>
    <!DOCTYPE html>
        <html lang="ja">
            <head>
                <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
                <meta http-equiv="X-UA-Compatible" content="IE=edge">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>BET確認画面</title>
            </head>
            <body>
                <h1><font color="red">BET受付期間外です。</font></h1>
                <h3>自動で画面が切り替わります。</h3>

                <meta http-equiv="refresh" content=" 3; url=bet_top.php?session=<?php echo $session; ?>">
            </body>
        </html>
    <?php
}
else {
    echo "Error";
}
$pdo  = null;
?>