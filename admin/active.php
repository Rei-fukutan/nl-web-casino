<?php
include '../function/function.php';

date_default_timezone_set('Asia/Tokyo');
ini_set( 'display_errors', 1 );

try{     
    $pdo = new PDO('sqlite:../user.db');
}catch (PDOException $e){
    die ('DB Error');
}

if(!empty($_POST['delete'])) {
    echo "データクリアを行いました。";
  
    $sql = "DELETE FROM t_player";
    $all = $pdo->query($sql);
  
    $sql = "UPDATE sqlite_sequence SET seq = 0 WHERE name = :t_player";
    $all = $pdo->prepare($sql);
    $all->bindValue(':t_player', "t_player");
    $all->execute();
  }

if(isset($_POST['active_update'])) 
{
    $mcid= $_POST["mcid"];
    $change_active= $_POST["change_active"];

    $sql = "UPDATE t_player SET active = :change_active WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':change_active', $change_active);
    $all->bindValue(':mcid', $mcid);
    $all->execute();
}

if(isset($_POST['player_delete'])) 
{
    $mcid= $_POST["mcid"];
    $id= $_POST["id"];
    echo "ID$id : $mcid の削除を行いました。";

    $sql = "DELETE FROM t_player WHERE id = :id";
    $all = $pdo->query($sql);
    $all->bindValue(':id', $id);
    $all->execute();
}

if(isset($_POST['random_active'])) 
{
    $sql = "SELECT COUNT(*) FROM t_player";
    $all = $pdo->query($sql);
    $player_cnt = $all->fetchColumn();

    $hit = random_int(1, $player_cnt);

    $sql = "SELECT * FROM t_player WHERE id = :hit";
    $all = $pdo->prepare($sql);
    $all->bindValue(':hit', "$hit");
    $all->execute(); 
    while ($row = $all->fetch()) {
        $id= htmlspecialchars($row['id']);  
        $mcid= htmlspecialchars($row['mcid']);    
    }  

    $sql = "UPDATE t_player SET active = 1 WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':mcid', $mcid);
    $all->execute();

    echo "ID$id : $mcid をアクティブ化しました。";
}

if(isset($_POST['cashback'])) 
{
    echo "以下のプレイヤーに返金を行い削除しました。";
    $sql = "SELECT * FROM t_player WHERE active = 0";
    $all = $pdo->query($sql);
    
    while ($row = $all->fetch()) 
    {
        $id= htmlspecialchars($row['id']);
        $mcid= htmlspecialchars($row['mcid']);
        $ts = date("Y/m/d H:i:s");
        $ip = $_SERVER["REMOTE_ADDR"];
        
        echo "<br>ID$id : $mcid";

        neverUpdate($mcid,10000000,$ts,$ip,"BET","CashBack","None",$pdo);

        $del_sql = "DELETE FROM t_player WHERE id = :id";
        $del_all = $pdo->query($del_sql);
        $del_all->bindValue(':id', $id);
        $del_all->execute();
    }
}

if(isset($_POST['winner'])) 
{
    echo "以下のプレイヤーに勝者として賞金を付与し、アクティブユーザーを削除しました。";

    $mcid= $_POST["mcid"];
    $id= $_POST["id"];

    $ts = date("Y/m/d H:i:s");
    $ip = $_SERVER["REMOTE_ADDR"];

    $sql = "SELECT COUNT(*) FROM t_player WHERE active = 1";
    $all = $pdo->query($sql);
    $cnt = $all->fetchColumn();

    $sql = "SELECT * FROM t_bet";
    $all = $pdo->query($sql);
    $sum = 0;
    while ($row = $all->fetch()) 
    {
        $bet_value= htmlspecialchars($row['bet_value']);
        $sum += $bet_value;
    }

    $sql = "SELECT * FROM t_user WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':mcid', "$mcid");
    $all->execute(); 
    while ($row = $all->fetch()) 
    {
        $player_win= htmlspecialchars($row['player_win']);
        $continue_win= htmlspecialchars($row['continue_win']);
        $trophy_600000= htmlspecialchars($row['trophy_600000']);
        $trophy_600001= htmlspecialchars($row['trophy_600001']);

        $player_win = $player_win + 1;
        $continue_win = $continue_win + 1;

        $sql = "UPDATE t_user SET player_win = :player_win WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':player_win', $player_win);
        $all->bindValue(':mcid', $mcid);
        $all->execute();

        $sql = "UPDATE t_user SET continue_win = :continue_win WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':continue_win', $continue_win);
        $all->bindValue(':mcid', $mcid);
        $all->execute();

        $fpt = floor($sum / 10000000);

        neverUpdate($mcid,10000000*$cnt,$ts,$ip,"BET","WIN","None",$pdo);
        fptUpdate($mcid,$fpt,$ts,$ip,"BET","None",$pdo);

        if($trophy_600000 == 0 && $continue_win == 2) {
            $change_trophy = 2;
            $sql = "UPDATE t_trophy SET trophy_600000 = :change_trophy WHERE mcid = :mcid";

            $all = $pdo->prepare($sql);
            $all->bindValue(':change_trophy', $change_trophy);
            $all->bindValue(':mcid', $mcid);
            $all->execute();
        }

        if($trophy_600001 == 0 && $continue_win == 4) {
            $change_trophy = 2;
            $sql = "UPDATE t_trophy SET trophy_600001 = :change_trophy WHERE mcid = :mcid";

            $all = $pdo->prepare($sql);
            $all->bindValue(':change_trophy', $change_trophy);
            $all->bindValue(':mcid', $mcid);
            $all->execute();
        }

        $sql = "DELETE FROM t_player WHERE mcid = :mcid";
        $all = $pdo->query($sql);
        $all->bindValue(':mcid', $mcid);
        $all->execute();
        
        echo "<br>ID$id : $mcid に賞金".number_format(10000000*$cnt)." Nと ".$fpt." fptを付与しました。";
    }

    $sql = "SELECT * FROM t_player WHERE active = 1";
    $all = $pdo->query($sql);
    while ($row = $all->fetch()) 
    {
        $id= htmlspecialchars($row['id']);
        $mcid= htmlspecialchars($row['mcid']);

        $loser_sql = "SELECT * FROM t_user WHERE mcid = :mcid";
        $loser_all = $pdo->prepare($loser_sql);
        $loser_all->bindValue(':mcid', "$mcid");
        $loser_all->execute(); 
        while ($loser_row = $loser_all->fetch()) {
            $player_lose= $loser_row['player_lose'];   
            $player_lose = $player_lose + 1;
        }   

        $loser_sql = "UPDATE t_user SET player_lose = :player_lose WHERE mcid = :mcid";
        $loser_all = $pdo->prepare($loser_sql);
        $loser_all->bindValue(':player_lose', $player_lose);
        $loser_all->bindValue(':mcid', $mcid);
        $loser_all->execute();

        $loser_sql = "UPDATE t_user SET continue_win = 0 WHERE mcid = :mcid";
        $loser_all = $pdo->prepare($loser_sql);
        $loser_all->bindValue(':mcid', $mcid);
        $loser_all->execute();

        $del_sql = "DELETE FROM t_player WHERE id = :id";
        $del_all = $pdo->query($del_sql);
        $del_all->bindValue(':id', $id);
        $del_all->execute();

        echo "<br>ID$id : $mcid を敗者として更新しました。";
    }

}

