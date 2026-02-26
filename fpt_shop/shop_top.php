<?php

ini_set( 'display_errors', 1 ); 

    try
    {     
        $pdo = new PDO('sqlite:../user.db');
    }
    catch (PDOException $e)
    {
        die ('DB Error');
    }   

if (isset($_GET["session"]))
    {
        $session = $_GET["session"]; 

        $sql = "SELECT COUNT(session = '$session' OR NULL) FROM t_user";
        $all = $pdo->query($sql);
        $count = $all->fetchColumn();

        $sql = "SELECT * FROM t_user WHERE session = :session";
        $all = $pdo->prepare($sql);
        $all->bindValue(':session', "$session");
        $all->execute(); 

        while ($row = $all->fetch()) {
            $mcid= htmlspecialchars($row['mcid']);  
            $password= htmlspecialchars($row['password']);  
            $never= htmlspecialchars($row['never']); 
            $fpt= htmlspecialchars($row['fpt']); 
            $set_trophy= $row['set_trophy'];   
            $vippt= htmlspecialchars($row['vippt']); 
            $name_span= htmlspecialchars($row['name_span']); 
        }   
    }

    if($count == 1)
    {
        ?>

        <!DOCTYPE html>
        <html lang="ja">
            <head>
                <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
                <meta http-equiv="X-UA-Compatible" content="IE=edge">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <link rel="stylesheet" href="../css/style.css">
                <title>fpt SHOP</title>
                <style>
body {
  font-family: Arial, sans-serif;
  background-color: #F0F0F0;
  margin: 0;
  padding: 20px;
}

h3 {
  margin-bottom: 10px;
}

a {
  text-decoration: none;
}

table {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 20px;
}

th, td {
  padding: 10px;
  text-align: left;
}

th {
  background-color: #FF8C00;
}

td {
  background-color: #FFFFFF;
}

input[type="number"] {
  width: 50px;
}

input[type="submit"] {
  background-color: #BE3232;
  color: #FFFFFF;
  padding: 5px 10px;
  border: none;
  cursor: pointer;
}
                </style>
            </head>
            <body>
                <h1><font color="#BE3232">fpt SHOP</font></h1>
                <td><a href="../mypage.php?session=<?php echo $session; ?>">マイページ</a></td>
                <hr>
                <h3>《<?php echo $set_trophy; ?>》<span class="<?php echo $name_span; ?>"><?php echo $mcid; ?></span></h3>
                <br><font color="#E6DC00"><b>所持ネバー : <?php echo number_format($never); ?> N</b></font>
                <br><font color="#BE3232"><b>所持fpt : <?php echo number_format($fpt); ?> pt </b></font>
                <br><font color="#5555BE"><b>所持VIPpt : <?php echo number_format($vippt); ?> pt </b></font>
                <br>
                <br>
                <hr>
                <h3>fpt換金</h3>
                <p>アイテムが不要な場合は1fptを100,000Nに換金できます。<br>
                換金後の返却は受け付けておりませんのでご注意ください。</p>

                <form action="fpt_exchange.php" method="POST">
                    <input type="number" name="cnt" required min=1 max=<?php echo $fpt ?>>
                    <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                    <td><input type="submit" name="buy" value="換金"></td>
                </form>

                <hr>
                <p><font color=#ff1111>※数に限りがある為、一部アイテムには個数制限があります。<br>
                制限を超えて申請された場合は受理されない場合がございますのでご注意ください。<br>
                もし制限以上の申請を行いたい場合はご相談ください。<br>
                相場や在庫の変動により価格が変わる場合がございます。</font></p>
                <h3>購入可能アイテム</h3>
                <table border="1">  
                    <tr>
                        <th>カテゴリー</th>
                        <th>アイテム名</th>
                        <th>個数制限</th>
                        <th>値段</th>
                        <th>個数指定</th>
                        <th>購入申請</th>
                    </tr>
                
                <?php
                    $sql = "SELECT * FROM t_trophy WHERE mcid = :mcid";
                    $all = $pdo->query($sql);
                    $all->bindValue(':mcid', $mcid);
                    $all->execute();


                    while ($row = $all->fetch()) 
                    {
                        $trophy_100000= htmlspecialchars($row['trophy_100000']);
                        $trophy_100001= htmlspecialchars($row['trophy_100001']);
                        $trophy_100002= htmlspecialchars($row['trophy_100002']);
                        $trophy_100003= htmlspecialchars($row['trophy_100003']);
                        $trophy_200000= htmlspecialchars($row['trophy_200000']);
                        $trophy_200001= htmlspecialchars($row['trophy_200001']);
                        $trophy_200002= htmlspecialchars($row['trophy_200002']);
                        $trophy_200003= htmlspecialchars($row['trophy_200003']);
                        $trophy_300000= htmlspecialchars($row['trophy_300000']);
                        $trophy_300001= htmlspecialchars($row['trophy_300001']);
                        $trophy_300002= htmlspecialchars($row['trophy_300002']);
                        $trophy_300003= htmlspecialchars($row['trophy_300003']);
                        $trophy_400000= htmlspecialchars($row['trophy_400000']);
                        $trophy_400001= htmlspecialchars($row['trophy_400001']);
                        $trophy_400002= htmlspecialchars($row['trophy_400002']);
                        $trophy_400003= htmlspecialchars($row['trophy_400003']);
                        $trophy_500000= htmlspecialchars($row['trophy_500000']);
                        $trophy_500001= htmlspecialchars($row['trophy_500001']);
                        $trophy_500002= htmlspecialchars($row['trophy_500002']);
                        $trophy_500003= htmlspecialchars($row['trophy_500003']);
                        $trophy_600000= htmlspecialchars($row['trophy_600000']);
                        $trophy_600001= htmlspecialchars($row['trophy_600001']);
                        $trophy_600002= htmlspecialchars($row['trophy_600002']);
                        $trophy_600003= htmlspecialchars($row['trophy_600003']);
                        $trophy_700000= htmlspecialchars($row['trophy_700000']);
                        $trophy_700001= htmlspecialchars($row['trophy_700001']);
                        $trophy_700002= htmlspecialchars($row['trophy_700002']);
                        $trophy_700003= htmlspecialchars($row['trophy_700003']);
                        $trophy_800000= htmlspecialchars($row['trophy_800000']);
                        $trophy_800001= htmlspecialchars($row['trophy_800001']);
                        $trophy_800002= htmlspecialchars($row['trophy_800002']);
                        $trophy_800003= htmlspecialchars($row['trophy_800003']);
                        $trophy_900000= htmlspecialchars($row['trophy_900000']);
                        $trophy_900001= htmlspecialchars($row['trophy_900001']);
                        $trophy_900002= htmlspecialchars($row['trophy_900002']);
                        $trophy_900003= htmlspecialchars($row['trophy_900003']);
                    }

                    
                    ?>

                    <tr>
                        <form action="shop_buy.php" method="POST">
                            <td><font color="#FF8C00">素材</font></td>
                            <td>ファリーソウル</td>
                            <td>64個</td>
                            <td><font color="#BE3232">15 fpt</font></td>
                            <td><input type="number" name="cnt" required min=1 max=64></td>
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="-15">
                            <input type="hidden" name="name" value="ファリーソウル">
                            <td><input type="submit" name="buy" value="購入"></td>
                        </form>
                    </tr>
                    <tr>
                        <form action="shop_buy.php" method="POST">
                            <td><font color="#FF8C00">素材</font></td>
                            <td>ガーディアンの目玉</td>
                            <td>20個</td>
                            <td><font color="#BE3232">20 fpt</font></td>
                            <td><input type="number" name="cnt" required min=1 max=20></td>
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="-20">
                            <input type="hidden" name="name" value="ガーディアンの目玉">
                            <td><input type="submit" name="buy" value="購入"></td>
                        </form>
                    </tr>
                    <tr>
                        <form action="shop_buy.php" method="POST">
                            <td><font color="#FF8C00">素材</font></td>
                            <td>白き鱗</td>
                            <td>20個</td>
                            <td><font color="#BE3232">200 fpt</font></td>
                            <td><input type="number" name="cnt" required min=1 max=20></td>
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="-200">
                            <input type="hidden" name="name" value="白き鱗">
                            <td><input type="submit" name="buy" value="購入"></td>
                        </form>
                    </tr>
                    <tr>
                        <form action="shop_buy.php" method="POST">
                            <td><font color="#FF8C00">素材</font></td>
                            <td>デコッテ</td>
                            <td>20個</td>
                            <td><font color="#BE3232">150 fpt</font></td>
                            <td><input type="number" name="cnt" required min=1 max=20></td>
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="-150">
                            <input type="hidden" name="name" value="デコッテ">
                            <td><input type="submit" name="buy" value="購入"></td>
                        </form>
                    </tr>
                    <tr>
                        <form action="shop_buy.php" method="POST">
                            <td><font color="#FF8C00">素材</font></td>
                            <td>エノキコックス</td>
                            <td>64個</td>
                            <td><font color="#BE3232">20 fpt</font></td>
                            <td><input type="number" name="cnt" required min=1 max=64></td>
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="-20">
                            <input type="hidden" name="name" value="エノキコックス">
                            <td><input type="submit" name="buy" value="購入"></td>
                        </form>
                    </tr>
                    <tr>
                        <form action="shop_buy.php" method="POST">
                            <td><font color="#FF8C00">素材</font></td>
                            <td>氷雷水晶</td>
                            <td>15個</td>
                            <td><font color="#BE3232">75 fpt</font></td>
                            <td><input type="number" name="cnt" required min=1 max=15></td>
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="-75">
                            <input type="hidden" name="name" value="氷雷水晶">
                            <td><input type="submit" name="buy" value="購入"></td>
                        </form>
                    </tr>
                    <tr>
                        <form action="shop_buy.php" method="POST">
                            <td><font color="#FF8C00">素材</font></td>
                            <td>邪悪な金属</td>
                            <td>5個</td>
                            <td><font color="#BE3232">400 fpt</font></td>
                            <td><input type="number" name="cnt" required min=1 max=5></td>
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="-400">
                            <input type="hidden" name="name" value="邪悪な金属">
                            <td><input type="submit" name="buy" value="購入"></td>
                        </form>
                    </tr>
                    <tr>
                        <form action="shop_buy.php" method="POST">
                            <td><font color="#FF8C00">素材</font></td>
                            <td>カオススパイン</td>
                            <td>20個</td>
                            <td><font color="#BE3232">10 fpt</font></td>
                            <td><input type="number" name="cnt" required min=1 max=20></td>
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="-10">
                            <input type="hidden" name="name" value="カオススパイン">
                            <td><input type="submit" name="buy" value="購入"></td>
                        </form>
                    </tr>
                    <tr>
                        <form action="shop_buy.php" method="POST">
                            <td><font color="#FF00FF">強化結晶</font></td>
                            <td>オフェンシブジュエリー</td>
                            <td>2個</td>
                            <td><font color="#BE3232">1,500 fpt</font></td>
                            <td><input type="number" name="cnt" required min=1 max=2></td>
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="-1500">
                            <input type="hidden" name="name" value="オフェンシブジュエリー">
                            <td><input type="submit" name="buy" value="購入"></td>
                        </form>
                    </tr>
                    <tr>
                        <form action="shop_buy.php" method="POST">
                            <td><font color="#FF00FF">強化結晶</font></td>
                            <td>フェニックスオパール</td>
                            <td>3個</td>
                            <td><font color="#BE3232">300 fpt</font></td>
                            <td><input type="number" name="cnt" required min=1 max=3></td>
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="-300">
                            <input type="hidden" name="name" value="フェニックスオパール">
                            <td><input type="submit" name="buy" value="購入"></td>
                        </form>
                    </tr>
                    <tr>
                        <form action="shop_buy.php" method="POST">
                            <td><font color="#FF00FF">強化結晶</font></td>
                            <td>風妖石</td>
                            <td>3個</td>
                            <td><font color="#BE3232">300 fpt</font></td>
                            <td><input type="number" name="cnt" required min=1 max=3></td>
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="-300">
                            <input type="hidden" name="name" value="風妖石">
                            <td><input type="submit" name="buy" value="購入"></td>
                        </form>
                    </tr>
                    <tr>
                        <form action="shop_buy.php" method="POST">
                            <td><font color="#00FFFF">特典</font></td>
                            <td>経験値ブースト 1.2倍</td>
                            <td>64個</td>
                            <td><font color="#BE3232">10 fpt</font></td>
                            <td><input type="number" name="cnt" required min=1 max=64></td>
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="-10">
                            <input type="hidden" name="name" value="経験値ブースト 1.2倍">
                            <td><input type="submit" name="buy" value="購入"></td>
                        </form>
                    </tr>
                    <tr>
                        <form action="shop_buy.php" method="POST">
                            <td><font color="#00FFFF">特典</font></td>
                            <td>経験値ブースト 1.5倍</td>
                            <td>5個</td>
                            <td><font color="#BE3232">2,000 fpt</font></td>
                            <td><input type="number" name="cnt" required min=1 max=5></td>
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="-2000">
                            <input type="hidden" name="name" value="経験値ブースト 1.5倍">
                            <td><input type="submit" name="buy" value="購入"></td>
                        </form>
                    </tr>
                    <tr>
                        <form action="shop_buy.php" method="POST">
                            <td><font color="#00FFFF">特典</font></td>
                            <td>ネバークリスタル</td>
                            <td>64個</td>
                            <td><font color="#BE3232">12 fpt</font></td>
                            <td><input type="number" name="cnt" required min=1 max=64></td>
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="-12">
                            <input type="hidden" name="name" value="ネバークリスタル">
                            <td><input type="submit" name="buy" value="購入"></td>
                        </form>
                    </tr>
                    <tr>
                        <form action="shop_buy.php" method="POST">
                            <td><font color="#00FA9A">イベント</font></td>
                            <td>バディキャンディ 64個</td>
                            <td>9個</td>
                            <td><font color="#BE3232">200 fpt</font></td>
                            <td><input type="number" name="cnt" required min=1 max="9"></td>
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="-200">
                            <input type="hidden" name="name" value="バディキャンディ 64個">
                            <td><input type="submit" name="buy" value="購入"></td>
                        </form>
                    </tr>
                    <tr>
                        <form action="shop_buy.php" method="POST">
                            <td><font color="#00FA9A">イベント</font></td>
                            <td>シャッティンチョコレート 64個</td>
                            <td>9個</td>
                            <td><font color="#BE3232">150 fpt</font></td>
                            <td><input type="number" name="cnt" required min=1 max="9"></td>
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="-150">
                            <input type="hidden" name="name" value="シャッティンチョコレート 64個">
                            <td><input type="submit" name="buy" value="購入"></td>
                        </form>
                    </tr>
                    <tr>
                        <form action="shop_buy.php" method="POST">
                            <td><font color="#00FA9A">イベント</font></td>
                            <td>メルプンクッキー 64個</td>
                            <td>9個</td>
                            <td><font color="#BE3232">150 fpt</font></td>
                            <td><input type="number" name="cnt" required min=1 max="9"></td>
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="-150">
                            <input type="hidden" name="name" value="メルプンクッキー 64個">
                            <td><input type="submit" name="buy" value="購入"></td>
                        </form>
                    </tr>
                    <tr>
                        <form action="shop_buy.php" method="POST">
                            <td><font color="#00FA9A">イベント</font></td>
                            <td>バメルシャードケーキ</td>
                            <td>9個</td>
                            <td><font color="#BE3232">150 fpt</font></td>
                            <td><input type="number" name="cnt" required min=1 max="9"></td>
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="-150">
                            <input type="hidden" name="name" value="バメルシャードケーキ">
                            <td><input type="submit" name="buy" value="購入"></td>
                        </form>
                    </tr>
                    <tr>
                        <form action="shop_buy.php" method="POST">
                            <td><font color="#00FA9A">イベント</font></td>
                            <td>カボチャの被り物</td>
                            <td>5個</td>
                            <td><font color="#BE3232">100 fpt</font></td>
                            <td><input type="number" name="cnt" required min=1 max=5></td>
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="-100">
                            <input type="hidden" name="name" value="カボチャの被り物">
                            <td><input type="submit" name="buy" value="購入"></td>
                        </form>
                    </tr>
                    <tr>
                        <form action="shop_buy.php" method="POST">
                            <td><font color="#00FA9A">イベント</font></td>
                            <td>深淵の輝石</td>
                            <td>制限無し</td>
                            <td><font color="#BE3232">10 fpt</font></td>
                            <td><input type="number" name="cnt" required min=1></td>
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="-10">
                            <input type="hidden" name="name" value="深淵の輝石">
                            <td><input type="submit" name="buy" value="購入"></td>
                        </form>
                    </tr>
                    <tr>
                        <form action="shop_buy.php" method="POST">
                            <td><font color="#00FA9A">イベント</font></td>
                            <td>虚空への鍵</td>
                            <td>制限無し</td>
                            <td><font color="#BE3232">50 fpt</font></td>
                            <td><input type="number" name="cnt" required min=1></td>
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="-50">
                            <input type="hidden" name="name" value="虚空への鍵">
                            <td><input type="submit" name="buy" value="購入"></td>
                        </form>
                    </tr>
                    <tr>
                        <form action="shop_buy.php" method="POST">
                            <td><font color="#00FA9A">イベント</font></td>
                            <td>1000人記念花火</td>
                            <td>1個</td>
                            <td><font color="#BE3232">100,000 fpt</font></td>
                            <td><input type="number" name="cnt" required min=1 max=1></td>
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="-100000">
                            <input type="hidden" name="name" value="1000人記念花火">
                            <td><input type="submit" name="buy" value="購入"></td>
                        </form>
                    </tr>
                    <tr>
                        <form action="shop_buy.php" method="POST">
                            <td><font color="#00FA9A">イベント</font></td>
                            <td>2000人記念花火</td>
                            <td>1個</td>
                            <td><font color="#BE3232">30,000 fpt</font></td>
                            <td><input type="number" name="cnt" required min=1 max=1></td>
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="-30000">
                            <input type="hidden" name="name" value="2000人記念花火">
                            <td><input type="submit" name="buy" value="購入"></td>
                        </form>
                    </tr>
                    <tr>
                        <form action="shop_buy.php" method="POST">
                            <td><font color="#00FA9A">イベント</font></td>
                            <td>マナサプライヤーⅠ</td>
                            <td>1個</td>
                            <td><font color="#BE3232">80,000 fpt</font></td>
                            <td><input type="number" name="cnt" required min=1 max=1></td>
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="-80000">
                            <input type="hidden" name="name" value="マナサプライヤーⅠ">
                            <td><input type="submit" name="buy" value="購入"></td>
                        </form>
                    </tr>
                    <tr>
                        <form action="shop_buy.php" method="POST">
                            <td><font color="#00FA9A">イベント</font></td>
                            <td>マナサプライヤーⅡ</td>
                            <td>1個</td>
                            <td><font color="#BE3232">80,000 fpt</font></td>
                            <td><input type="number" name="cnt" required min=1 max=1></td>
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="-80000">
                            <input type="hidden" name="name" value="マナサプライヤーⅡ">
                            <td><input type="submit" name="buy" value="購入"></td>
                        </form>
                    </tr>
                    <tr>
                        <form action="shop_buy.php" method="POST">
                            <td><font color="#00FA9A">イベント</font></td>
                            <td>雨粒</td>
                            <td>128個</td>
                            <td><font color="#BE3232">40 fpt</font></td>
                            <td><input type="number" name="cnt" required min=1 max=128></td>
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="-40">
                            <input type="hidden" name="name" value="雨粒">
                            <td><input type="submit" name="buy" value="購入"></td>
                        </form>
                    </tr>
                </table>
                <hr>
                <h3>未完了の購入申請</h3>
                <table border="1">  
                    <tr>
                        <th>申請ID</th>
                        <th>アイテム</th>
                        <th>個数</th>
                        <th>価格</th>
                        <th>申請時刻</th>
                        <th>キャンセル</th>
                    </tr>
                    <?php
                        $sql = "SELECT * FROM t_buy WHERE mcid = :mcid";
                        $all = $pdo->query($sql);
                        $all->bindValue(':mcid', $mcid);
                        $all->execute();

                        while ($row = $all->fetch()) 
                        {
                            $id= htmlspecialchars($row['id']);
                            $name= htmlspecialchars($row['name']);
                            $cnt= htmlspecialchars($row['cnt']);
                            $value= htmlspecialchars($row['value']);
                            $ts= htmlspecialchars($row['ts']);
                            $info= htmlspecialchars($row['info']);

                            if($info == 0)
                            {

                                ?>
                                <tr>
                                    <td><?php echo $id; ?></td>
                                    <td><?php echo $name; ?></td>
                                    <td><?php echo $cnt; ?></td>
                                    <td><?php echo number_format($value*-1); ?> fpt</td>
                                    <td><?php echo $ts; ?></td>
                                    <form action="buy_cancel.php" method="POST">
                                        <dd><input type="hidden" name="id" value="<?php echo $id ?>"></dd>
                                        <dd><input type="hidden" name="session" value="<?php echo $session ?>"></dd>
                                        <td><input type="submit" name="buy_cancel" value="申請取消"></td>
                                    </form>
                                </tr>
                                
                                

                                <?php
                            }
                        }
                        ?>
            </body>
        </html>

                <?php
                }


    else if($count > 1)
    {
        echo $count;
        echo $mcid;
        echo "重複したセッションを検出しました。<br>修復しますので再ログインをお願い致します。<br>自動で画面が切り替わります。";
        $_SESSION = array();
        @session_destroy();

        if (isset($_COOKIE["PHPSESSID"])) {
        setcookie("PHPSESSID", '', time() - 1800, '/');
        }

        session_start();   
        
        date_default_timezone_set('Asia/Tokyo');
        ini_set('display_errors',1);

        try{
            $pdo = new PDO('sqlite:user.db');
        }catch(PDOException $e){
            die('DB Error');
        }

        $session = session_id();

        $sql = "UPDATE t_user SET session = :session WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':session', $session);
        $all->bindValue(':mcid', $mcid);
        $all->execute();

        ?>
        <meta http-equiv="refresh" content=" 3; url=../login_form.php">
        <?php
    }

    else if(isset($_POST["mcid"]))
    {
        echo "IDとパスワードが一致しません。<br>自動で画面が切り替わります。";
        ?>
        <meta http-equiv="refresh" content=" 3; url=../login_form.php">
        <?php
    }
    else if(isset($_GET["session"]))
    {
        echo "セッションが期限切れです。<br>自動で画面が切り替わります。";
        ?>
        <meta http-equiv="refresh" content=" 3; url=../login_form.php">
        <?php
    }
    else
    {
        echo "不明なエラーです。<br>自動で画面が切り替わります。";
        ?>
        <meta http-equiv="refresh" content=" 3; url=../login_form.php">
        <?php
    }

    $pdo  = null;
?>