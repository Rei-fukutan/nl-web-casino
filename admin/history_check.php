<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <title>収支確認ページ</title>
    </head>
    <body>
        <h1>収支確認ページ</h1>
        <p>MCIDを入力することで、そのプレイヤーの収支を表示致します。</p><br>
        <br>
    
        <?php
        $sum = 0;
        $sum_all = 0;
        $sum_lottery = 0;
        $sum_slot = 0;
        $sum_curse = 0;
        $sum_roar = 0;
        $sum_jpgt = 0;
        $sum_bet = 0;
        $sum_fpt = 0;
        $sum_nevergt = 0;
        $sum_jewelygt = 0;
        $sum_manasuppliergt = 0;
        $sum_weapongt = 0;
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
            $sql = "SELECT * FROM t_history";//DBを操作するSQL文　テーブルt_g001を指定
            $all = $pdo->query($sql);

            //特定のデータを取得する方法    
            //sendに何か入力されていたら
            if (!empty($_GET['send'])) {
                $get_name= $_GET["name"]; //idを受け取り
                echo '<hr>サーチMCID：';
                echo $get_name; // 入力したIDが表示される
                echo "<br><br>";
        

            //条件指定検索＋SQLインジェクション対策
            if($get_name == "*"){
                $sql = "SELECT * FROM t_history";
                $all = $pdo->query($sql);
                $all->execute();
            }
            else{
                $sql = "SELECT * FROM t_history WHERE mcid = :name";
                $all = $pdo->query($sql);
                $all->bindValue(':name', $get_name);
                $all->execute();
            }
            while ($row = $all->fetch()) {
                $value= htmlspecialchars($row['value']);
                $division= htmlspecialchars($row['division']);


                if($division == "宝くじ"){
                    $sum_lottery += $value;
                }
                else if($division == "SLOT"){
                    $sum_slot += $value;
                }
                else if($division == "SLOT[Curse]"){
                    $sum_curse += $value;
                }
                else if($division == "ROAR"){
                    $sum_roar += $value;
                }
                else if($division == "JPGT"){
                    $sum_jpgt += $value;
                }
                else if($division == "BET"){
                    $sum_bet += $value;
                }
                else if($division == "fpt"){
                    $value = $value*100000;
                    $sum_fpt += $value;
                }
                else if($division == "ネバーガチャ"){
                    $sum_nevergt += $value;
                }
                else if($division == "ジュエリーガチャ"){
                    $sum_jewelygt += $value;
                }
                else if($division == "マナサプライヤーガチャ"){
                    $sum_manasuppliergt += $value;
                }
                else if($division == "170武器ガチャ"){
                    $sum_weapongt += $value;
                }

                $sum += $value;
                
                if($value < 0){
                    $sum_all += $value*-1;
                }
                else{
                    $sum_all += $value;
                }

                }

                if($get_name == "*"){
                    $gt_sql = "SELECT * FROM t_gatya_reward";
                    $gt_all = $pdo->query($gt_sql);
                    $gt_all->execute();
                }
                else{
                    $gt_sql = "SELECT * FROM t_gatya_reward WHERE mcid = :name";
                    $gt_all = $pdo->query($gt_sql);
                    $gt_all->bindValue(':name', $get_name);
                    $gt_all->execute();
                }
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
                    <th>状態</th>
                </tr>

                <?php
                
                while ($gt_row = $gt_all->fetch()) {
                    $gt_id= htmlspecialchars($gt_row['id']);
                    $gt_mcid= htmlspecialchars($gt_row['mcid']);
                    $gt_name= htmlspecialchars($gt_row['name']);
                    $gt_cnt= htmlspecialchars($gt_row['cnt']);
                    $gt_division= htmlspecialchars($gt_row['division']);
                    $gt_ts= htmlspecialchars($gt_row['ts']);
                    $gt_ip= htmlspecialchars($gt_row['ip']);
                    $gt_info= htmlspecialchars($gt_row['info']);
                    
                    ?>

                    <tr>
                    <td><?php echo $gt_id; ?></td>
                    <td><?php echo $gt_mcid; ?></td>
                    <td><?php echo $gt_name; ?></td>
                    <td><?php echo $gt_cnt; ?></td>
                    <td><?php echo $gt_division; ?></td>
                    <td><?php echo $gt_ts; ?></td>
                    <td><?php echo $gt_ip; ?></td>
                    <?php
                    if($gt_info == 0)
                    {
                        ?>

                        <td><font color ="red">未完了</font></td>
                    
                        <?php
                    }
                    else if($gt_info == 1)
                    {
                        ?>

                        <td><font color ="green">完了済み</font></td>
                    
                        <?php
                    }
                    else if($gt_info == 2)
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
            }

            echo "全体稼働額 : ".number_format($sum_all)."N<br>";
            echo "全体収支 : ".number_format($sum)."N<br>";
            echo "宝くじ収支 : ".number_format($sum_lottery)."N<br>";
            echo "スロット[Re]収支 : ".number_format($sum_slot)."N<br>";
            echo "スロット[Curse]収支 : ".number_format($sum_curse)."N<br>";
            echo "ロアー収支 : ".number_format($sum_roar)."N<br>";
            echo "JPGT収支 : ".number_format($sum_jpgt)."N<br>";
            echo "BET収支 : ".number_format($sum_bet)."N<br>";
            echo "FPT収支 : ".number_format($sum_fpt)."N<br>";
            echo "<hr><br>";
            echo "ネバーガチャ収支 : ".number_format($sum_nevergt)."N<br>";
            echo "ジュエリーガチャ収支 : ".number_format($sum_jewelygt)."N<br>";
            echo "マナサプライヤーガチャ収支 : ".number_format($sum_manasuppliergt)."N<br>";
            echo "170武器ガチャ収支 : ".number_format($sum_weapongt)."N<br>";



// 接続を閉じる
$pdo  = null;
        ?>

        <form action="#" method="get">
            <input type="text" name="name">
            <input type="submit" name="send" value="検索">
        </form>
    </body>
</html>
