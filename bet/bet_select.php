<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <title>BET確認ページ</title>
    </head>
    <body>
        <h1>BET確認ページ</h1>
        <a href="index.php">
            トップページへ戻る    
        </a><br>
        <p>ご自身のMCIDを入力すると、手続き済みのBETが表示されます。<br>
        大文字、小文字、空白も区別されるのでご注意ください。<br>
        BET状況が未払いになっている場合は、<br>
        BET金額の送金が確認されておらず無効となります。<br>
        お早めに送金していただく様にお願いいたします。</p><br>
        <br>
        
    <table border="1">  
              <tr>
              <th>ID</th>
              <th>MCID</th>
              <th>BET金額</th>
              <th>BETユーザー</th>
              <th>BET時刻</th>
              <th>BET状況</th>
            </tr>
        <?php
            // ini_set関数：エラーをブラウザに出力する場合
            ini_set( 'display_errors', 1 );

            //try-catch文の役割は、ロジック中で生まれた例外検知
            try{     
            //pdoでデータ作成 SQLiteでは指定したファイルが存在しない場合は自動的にDBファイルが作成されます。
                $pdo = new PDO('sqlite:bet.db');
            }catch (PDOException $e){
                die ('DB Error');
            }

            //テーブルの中身を全て表示　
            $sql = "SELECT * FROM t_bet";//DBを操作するSQL文　テーブルt_g001を指定
            $all = $pdo->query($sql);

            //特定のデータを取得する方法    
            //sendに何か入力されていたら
            if (!empty($_GET['send'])) {
                $get_name= $_GET["name"]; //idを受け取り
                echo '<hr><br>検索完了<br><br>サーチMCID：';
                echo $get_name; // 入力したIDが表示される
                echo "<br>";
        

            //条件指定検索＋SQLインジェクション対策
            $sql = "SELECT * FROM t_bet WHERE name = :name";//DBを操作するSQL文　テーブルt_g001を指定
            $all = $pdo->query($sql);
            $all->bindValue(':name', $get_name);
            $all->execute(); //execute関数 プリペアドステートメントを実行する際に使われる関数
            while ($row = $all->fetch()) {
                $id= htmlspecialchars($row['id']);
                $name= htmlspecialchars($row['name']);
                $bet= htmlspecialchars($row['bet']);
                $bet_player= htmlspecialchars($row['bet_player']);
                $ts= htmlspecialchars($row['ts']);
                $accept= htmlspecialchars($row['accept']);
                    ?>

                    <tr>
                    <td><?php echo $id; ?></td>
                    <td><?php echo $name; ?></td>
                    <td><?php echo $bet; ?></td>
                    <td><?php echo $bet_player; ?></td>
                    <td><?php echo $ts; ?></td>

                    <?php
                        if($accept == 0)
                        {
                            ?>
        
                            <td><font color ="red">末払い</font></td>
                            <p><font color ="red">末払いのBETが存在します。<br>
                            至急ゲームマスターにお支払いください。</font></p>
        
                            <?php
                        }
                        else if($accept == 1)
                        {
                            ?>
        
                            <td><font color ="green">支払済み</font></td>
                            <p><font color ="green">既にBET金額はお支払い済みです。<br>
                            ご参加ありがとうございます。<br>
                            ゲームの開始をお待ちください。</font></p>
        
                            <?php
                        }
                        else
                        {
                            ?>
        
                            <td><font color ="black">Error</font></td>
        
                            <?php
                        }
                    ?>
                    <tr>

                    <?php

                }
            }





// 接続を閉じる
$pdo  = null;
        ?>

        <form action="#" method="get">
            <input type="text" name="name">
            <input type="submit" name="send" value="検索">
        </form>
    </body>
</html>
