<?php

if(isset($_GET["session"]))
{
    ini_set( 'display_errors', 1 ); 

    try
    {     
        $pdo = new PDO('sqlite:user.db');
    }
    catch (PDOException $e)
    {
        die ('DB Error');
    }   
    
    $session = $_GET["session"];

    $sql = "SELECT * FROM t_pay WHERE session = :session";
    $all = $pdo->prepare($sql);
    $all->bindValue(':session', "$session");
    $all->execute(); 

    while ($row = $all->fetch()) 
    {
        $id= htmlspecialchars($row['id']);
        $mcid= htmlspecialchars($row['mcid']);
        $value= htmlspecialchars($row['value']);
        $ts= htmlspecialchars($row['ts']);
        $division= htmlspecialchars($row['division']);
    }   
    $pdo  = null;



?>
<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>送金申請 手続き完了</title>
    </head>
    <body>
        <h1>送金申請 手続き完了</h1>
        <p>送金の手続きを受け付けました。ありがとうございます。<br>
        以下手続き内容になります。</p>
        <br>
        自動で画面が切り替わります。
        <br>
        <table border="1">
            <tr>
                <th>申請ID</th>
                <th>MCID</th>
                <th>金額</th>
                <th>入出</th>
                <th>手続き時間</th>
            </tr>
            <tr>
                <td><?php echo $id; ?></td>
                <td><?php echo $mcid; ?></td>
                <td><?php echo number_format($value); ?> N</td>
                <td><?php echo $division; ?></td>
                <td><?php echo $ts; ?></td>
            </tr>
        </table>
        <meta http-equiv="refresh" content=" 5; url=mypage.php?session=<?php echo $session; ?>">
    </body>
</html>
<?php
}

else 
{
    echo "無効なセッションです。<br>自動で画面が切り替わります。";
    ?>
    <meta http-equiv="refresh" content=" 5; url=index.php">
    <?php
}

?>