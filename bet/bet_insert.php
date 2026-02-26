<?php
include '../function/function.php';

    $mcid = $_POST["mcid"];
    $bet_value = $_POST["bet_value"];
    $bet_player = $_POST["bet_player"];

    date_default_timezone_set('Asia/Tokyo');
    ini_set('display_errors',1);

    try{
        $pdo = new PDO('sqlite:../user.db');
    }catch(PDOException $e){
        die('DB Error');
    }

    $never = neverSelect($mcid,$pdo);
    $session = sessionUpdate($mcid,$pdo);
    $ts = date("Y/m/d H:i:s");
    $ip = $_SERVER["REMOTE_ADDR"];

    $sql = "SELECT * FROM t_bet_config";
    $all = $pdo->query($sql);
    while ($row = $all->fetch()) {
        $bet_time= htmlspecialchars($row['bet_time']);
    }



    if($bet_time == 1)
    {
        if($never < $bet_value) {
            $url = 'shortage.php?session='.$session;
            header('Location: '.$url);
            exit;
        }
        elseif($never >= $bet_value) {
            neverUpdate($mcid,$bet_value * -1,$ts,$ip,"BET","BET",$session,$pdo);
        }
    
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
            $pdo->exec("INSERT INTO t_bet(mcid,bet_value,bet_player,ts,ip,session) VALUES ('$mcid','$bet_value','$bet_player','$ts','$ip','$session')");

            $bet_url = 'bet_completion.php?session='.$session;

            header('Location: '.$bet_url);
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

    else
    {
        echo "Error";
    }
?>

