
<?php
ini_set( 'display_errors', 1 );

try{     
    $pdo = new PDO('sqlite:../user.db');
}catch (PDOException $e){
    die ('DB Error');
}

?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>【管理】購入申請確認</title>
</head>
<body>

  <hr>
  <h1>購入申請確認</h1>
    <a href="buy_management.php">管理画面へ</a>
  <form action="buy_list.php" method="POST">
      <input type="submit" value="更新">
  </form>
  <br>
  <br>
  <?php

            $sql = "SELECT * FROM t_buy";
            $all = $pdo->query($sql);
            ?>


            <table border="1">  
              <tr>
              <th>ID</th>
              <th>MCID</th>
              <th>アイテム</th>
              <th>個数</th>
              <th>価格</th>
              <th>タイムスタンプ</th>
              <th>IP</th>
              <th>状態</th>
            </tr>

            <?php
            
            while ($row = $all->fetch()) {
                $id= htmlspecialchars($row['id']);
                $mcid= htmlspecialchars($row['mcid']);
                $name= htmlspecialchars($row['name']);
                $cnt= htmlspecialchars($row['cnt']);
                $value= htmlspecialchars($row['value']);
                $division= htmlspecialchars($row['division']);
                $ts= htmlspecialchars($row['ts']);
                $ip= htmlspecialchars($row['ip']);
                $info= htmlspecialchars($row['info']);
                
                ?>

              <tr>
              <td><?php echo $id; ?></td>
                <td><?php echo $mcid; ?></td>
                <td><?php echo $name; ?></td>
                <td><?php echo $cnt; ?></td>
                <td><?php echo number_format($value); echo $division; ?></td>
                <td><?php echo $ts; ?></td>
                <td><?php echo $ip; ?></td>
                <?php
                if($info == 0)
                {
                    ?>

                    <td><font color ="red">未完了</font></td>
                
                    <?php
                }
                else if($info == 1)
                {
                    ?>

                    <td><font color ="green">完了済み</font></td>
                
                    <?php
                }
                else if($info == 2)
                {
                    ?>

                    <td><font color ="blue">キャンセル</font></td>
                
                    <?php
                }
                else
                {
                    ?>

                    <td><font color ="black">Error</font></td>
                
                    <?php
                }
                ?>

                <?php


                


                echo "<tr>";
            }


            //総レコード数を取得
            echo "<br>総申請件数：";
            $sql = "SELECT COUNT(*) FROM t_buy";
            $all = $pdo->query($sql);
            echo $all->fetchColumn();





// 接続を閉じる
$pdo  = null;
        ?>
</body>
</html>
