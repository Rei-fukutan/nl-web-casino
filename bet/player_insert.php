<?php
include '../function/function.php';

    $mcid = $_POST["mcid"];
    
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
    $ip = $_SERVER["REMOTE_ADDR"] ;

    $cnt = 0;
    $player_cnt = 0;

    $sql = "SELECT COUNT(session = '$session' OR NULL) FROM t_user";
    $all = $pdo->query($sql);
    $cnt = $all->fetchColumn();

    $sql = "SELECT COUNT(mcid = '$mcid' OR NULL) FROM t_player";
    $all = $pdo->query($sql);
    $player_cnt = $all->fetchColumn();

    $sql = "SELECT * FROM t_bet_config";
    $all = $pdo->query($sql);
    while ($row = $all->fetch()) {
        $application_time= htmlspecialchars($row['application_time']);
    }

if($application_time == 1 && $cnt == 1 && $player_cnt == 0)
{
    if($never < 10000000) {
        $url = 'shortage.php?session='.$session;
        header('Location: '.$url);
        exit;
    }
    elseif($never >= 10000000) {
        neverUpdate($mcid,-10000000,$ts,$ip,"BET","Player",$session,$pdo);
    }
    
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
    $pdo->exec("INSERT INTO t_player(mcid,ts,ip,session) VALUES ('$mcid','$ts','$ip','$session')");

    $url = 'player_completion.php?session='.$session;

    header('Location: '.$url);
}

else if($application_time == 0)
{
?>
    <!DOCTYPE html>
    <html lang="ja">
        <head>
            <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>プレイヤー応募ページ</title>
        </head>
        <body>
            <h1><font color="red">応募受付期間外です。</font></h1>
            <p>自動で画面が切り替わります。</p>
            <meta http-equiv="refresh" content=" 3; url=bet_top.php?session=<?php echo $session; ?>">
        </body>
    </html>

    <?php
}

else if($player_cnt >= 1)
{
    echo "既に応募済みです。<br>自動で画面が切り替わります。";
    ?>
    <meta http-equiv="refresh" content=" 3; url=bet_top.php?session=<?php echo $session; ?>">
    <?php
}

else if($cnt > 1)
{
    echo "重複したセッションを検出しました。<br>修復しますので再ログインをお願い致します。<br>自動で画面が切り替わります。";
    sessionUpdate($mcid,$pdo);
    ?>
    <meta http-equiv="refresh" content=" 3; url=../login_form.php">
    <?php
}
else if(isset($_GET["session"]))
{
    echo "セッションが期限切れです。<br>自動で画面が切り替わります。";
    ?>
    <meta http-equiv="refresh" content=" 3; url=../login_form.php">
    <?php
}
else
{
    echo "不明なエラーです。<br>自動で画面が切り替わります。";
    ?>
    <meta http-equiv="refresh" content=" 3; url=../login_form.php">
    <?php
}
$pdo  = null;
?>