?>

<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>アクティブ管理ページ</title>
    </head>
    <body>
        <h1>アクティブ管理ページ</h1>

        <form action="active.php" method="POST">
            <input type="submit" value="更新">
        </form>
        <hr>
        <h3>データクリア</h3>
        <form action="active.php" method="POST">
            <dt><b>確認ボタン</b></dt>
            <dd><input type="checkbox" required></dd>
            <dd><input type="checkbox" required></dd>
            <dd><input type="checkbox" required></dd>
            <input type="submit" name="delete" value="データクリア">
        </form>
        <hr>
        <h3>ランダムアクティブ</h3>
        <form action="active.php" method="POST">
            <input type="submit" name="random_active" value="選出">
        </form>
        <hr>
        <?php
        $sql = "SELECT COUNT(*) FROM t_player";
        $all = $pdo->query($sql);
        $player_cnt = $all->fetchColumn();
        echo "<b>応募者数 : $player_cnt</b><br>";

        $sql = "SELECT COUNT(*) FROM t_player WHERE active = 1";
        $all = $pdo->query($sql);
        $player_cnt = $all->fetchColumn();
        echo "<font color=\"green\">アクティブ数 : $player_cnt</font><br>";

        $sql = "SELECT COUNT(*) FROM t_player WHERE active = 0";
        $all = $pdo->query($sql);
        $player_cnt = $all->fetchColumn();
        echo "<font color=\"red\">非アクティブ数 : $player_cnt</font><br>";
        ?>

        <table border="1">
            <tr>
            <th>ID</th>
            <th>ユーザー名</th>
            <th>アクティブ状態</th>
            <th>変更</th>
            <th></th>
            <th>確認</th>
            <th>削除</th>
            <th></th>
            <th>確認</th>
            <th>勝者</th>
        </tr>
        <?php
        $sql = "SELECT * FROM t_player";
        $all = $pdo->query($sql);
    
        while ($row = $all->fetch()) 
        {
            $id= htmlspecialchars($row['id']);
            $mcid= htmlspecialchars($row['mcid']);
            $active= htmlspecialchars($row['active']);

            
            echo "<tr>";
            echo "<td>$id</td>";
            echo "<td>$mcid</td>";

            if($active == 0)
            {
                ?>

                <td><font color ="red">非アクティブ</font></td>
                <form method="POST" action="active.php">
                    <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                    <dd><input type="hidden" name="change_active" value="1"></dd>
                    <td><input type="submit" name="active_update" value="変更"></td>
                </form>

                <?php
            }
            else
            {
                ?>

                <td><font color ="green">アクティブ</font></td>
                <form method="POST" action="active.php">
                    <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                    <dd><input type="hidden" name="change_active" value="0"></dd>
                    <td><input type="submit" name="active_update" value="変更"></td>
                </form>

                <?php
            }

            ?>

            <td></td>

            <form action="active.php" method="POST">
            <td><input type="checkbox" required></td>
            <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
            <dd><input type="hidden" name="id" value="<?php echo $id ?>"></dd>
            <td><input type="submit" name="player_delete" value="削除"></td>
            </form>

            <td></td>

            <form action="active.php" method="POST">
            <td><input type="checkbox" required></td>
            <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
            <dd><input type="hidden" name="id" value="<?php echo $id ?>"></dd>
            <td><input type="submit" name="winner" value="配当"></td>
            </form>

            </tr>

            <?php
        }
        $pdo  = null;
        ?>
        </table>
        <hr>
        <h3>非アクティブ返金</h3>
        <form action="active.php" method="POST">
            <dt><b>確認ボタン</b></dt>
            <dd><input type="checkbox" required></dd>
            <input type="submit" name="cashback" value="実行">
        </form>
    </body>
</html>