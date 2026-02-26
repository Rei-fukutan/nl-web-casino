
<?php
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

    $sql = "DELETE FROM t_pay WHERE id = :id";
    $all = $pdo->query($sql);
    $all->bindValue(':id', $id);
    $all->execute();
}

if(isset($_POST['info_change'])) 
{
    $mcid= $_POST["mcid"];
    $id= $_POST["id"];
    $value= $_POST["value"];
    $division= $_POST["division"];
    $change_info= $_POST["change_info"];
    echo "ID$id : $mcid の送金受理を行いました。";

    $sql = "UPDATE t_pay SET info = :change_info WHERE id = :id";
    $all = $pdo->prepare($sql);
    $all->bindValue(':change_info', $change_info);
    $all->bindValue(':id', $id);
    $all->execute();

    $sql = "SELECT * FROM t_user WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':mcid', "$mcid");
    $all->execute(); 

    while ($row = $all->fetch()) {
        $never= htmlspecialchars($row['never']);
    }   
    //echo $never;
    echo $value;

    if($division == "入金") {
        $never = $never + $value; 

        $sql = "UPDATE t_user SET never = :never WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':never', $never);
        $all->bindValue(':mcid', $mcid);
        $all->execute();
    }
}

if(isset($_POST['payment'])) 
{
    $mcid= $_POST["mcid"];
    $id= $_POST["id"];
    $value= $_POST["value"];
    $division= $_POST["division"];
    $change_info= $_POST["change_info"];
    echo "ID$id : $mcid の貸金返済を行いました。";

    $sql = "UPDATE t_pay SET info = :change_info WHERE id = :id";
    $all = $pdo->prepare($sql);
    $all->bindValue(':change_info', $change_info);
    $all->bindValue(':id', $id);
    $all->execute();

    $sql = "SELECT * FROM t_user WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':mcid', "$mcid");
    $all->execute(); 

    while ($row = $all->fetch()) {
        $never= htmlspecialchars($row['never']);
    }   
    //echo $never;
    echo $value;
}

// if(isset($_POST['pay_accept']))
// {
//     $mcid= $_POST["mcid"];
//     $id= $_POST["id"];
//     $value= $_POST["value"];
//     $change_info= $_POST["change_info"];
//     $sql = "SELECT * FROM t_user WHERE mcid = :mcid AND password = :post_password";
//     $all = $pdo->prepare($sql);
//     $all->bindValue(':mcid', "$mcid");
//     $all->bindValue(':post_password', "$post_password");
//     $all->execute(); 
// }

