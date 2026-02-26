<!DOCTYPE html>
<html lang="jp">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>プレイヤー受付確認画面</title>
    </head>
    <body>
    <h1>プレイヤー受付完了</h1>
        <p>プレイヤー受付の手続きを受け付けました。ありがとうございます。<br>
        以下登録内容になります。</p><br>
        <br>
<?php
  $session=$_GET["session"];
  $pdo = new PDO('sqlite:../user.db');


  $sql = 'SELECT count(*) FROM t_player WHERE session="'.$session.'"';
  $stmt = $pdo->query($sql);
  $uid=$stmt->fetchColumn();

  $sql = 'SELECT * FROM t_player WHERE session="'.$session.'"';
  foreach ($pdo->query($sql) as $row) {

      ?>
      <table border="1">
      <tr>
      <th>受付ID</th>
      <th>MCID</th>
      <th>応募時間</th>
      </tr>
      <tr>
      <td><?php echo ($row['id']); ?></td>
      <td><?php echo ($row['mcid']); ?></td>
      <td><?php echo ($row['ts']); ?></td>
      </tr>
      </table>

      <?php
  }

$sql = 'SELECT count(*) FROM t_player';
$stmt = $pdo->query($sql);
echo "<hr>"; 

if($uid==0){
  echo "システムエラー：エラーコード001(データベース登録のないUIDです)"; 
}


    ?>
    <br>
    <a href="bet_top.php?session=<?php echo $session; ?>">
            戻る
            </a>

</div>
</body>
</html>