<?php

ini_set( 'display_errors', 1 );

try{     
    $pdo = new PDO('sqlite:../user.db');
}catch (PDOException $e){
    die ('DB Error');
}

$cnt = 0;
$player_cnt = 0;

    if (isset($_GET["session"]))
    {
        $session = $_GET["session"]; 

        $sql = "SELECT COUNT(session = '$session' OR NULL) FROM t_user";
        $all = $pdo->query($sql);
        $cnt = $all->fetchColumn();

        $sql = "SELECT * FROM t_user WHERE session = :session";
        $all = $pdo->prepare($sql);
        $all->bindValue(':session', "$session");
        $all->execute(); 

        while ($row = $all->fetch()) {
            $mcid= htmlspecialchars($row['mcid']);
            $never= htmlspecialchars($row['never']);
            $set_trophy= $row['set_trophy'];  
        }   

        $sql = "SELECT COUNT(mcid = '$mcid' OR NULL) FROM t_player";
        $all = $pdo->query($sql);
        $player_cnt = $all->fetchColumn();

        $sql = "SELECT * FROM t_bet_config";
        $all = $pdo->query($sql);
        while ($row = $all->fetch()) {
            $application_time= htmlspecialchars($row['application_time']);
        }
    }

if($application_time == 1 && $cnt == 1 && $player_cnt == 0)
{
?>
<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../css/style.css">
        <title>プレイヤー応募ページ</title>
    </head>
    <body>
        <div class="wrapper">
            <h1><span class="purple">プレイヤー応募ページ</span></h1>
            <hr>
        <h3>《<?php echo $set_trophy; ?>》<?php echo $mcid; ?></h3>
        <br>所持ネバー : <?php echo number_format($never); ?> N  
        <hr>
        <h2>参加料金 : 10,000,000 N</h2>
        <p>※参加者は抽選により選定されます。<br>
        落選してしまい、参加できなかった場合は、<br>
        参加料金は返金されるのでご安心ください。<br>
        <br>
        プレイヤーとして参加しながらBETするのも可です。<p>
        <hr>
        <h3><font color="red">参加規約</font></h3>
        <p>・試合において、ゲームの公平性を損なう言動(八百長など)を禁ずる。<br>
        ・参加者選定後の返金対応は原則受け付けないものとする。<br>
        ・試合開始時刻に連絡がつかない場合は強制敗北とみなす。<br>
        ・その他、主催者が不適切だと判断した言動が見られた場合は今後の参加を禁ずる。
        </p>
        <b>同意ボタン</b>
            <form method="POST" action="player_insert.php">
            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                規約に同意します : <input type="checkbox" required><br>
                <input type="submit" value="応募する">
            </form>
            <hr>
            <a href="bet_top.php?session=<?php echo $session; ?>">
            戻る
            </a>
       
        <footer class="footer">
                <p></p>
        </footer>
    </div>
</body>
</html>
<?php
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
    echo $count;
    echo $mcid;
    echo "重複したセッションを検出しました。<br>修復しますので再ログインをお願い致します。<br>自動で画面が切り替わります。";
    $_SESSION = array();
    @session_destroy();
    if (isset($_COOKIE["PHPSESSID"])) {
    setcookie("PHPSESSID", '', time() - 1800, '/');
    }
    session_start();   
    
    date_default_timezone_set('Asia/Tokyo');
    ini_set('display_errors',1);
    $session = session_id();
    $sql = "UPDATE t_user SET session = :session WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':session', $session);
    $all->bindValue(':mcid', $mcid);
    $all->execute();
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