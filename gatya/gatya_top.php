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
                <title>ガチャ選択</title>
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

a.link {
    display: inline-block;
    padding: 8px 16px;
    background-color: #337ab7;
    color: #fff;
    text-decoration: none;
    border-radius: 4px;
    transition: background-color 0.3s ease;
}
a.link:hover {
    background-color: #23527c;
}
                </style>
            </head>
            <body>
                <h1><span class="metal_green">ガチャ選択</span></h1>
                <td><a href="../mypage.php?session=<?php echo $session; ?>">マイページ</a></td>
                <hr>
                <h3>《<?php echo $set_trophy; ?>》<span class="<?php echo $name_span; ?>"><?php echo $mcid; ?></span></h3>
                <br><font color="#E6DC00"><b>所持ネバー : <?php echo number_format($never); ?> N</b></font>
                <br><font color="#BE3232"><b>所持fpt : <?php echo number_format($fpt); ?> pt </b></font>
                <br><font color="#5555BE"><b>所持VIPpt : <?php echo number_format($vippt); ?> pt </b></font>
                <br>
                <br>
                <hr>
                <br>
                <hr>
                <h3><span class="gold">ネバーガチャ</span></h3>
                <p>低確率で大金が当たるシンプルなガチャ！<br>
                ちょっとした勝負にピッタシ！</p>
                
                <a class="link" href="never_gt_top.php?session=<?php echo $session; ?>">ネバーガチャへ</a>
                <br>
                <hr>
                <hr>
                <h3><span class="metal_purple">マナサプライヤーガチャ</span></h3>
                <p>イベント限定 幻のレアアイテム、マナサプライヤーⅡが当たるガチャ！<br>
                Webカジノ以外での販売者は限りなく少ないので、<br>
                欲しい人はワンチャン狙って引いてみても・・・？？</p>
                
                <a class="link" href="manasupplier_gt_top.php?session=<?php echo $session; ?>">マナサプライヤーガチャへ</a>
                <br>
                <hr>
                <hr>
                <h3><span class="metal_red">ジュエリーガチャ</span></h3>
                <p>ジュエリーが当たるガチャ！<br>
                樽ガチャなんてめんどくさいことはもうおしまい！<br>
                ジュエリーが欲しかったらWebカジノで当てよう！</p>
                
                <a class="link" href="jewely_gt_top.php?session=<?php echo $session; ?>">ジュエリーガチャへ</a>
                <br>
                <hr>
                <hr>
                <h3><span class="metal_cyan">170武器ガチャ</span></h3>
                <p>170(120+5)武器が当たるガチャ！<br>
                鯖内で圧倒的入手難易度を誇る170武器・・・<br>
                自分の物にしたくないかい？？<br>
                このガチャで当てちゃえば手に入っちゃうよ！？</p>
                
                <a class="link" href="weapon_gt_top.php?session=<?php echo $session; ?>">170武器ガチャへ</a>

                <hr>
                <h3>獲得済み未譲渡アイテム</h3>
                <table border="1">  
                    <tr>
                    <th>ID</th>
                    <th>アイテム</th>
                    <th>個数</th>
                    <th>ガチャ</th>
                    <th>タイムスタンプ</th>
                    </tr>
                    <?php
                        $sql = "SELECT * FROM t_gatya_reward WHERE mcid = :mcid";
                        $all = $pdo->query($sql);
                        $all->bindValue(':mcid', $mcid);
                        $all->execute();

                        while ($row = $all->fetch()) 
                        {
                            $id= htmlspecialchars($row['id']);
                            $name= htmlspecialchars($row['name']);
                            $cnt= htmlspecialchars($row['cnt']);
                            $division= htmlspecialchars($row['division']);
                            $ts= htmlspecialchars($row['ts']);
                            $info= htmlspecialchars($row['info']);

                            if($info == 0)
                            {

                                ?>
                                <tr>
                                    <td><?php echo $id; ?></td>
                                    <td><?php echo $name; ?></td>
                                    <td><?php echo $cnt; ?></td>
                                    <td><?php echo $division; ?></td>
                                    <td><?php echo $ts; ?></td>
                                </tr>
                                
                                

                                <?php
                            }
                        }
                        ?>
                </table>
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