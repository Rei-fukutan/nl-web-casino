
<?php
ini_set( 'display_errors', 1 );

try{     
    $pdo = new PDO('sqlite:../user.db');
}catch (PDOException $e){
    die ('DB Error');
}

if(isset($_POST['reception_update'])) 
{
    $change_reception= $_POST["change_reception"];

    $sql = "UPDATE t_bet_config SET reception = :change_reception";
    $all = $pdo->prepare($sql);
    $all->bindValue(':change_reception', $change_reception);
    $all->execute();

    echo "開催状況を更新しました。";
}

if(isset($_POST['application_time_update'])) 
{
    $change_application_time= $_POST["change_application_time"];

    $sql = "UPDATE t_bet_config SET application_time = :change_application_time";
    $all = $pdo->prepare($sql);
    $all->bindValue(':change_application_time', $change_application_time);
    $all->execute();

    echo "プレイヤー受付状況を更新しました。";
}

if(isset($_POST['bet_time_update'])) 
{
    $change_bet_time= $_POST["change_bet_time"];

    $sql = "UPDATE t_bet_config SET bet_time = :change_bet_time";
    $all = $pdo->prepare($sql);
    $all->bindValue(':change_bet_time', $change_bet_time);
    $all->execute();

    echo "BET受付状況を更新しました。";
}

if(isset($_POST['game_master_update'])) 
{
    $change_game_master= $_POST["change_game_master"];

    $sql = "UPDATE t_bet_config SET game_master = :change_game_master";
    $all = $pdo->prepare($sql);
    $all->bindValue(':change_game_master', $change_game_master);
    $all->execute();

    echo "ゲームマスターを更新しました。";
}

?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>コンフィグ編集</title>
</head>
<body>

  <hr>
  <h1>コンフィグ編集</h1>

  <form action="config.php" method="POST">
      <input type="submit" value="更新">
  </form>
  <br>
  <br>
  <?php

            $sql = "SELECT * FROM t_bet_config";
            $all = $pdo->query($sql);
            ?>


            <table border="1">  
              <tr>
              <th>開催</th>
              <th>変更</th>
              <th></th>
              <th>受付</th>
              <th>変更</th>
              <th></th>
              <th>BET</th>
              <th>変更</th>
              <th></th>
              <th>ゲームマスター</th>
              <th>変更</th>
            </tr>

            <?php
            
            while ($row = $all->fetch()) {
                $reception= htmlspecialchars($row['reception']); //XSS攻撃に対応するためhtmlspecialchars関数を利用してサニタイジング処理をする
                $bet_time= htmlspecialchars($row['bet_time']);
                $application_time= htmlspecialchars($row['application_time']);
                $game_master= htmlspecialchars($row['game_master']);
                
                ?>

            

              <tr>

                <?php

                if($reception == 0)
                {
                    ?>

                    <td><font color ="red">FALSE</font></td>
                    <form method="POST" action="config.php">
                        <dd><input type="hidden" name="change_reception" value="1"></dd>
                        <td><input type="submit" name="reception_update" value="変更"></td>
                    </form>

                    <?php
                }
                else if($reception == 1)
                {
                    ?>

                    <td><font color ="green">TRUE</font></td>
                    <form method="POST" action="config.php">
                        <dd><input type="hidden" name="change_reception" value="0"></dd>
                        <td><input type="submit" name="reception_update" value="変更"></td>
                    </form>

                    <?php
                }
                else
                {
                    ?>

                    <td><font color ="black">Error</font></td>
                    <form method="POST" action="config.php">
                        <dd><input type="hidden" name="change_reception" value="0"></dd>
                        <td><input type="submit" name="reception_update" value="変更"></td>
                    </form>

                    <?php
                }

                echo "<td></td>";

                if($application_time == 0)
                {
                    ?>

                    <td><font color ="red">FALSE</font></td>
                    <form method="POST" action="config.php">
                        <dd><input type="hidden" name="change_application_time" value="1"></dd>
                        <td><input type="submit" name="application_time_update" value="変更"></td>
                    </form>

                    <?php
                }
                else if($application_time == 1)
                {
                    ?>

                    <td><font color ="green">TRUE</font></td>
                    <form method="POST" action="config.php">
                        <dd><input type="hidden" name="change_application_time" value="0"></dd>
                        <td><input type="submit" name="application_time_update" value="変更"></td>
                    </form>

                    <?php
                }
                else
                {
                    ?>

                    <td><font color ="black">Error</font></td>
                    <form method="POST" action="config.php">
                        <dd><input type="hidden" name="change_application_time" value="0"></dd>
                        <td><input type="submit" name="application_time_update" value="変更"></td>
                    </form>

                    <?php
                }

                echo "<td></td>";

                if($bet_time == 0)
                {
                    ?>

                    <td><font color ="red">FALSE</font></td>
                    <form method="POST" action="config.php">
                        <dd><input type="hidden" name="change_bet_time" value="1"></dd>
                        <td><input type="submit" name="bet_time_update" value="変更"></td>
                    </form>

                    <?php
                }
                else if($bet_time == 1)
                {
                    ?>

                    <td><font color ="green">TRUE</font></td>
                    <form method="POST" action="config.php">
                        <dd><input type="hidden" name="change_bet_time" value="0"></dd>
                        <td><input type="submit" name="bet_time_update" value="変更"></td>
                    </form>

                    <?php
                }
                else
                {
                    ?>

                    <td><font color ="black">Error</font></td>
                    <form method="POST" action="config.php">
                        <dd><input type="hidden" name="change_bet_time" value="0"></dd>
                        <td><input type="submit" name="bet_time_update" value="変更"></td>
                    </form>

                    <?php
                }

                ?>

                <td></td>

                <form action="config.php" method="POST">
                <td><input type="text" name="change_game_master" value="<?php echo $game_master ?>"></td>
                <td><input type="submit" name="game_master_update" value="変更"></td>
                </form>



                <?php

                echo "<tr>";
            }



// 接続を閉じる
$pdo  = null;
        ?>

</body>
</html>
