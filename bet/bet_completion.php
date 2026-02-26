<!DOCTYPE html>
<html lang="jp">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BET確認画面</title>
    </head>
    <body>
    <h1>BET完了</h1>
        <p>BETの手続きを受け付けました。ありがとうございます。<br>
        以下BET内容になります。</p><br>
        <br>
<?php

$session=$_GET["session"];
        $pdo = new PDO('sqlite:../user.db');


        $sql = 'SELECT count(*) FROM t_bet WHERE session="'.$session.'"';
        $stmt = $pdo->query($sql);
        $uid=$stmt->fetchColumn();

        $sql = 'SELECT * FROM t_bet WHERE session="'.$session.'"';
        foreach ($pdo->query($sql) as $row) {

            ?>
            <table border="1">
            <tr>
            <th>受付ID</th>
            <th>MCID</th>
            <th>BET金額</th>
            <th>BETユーザー</th>
            <th>BET時間</th>
            </tr>
            <tr>
            <td><?php echo ($row['id']); ?></td>
            <td><?php echo ($row['mcid']); ?></td>
            <td><?php echo number_format($row['bet_value']); ?></td>
            <td><?php echo ($row['bet_player']); ?></td>
            <td><?php echo ($row['ts']); ?></td>
            </tr>
            </table>
            <?php
  }

$sql = 'SELECT count(*) FROM t_bet';
$stmt = $pdo->query($sql);
echo "<hr>"; 

if($uid==0){
  echo "システムエラー：エラーコード001(データベース登録のないUIDです)"; 
}


    ?>
    <br>
    <a href="bet_top.php?session=<?php echo $session; ?>">
            トップページへ戻る    
        </a>

</div>
</body>
</html>