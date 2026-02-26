
<?php
ini_set( 'display_errors', 1 );

try{     
    $pdo = new PDO('sqlite:../user.db');
}catch (PDOException $e){
    die ('DB Error');
}

if(isset($_POST['setting_change'])) 
{
    $change_name= $_POST["change_name"];
    $change_setting= $_POST["change_setting"];

    $change_setting += 1;
    if($change_setting == 8) {
        $change_setting = 1;
    }

    $sql = "UPDATE t_setting SET setting = :change_setting WHERE name = :change_name";
    $all = $pdo->prepare($sql);
    $all->bindValue(':change_setting', $change_setting);
    $all->bindValue(':change_name', $change_name);
    $all->execute();

    echo "$change_name の設定を変更しました。";
}

?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>設定変更</title>
</head>
<body>

  <hr>
  <h1>設定変更</h1>

  <form action="setting.php" method="POST">
      <input type="submit" value="更新">
  </form>
  <br>
  <br>
  <?php

            $sql = "SELECT * FROM t_setting";
            $all = $pdo->query($sql);
            ?>


            <table border="1">  
              <tr>
              <th>名前</th>
              <th>設定</th>
              <th>変更</th>
            </tr>

            <?php
            
            while ($row = $all->fetch()) {
                $name= htmlspecialchars($row['name']);
                $setting= htmlspecialchars($row['setting']);
                
                echo "<tr>";
                echo "<td>$name</td>";
                echo "<td>$setting</td>";
                ?>
                <form method="POST" action="setting.php">
                    <dd><input type="hidden" name="change_name" value="<?php echo $name; ?>"></dd>
                    <dd><input type="hidden" name="change_setting" value="<?php echo $setting; ?>"></dd>
                    <td><input type="submit" name="setting_change" value="変更"></td>
                </form>

                <?php

                echo "<tr>";
            }



// 接続を閉じる
$pdo  = null;
        ?>

</body>
</html>
