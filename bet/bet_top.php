<?php

ini_set( 'display_errors', 1 );

try{     
    $pdo = new PDO('sqlite:../user.db');
}catch (PDOException $e){
    die ('DB Error');
}

$cnt = 0;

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
            $fpt= htmlspecialchars($row['fpt']);
            $set_trophy= $row['set_trophy'];   
            $vippt= htmlspecialchars($row['vippt']); 
            $name_span= htmlspecialchars($row['name_span']); 
        }   
        $sql = "SELECT * FROM t_bet_config";
        $all = $pdo->query($sql);

        while ($row = $all->fetch()) {
            $reception= htmlspecialchars($row['reception']);
            $game_master= htmlspecialchars($row['game_master']);
        }
    }



if($reception == 1 && $cnt == 1)
{
?>
<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../css/style.css">
        <title>BETゲーム トップ</title>
    </head>
    <body>
        <h1><span class="purple">BETゲーム</span></h1>

        <a href="player_form.php?session=<?php echo $session; ?>">
        プレイヤー応募ページ
        </a>
        <br>
        <hr>
        <form action="bet_top.php?session=<?php echo $session; ?>" method="POST">
            <input type="submit" value="更新">
        </form>
        <hr>
        <h3>《<?php echo $set_trophy; ?>》<span class="<?php echo $name_span; ?>"><?php echo $mcid; ?></span></h3>
        <br><font color="#E6DC00"><b>所持ネバー : <?php echo number_format($never); ?> N</b></font>
        <br><font color="#BE3232"><b>所持fpt : <?php echo number_format($fpt); ?> pt </b></font>
        <br><font color="#5555BE"><b>所持VIPpt : <?php echo number_format($vippt); ?> pt </b></font>
        <hr>
    <br>
    <h3>現在のゲームマスター : <font color=purple><?php echo $game_master; ?></font></h3>
    <p>
    BET金額に応じて倍率が変動致します。<br>
    BET後の返金はできませんのでご注意ください。</p><br>
    <hr>
    <?php
    $sql = "SELECT * FROM t_bet";
    $all = $pdo->query($sql);

    $sum = 0;

    while ($row = $all->fetch()) 
    {
        $bet_value= htmlspecialchars($row['bet_value']);
        
        $sum += $bet_value;
    }

    echo "<h2>現在のBET総額 : ".number_format($sum)." N</h2>";
    ?>

        <table border="1">
            <tr>
            <th>ユーザー名</th>
            <th>総BET額</th>
            <th>賞金倍率</th>
            <th>勝率</th>
            <th>BETする</th>
            </tr>

            <?php
            $sql = "SELECT * FROM t_player WHERE active = 1";
            $all = $pdo->query($sql);
            
            while ($row = $all->fetch()) 
            {
                echo "<tr>";
                $bet_player= htmlspecialchars($row['mcid']);

                $trophy_sql = "SELECT * FROM t_user WHERE mcid = :bet_player";
                $trophy_all = $pdo->prepare($trophy_sql);
                $trophy_all->bindValue(':bet_player', "$bet_player");
                $trophy_all->execute(); 

                while ($trophy_row = $trophy_all->fetch()) {
                    $bet_trophy= $trophy_row['set_trophy'];   
                    $bet_namespan= $trophy_row['name_span'];   
                    $player_win= $trophy_row['player_win'];   
                    $player_lose= $trophy_row['player_lose'];   
                }   

                echo "<td><b>《".$bet_trophy."》<span class=\"".$bet_namespan."\">".$bet_player."</span></b></td> ";

                $bet_sql = "SELECT * FROM t_bet WHERE bet_player = :bet_player";
                $bet_all = $pdo->prepare($bet_sql);
                $bet_all->bindValue(':bet_player', $bet_player);
                $bet_all->execute(); 

                $bet_sum = 0;
            
                while ($bet_row = $bet_all->fetch()) 
                {
                    $bet_value= htmlspecialchars($bet_row['bet_value']);
                    
                    $bet_sum += $bet_value;
                }

                echo "<td>".number_format($bet_sum)." N</td>";

                if($bet_sum > 0)
                {
                    $mag = round(($sum / $bet_sum) *0.9,2);
                }
                else
                {
                    $mag = 0;
                }

                if($mag < 1.1)
                {
                    $mag = 1.10;
                }

                ?>
                <td><?php echo $mag; ?>倍</td> 
                <td><?php 
                if($player_win == 0 && $player_lose == 0) {
                    echo "初試合";
                }
                else if($player_win == 0) {
                    echo "0 %";
                }
                else {
                    echo round($player_win/($player_win+$player_lose)*100,2)." %";
                }

                ?>
                
                </td> 


                
                <form method="POST" action="bet_form.php">
                    <input type="hidden" name="mcid" value="<?php echo $mcid?>">
                    <input type="hidden" name="bet_player" value="<?php echo $bet_player?>">
                    <input type="hidden" name="session" value="<?php echo $session?>">
                    <td><input type="submit" name="" value="BET"></td>
                </form>

                </tr>

                <?php
            }
            ?>

        </table>
        <hr>
        <h3><?php echo $mcid; ?>様のBET状況</h3>
        <table border="1">  
              <tr>
              <th>ID</th>
              <th>BETプレイヤー</th>
              <th>BET金額</th>
              <th>BET時刻</th>
              <th>賞金倍率</th>
              <th>勝利時配当</th>
            </tr>
        <?php
        $sql = "SELECT * FROM t_bet WHERE mcid = :mcid";
        $all = $pdo->query($sql);
        $all->bindValue(':mcid', $mcid);
        $all->execute();
        while ($row = $all->fetch()) {
            $id= htmlspecialchars($row['id']);
            $bet_value= htmlspecialchars($row['bet_value']);
            $bet_player= htmlspecialchars($row['bet_player']);
            $ts= htmlspecialchars($row['ts']);
                ?>

                <tr>
                <td><?php echo $id; ?></td>
                <td><?php echo $bet_player; ?></td>
                <td><?php echo number_format($bet_value); ?> N</td>
                <td><?php echo $ts; ?></td>

                <?php
                $bet_sql = "SELECT * FROM t_bet WHERE bet_player = :bet_player";
                $bet_all = $pdo->prepare($bet_sql);
                $bet_all->bindValue(':bet_player', $bet_player);
                $bet_all->execute(); 

                $bet_sum = 0;
            
                while ($bet_row = $bet_all->fetch()) 
                {
                    $bet_value_all= htmlspecialchars($bet_row['bet_value']);
                    
                    $bet_sum += $bet_value_all;
                }

                if($bet_sum > 0)
                {
                    $mag = round(($sum / $bet_sum) *0.9,2);
                }
                else
                {
                    $mag = 0;
                }

                if($mag < 1.1)
                {
                    $mag = 1.10;
                }

                ?>
                <td><?php echo $mag; ?>倍</td> 
                <td><?php echo number_format($bet_value*$mag); ?> N</td>
                </tr>
                <?php
            }
            ?>
        </table>
        <hr>
        <a href="../mypage.php?session=<?php echo $session; ?>">
        マイページへ
        </a>
    </body>
</html>

<?php
}

else if($reception == 0)
{
?>
    <!DOCTYPE html>
    <html lang="ja">
        <head>
            <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>BETゲーム トップ</title>
        </head>
        <body>
            <h1><font color="red">現在開催期間外です。</font></h1>
            <p>自動で画面が切り替わります。</p>
            <meta http-equiv="refresh" content=" 2; url=../mypage.php?session=<?php echo $session; ?>">
        </body>
    </html>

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