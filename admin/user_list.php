<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../css/style.css">
        <title>【管理】ユーザーリスト</title>
    </head>
    <body>
        <h1>ユーザーリスト</h1>

        <hr>

        <table border="1">
                    <tr>
                        <th>ID</th>
                        <th>MCID</th>
                        <th>称号</th>
                        <th>所持金</th>
                        <th>所持fpt</th>
                        <th>所持VIPpt</th>
                        <th>確認</th>
                    </tr>

        <?php
        // ini_set関数：エラーをブラウザに出力する場合
        ini_set( 'display_errors', 1 );

        //try-catch文の役割は、ロジック中で生まれた例外検知
        try{     
        //pdoでデータ作成 SQLiteでは指定したファイルが存在しない場合は自動的にDBファイルが作成されます。
            $pdo = new PDO('sqlite:../user.db');
        }catch (PDOException $e){
            die ('DB Error');
        }

        //テーブルの中身を全て表示　
        $sql = "SELECT * FROM t_user";
        $all = $pdo->query($sql);
        
        while ($row = $all->fetch()) {
            $id= htmlspecialchars($row['id']); //XSS攻撃に対応するためhtmlspecialchars関数を利用してサニタイジング処理をする
            $mcid= htmlspecialchars($row['mcid']);
            $never= htmlspecialchars($row['never']);
            $fpt= htmlspecialchars($row['fpt']);
            $set_trophy= $row['set_trophy'];
            $name_span= htmlspecialchars($row['name_span']); 
            $vippt= htmlspecialchars($row['vippt']); 
                ?>
                    <tr>
                        <td><?php echo $id; ?></td>
                        <td><span class="<?php echo $name_span; ?>"><?php echo $mcid; ?></span></td>
                        <td><?php echo $set_trophy; ?></td>
                        <td><?php echo number_format($never); ?> N</td>
                        <td><?php echo number_format($fpt); ?> fpt</td>
                        <td><?php echo number_format($vippt); ?> VIPpt</td>

                <form method="POST" action="user_check.php">
                <input type="hidden" name="mcid" value="<?php echo $mcid; ?>">
                <td><input type="submit" value="確認"></td>
                </form>
                </tr>
                <?php
        }

    // 接続を閉じる
    $pdo  = null;
    ?>
    </table>
</body>
</html>