?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>【管理】送金申請確認</title>
</head>
<body>

  <hr>
  <h1>送金申請確認</h1>
    <a href="pay_list.php">一覧を確認する</a>
  <form action="pay_management.php" method="POST">
      <input type="submit" value="更新">
  </form>
  <br>
  <br>
  <?php

            $sql = "SELECT * FROM t_pay WHERE info = 0";
            $all = $pdo->query($sql);
            ?>


            <table border="1">  
              <tr>
              <th>ID</th>
              <th>MCID</th>
              <th>金額</th>
              <th>入出</th>
              <th>タイムスタンプ</th>
              <th>IP</th>
              <th></th>
              <th>受理</th>
              <th>貸金</th>
              <th></th>
              <th>確認</th>
              <th>削除</th>
            </tr>

            <?php
            
            while ($row = $all->fetch()) {
                $id= htmlspecialchars($row['id']);
                $mcid= htmlspecialchars($row['mcid']);
                $value= htmlspecialchars($row['value']);
                $division= htmlspecialchars($row['division']);
                $ts= htmlspecialchars($row['ts']);
                $ip= htmlspecialchars($row['ip']);
                $info= htmlspecialchars($row['info']);
                
                ?>

              <tr>
                <td><?php echo $id; ?></td>
                <td><?php echo $mcid; ?></td>
                <td><?php echo number_format($value); ?> N</td>
                <?php
                if($division == "入金")
                {
                    ?>

                    <td><font color ="green">入金</font></td>
                
                    <?php
                }
                else if($division == "出金")
                {
                    ?>

                    <td><font color ="red">出金</font></td>
                
                    <?php
                }
                else
                {
                    ?>

                    <td><font color ="black">Error</font></td>
                
                    <?php
                }
                ?>
                <td><?php echo $ts; ?></td>
                <td><?php echo $ip; ?></td>
                <td></td>

                <form method="POST" action="pay_management.php">
                    <dd><input type="hidden" name="id" value="<?php echo $id ?>"></dd>
                    <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                    <dd><input type="hidden" name="value" value="<?php echo $value ?>"></dd>
                    <dd><input type="hidden" name="division" value="<?php echo $division ?>"></dd>
                    <dd><input type="hidden" name="change_info" value="1"></dd>
                    <td><input type="submit" name="info_change" value="受理"></td>
                </form>

                <?php
                if($division == "入金")
                {
                    ?>
                <form method="POST" action="pay_management.php">
                    <dd><input type="hidden" name="id" value="<?php echo $id ?>"></dd>
                    <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                    <dd><input type="hidden" name="value" value="<?php echo $value ?>"></dd>
                    <dd><input type="hidden" name="division" value="<?php echo $division ?>"></dd>
                    <dd><input type="hidden" name="change_info" value="3"></dd>
                    <td><input type="submit" name="info_change" value="貸金"></td>
                </form>
                <?php
                }
                elseif($division == "出金")
                {
                    ?>
                    <td>不可</td>
                    <?php
                }
                ?>


                <td></td>

                <form action="pay_management.php" method="POST">
                <td><input type="checkbox" required></td>
                <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                <dd><input type="hidden" name="id" value="<?php echo $id ?>"></dd>
                <td><input type="submit" name="delete" value="削除"></td>
                </form>

                </tr>

                <?php


                


                echo "<tr>";
            }
            ?>
            </table>
            <hr>
            <h2>貸金一覧</h2>
            <?php
            $sql = "SELECT * FROM t_pay WHERE info = 3";
            $all = $pdo->query($sql);
            ?>


            <table border="1">  
              <tr>
              <th>ID</th>
              <th>MCID</th>
              <th>金額</th>
              <th>入出</th>
              <th>タイムスタンプ</th>
              <th>IP</th>
              <th></th>
              <th>返済</th>
              <th></th>
              <th>確認</th>
              <th>削除</th>
            </tr>

            <?php
            
            while ($row = $all->fetch()) {
                $id= htmlspecialchars($row['id']);
                $mcid= htmlspecialchars($row['mcid']);
                $value= htmlspecialchars($row['value']);
                $division= htmlspecialchars($row['division']);
                $ts= htmlspecialchars($row['ts']);
                $ip= htmlspecialchars($row['ip']);
                $info= htmlspecialchars($row['info']);
                
                ?>

              <tr>
                <td><?php echo $id; ?></td>
                <td><?php echo $mcid; ?></td>
                <td><?php echo number_format($value); ?> N</td>
                <?php
                if($division == "入金")
                {
                    ?>

                    <td><font color ="green">入金</font></td>
                
                    <?php
                }
                else if($division == "出金")
                {
                    ?>

                    <td><font color ="red">出金</font></td>
                
                    <?php
                }
                else
                {
                    ?>

                    <td><font color ="black">Error</font></td>
                
                    <?php
                }
                ?>
                <td><?php echo $ts; ?></td>
                <td><?php echo $ip; ?></td>
                <td></td>

                <form method="POST" action="pay_management.php">
                    <dd><input type="hidden" name="id" value="<?php echo $id ?>"></dd>
                    <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                    <dd><input type="hidden" name="value" value="<?php echo $value ?>"></dd>
                    <dd><input type="hidden" name="division" value="<?php echo $division ?>"></dd>
                    <dd><input type="hidden" name="change_info" value="1"></dd>
                    <td><input type="submit" name="payment" value="受理"></td>
                </form>


                <td></td>

                <form action="pay_management.php" method="POST">
                <td><input type="checkbox" required></td>
                <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                <dd><input type="hidden" name="id" value="<?php echo $id ?>"></dd>
                <td><input type="submit" name="delete" value="削除"></td>
                </form>

                </tr>

                <?php


                


                echo "<tr>";
            }



// 接続を閉じる
$pdo  = null;
        ?>
</body>
</html>
