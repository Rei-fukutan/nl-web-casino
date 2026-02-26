<?php
include '../function/function.php';
    ini_set( 'display_errors', 1 ); 

    try
    {     
        $pdo = new PDO('sqlite:../user.db');
    }
    catch (PDOException $e)
    {
        die ('DB Error');
    }   

    $count = 0;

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
                <title>170武器ガチャ トップ</title>
                <style>
                body {
                    font-family: Arial, sans-serif;
                    margin: 0;
                    padding: 0;
                }

                h1 {
                    background-color: #999999;
                    color: white;
                    padding: 20px;
                }

                #button {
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
                <div class="wrapper">
                    <h1><span class="metal_cyan">170武器ガチャ</span></h1>
                    <hr>
                    <h3>《<?php echo $set_trophy; ?>》<span class="<?php echo $name_span; ?>"><?php echo $mcid; ?></span></h3>
                    <br><font color="#E6DC00"><b>所持ネバー : <?php echo number_format($never); ?> N</b></font>
                    <br><font color="#BE3232"><b>所持fpt : <?php echo number_format($fpt); ?> pt </b></font>
                    <br><font color="#5555BE"><b>所持VIPpt : <?php echo number_format($vippt); ?> pt </b></font>
                    <br>
                    <br>
                    <hr>
                    <span class="flash"><font color="#ff3388"><h3>1回 1,000,000N</h3></font></span>
                    <p>170武器各種が当選するガチャ！<br>
                    更に大量fpt獲得のチャンスも！！<br>
                    170武器を狙いながら、fptを集めたい人は必見です！<br>
                    <br>
                    ※複数回まとめて引いた際に、複数当選しない仕様です。<br>
                    代わりに、期待値が同じになるように当選確率を上昇させております。<br>
                    (1回ガチャを100回すると、少なからず複数個当選する確率が存在しますが、<br>
                    100回ガチャを1回引いた場合は複数個当選する確率は存在しません。<br>
                    代わりに前者より後者の方が1個当たる確率が高く設定されております。<br>
                    これにより期待値は全部同じに設定されておりますのでご安心ください。)</p>
                    <table border="1">
                    <tr>
                        <th>アイテム</th>
                        <th>確率</th>
                    </tr>
                    <tr>
                        <td>ゼアドープ+5</td>
                        <td>0.015%</td>
                    </tr>
                    <tr>
                        <td>花鳥風月Ⅱ+5</td>
                        <td>0.015%</td>
                    </tr>
                    <tr>
                        <td>デプト・スナイパー+5</td>
                        <td>0.015%</td>
                    </tr>
                    <tr>
                        <td>ドゥールドヴェイン+5</td>
                        <td>0.015%</td>
                    </tr>
                    <tr>
                        <td>1,000 fpt</td>
                        <td>0.04%</td>
                    </tr>
                    <tr>
                        <td>ハズレ</td>
                        <td>99.9%</td>
                    </tr>
                </table>
                <br>
                <br>
                <form action="weapon_gt.php" method="post">
                    <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                    <input type="hidden" name="cnt" value="1">
                    <input type="submit" id="button" value="1回 ガチャる  [ 1,000,000N ]">
                </form>
                <form action="weapon_gt.php" method="post">
                    <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                    <input type="hidden" name="cnt" value="10">
                    <input type="submit" id="button" value="10回 ガチャる  [ 10,000,000N ]">
                </form>
                <form action="weapon_gt.php" method="post">
                    <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                    <input type="hidden" name="cnt" value="100">
                    <input type="submit" id="button" value="100回 ガチャる  [ 100,000,000N ]">
                </form>
                
            
                <hr>
            <a href="../mypage.php?session=<?php echo $session; ?>">
            マイページへ
            </a>
        </body>
        </html>

        <?php
    }

    else if($count > 1)
    {
        echo "重複したセッションを検出しました。<br>修復しますので再ログインをお願い致します。<br>自動で画面が切り替わります。";
        
        date_default_timezone_set('Asia/Tokyo');
        ini_set('display_errors',1);

        sessionUpdate($mcid,$pdo);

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