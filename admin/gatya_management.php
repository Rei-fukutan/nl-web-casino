
<?php
include '../function/function.php';

ini_set( 'display_errors', 1 );

try{     
    $pdo = new PDO('sqlite:../user.db');
}catch (PDOException $e){
    die ('DB Error');
}

if(isset($_POST['delete'])) 
{
    $mcid= $_POST["mcid"];
    $id= $_POST["id"];
    echo "ID$id : $mcid の削除を行いました。";

    $sql = "DELETE FROM t_gatya_reward WHERE id = :id";
    $all = $pdo->query($sql);
    $all->bindValue(':id', $id);
    $all->execute();
}

if(isset($_POST['info_change'])) 
{
    $mcid= $_POST["mcid"];
    $id= $_POST["id"];
    $name= $_POST["name"];
    $cnt= $_POST["cnt"];
    echo "ID$id : $mcid / $name × $cnt を受渡済にしました。";

    $sql = "UPDATE t_gatya_reward SET info = 1 WHERE id = :id";
    $all = $pdo->prepare($sql);
    $all->bindValue(':id', $id);
    $all->execute();
}

?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>【管理】当選アイテム確認</title>
</head>
<body>

  <hr>
  <h1>当選アイテム確認</h1>
    <a href="gatya_list.php">一覧を確認する</a>
  <form action="gatya_management.php" method="POST">
      <input type="submit" value="更新">
  </form>
  <br>
  <br>
  <?php
    $sql = "SELECT * FROM t_gatya_reward WHERE info = 0";
    $all = $pdo->query($sql);
    ?>


    <table border="1">  
      <tr>
      <th>ID</th>
      <th>MCID</th>
      <th>アイテム</th>
      <th>個数</th>
      <th>ガチャ</th>
      <th>タイムスタンプ</th>
      <th>IP</th>
      <th></th>
      <th>受理</th>
      <th></th>
      <th>確認</th>
      <th>削除</th>
    </tr>

    <?php
    
    while ($row = $all->fetch()) {
        $id= htmlspecialchars($row['id']);
        $mcid= htmlspecialchars($row['mcid']);
        $name= htmlspecialchars($row['name']);
        $cnt= htmlspecialchars($row['cnt']);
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
        <td><?php echo $division; ?></td>
        <td><?php echo $ts; ?></td>
        <td><?php echo $ip; ?></td>
        <td></td>

        <form method="POST" action="gatya_management.php">
            <dd><input type="hidden" name="id" value="<?php echo $id ?>"></dd>
            <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
            <dd><input type="hidden" name="name" value="<?php echo $name ?>"></dd>
            <dd><input type="hidden" name="cnt" value="<?php echo $cnt ?>"></dd>
            <td><input type="submit" name="info_change" value="受理"></td>
        </form>

        <td></td>

        <form action="gatya_management.php" method="POST">
        <td><input type="checkbox" required></td>
        <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
        <dd><input type="hidden" name="id" value="<?php echo $id ?>"></dd>
        <td><input type="submit" name="delete" value="削除"></td>
        </form>

        </tr>

        <?php


        


        echo "<tr>";
    }


    //総レコード数を取得
    echo "<br>総申請件数：";
    $sql = "SELECT COUNT(*) FROM t_gatya_reward";
    $all = $pdo->query($sql);
    echo $all->fetchColumn();





// 接続を閉じる
$pdo  = null;
        ?>
</body>
</html>
