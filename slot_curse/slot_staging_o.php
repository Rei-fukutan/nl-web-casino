<?php
    include '../function/function.php';
    $session = $_GET["session"]; 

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
        $cnt = $all->fetchColumn();

        $sql = "SELECT * FROM t_user WHERE session = :session";
        $all = $pdo->prepare($sql);
        $all->bindValue(':session', "$session");
        $all->execute(); 

        while ($row = $all->fetch()) {
            $mcid= htmlspecialchars($row['mcid']);  
            $never= htmlspecialchars($row['never']); 
            $set_trophy= $row['set_trophy'];   
        }   

        $sql = "SELECT * FROM t_curse_o WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':mcid', "$mcid");
        $all->execute(); 

        while ($row = $all->fetch()) {
            $situation= htmlspecialchars($row['situation']);
            $count= htmlspecialchars($row['count']);
            $czp= htmlspecialchars($row['czp']);
            $role= htmlspecialchars($row['role']);
            $rt= htmlspecialchars($row['rt']);
            $art= htmlspecialchars($row['art']);
            $get= htmlspecialchars($row['get']);
            $hit= htmlspecialchars($row['hit']);
            $staging= htmlspecialchars($row['staging']);
        }  
    }

    if($cnt == 1)
    {
    ?>

    <!DOCTYPE html>
    <html lang="ja">
        <head>
            <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <link rel="stylesheet" href="../css/slot_staging.css">
            <link rel="stylesheet" href="../css/style.css">
            <style type="text/css">
            <?php
            if($staging == 1) {    
                ?>
                body{
                background-color: #ffffff;
                }
                <?php
            }
            if($staging == 2) {    
                ?>
                body{
                background-color: #5555ff;
                }
                <?php
            }
            if($staging == 3) {    
                ?>
                body{
                background-color: #55ff55;
                }
                <?php
            }
            if($staging == 4) {    
                ?>
                body{
                background-color: #ff5555;
                }
                <?php
            }
            if($staging == 5) {    
                ?>
                body{
                background: linear-gradient(to right,#e60000,#f39800,#fff100,#009944,#0068b7,#1d2088,#920783,#e60000) 0 / 200%;
                height: 80px;
                animation: 5s rainbow_bg linear infinite;
                }
                @keyframes rainbow_bg{
                    100% { background-position: 200%; }
                }
                <?php
            }
            ?>
            </style>
        <title>演出</title>
        </head>
        <body id="body">
            <?php
            if($hit == 0) {
                $result_list = [
                    '0' => 90,
                    '1' => 10,
                ];
        
                $result_number = random_int(1, array_sum($result_list));
            
                $total_weight = 0;
                foreach ($result_list as $name => $weight)
                {
                    $total_weight += $weight;
                    if ($result_number <= $total_weight)
                    {
                        $result = $name;
                        break;
                    }
                }

                if($result == 0) {
                    echo "<h1><font color=#000000>ボタンを押せ</font></h1>";
                    echo "<button id=\"LostBtn\"><font color=#000000>PUSH</font></button>";
                    echo "<button id=\"HitBtn\" class=\"hidden\">PUSH</button>";
                }
                else if($result == 1) {
                    echo "<h1><font color=#ff0000>ボタンを押せ</font></h1>";
                    echo "<button id=\"LostBtn\"><font color=#ff0000>PUSH</font></button>";
                    echo "<button id=\"HitBtn\" class=\"hidden\">PUSH</button>";
                }
            }
            if($hit >= 1) {
                $result_list = [
                    '0' => 40,
                    '1' => 40,
                    '2' => 20,
                ];
        
                $result_number = random_int(1, array_sum($result_list));
            
                $total_weight = 0;
                foreach ($result_list as $name => $weight)
                {
                    $total_weight += $weight;
                    if ($result_number <= $total_weight)
                    {
                        $result = $name;
                        break;
                    }
                }

                if($result == 0) {
                    echo "<h1><font color=#000000>ボタンを押せ</font></h1>";
                    echo "<button id=\"HitBtn\"><font color=#000000>PUSH</font></button>";
                    echo "<button id=\"LostBtn\" class=\"hidden\">PUSH</button>";
                }
                else if($result == 1) {
                    echo "<h1><font color=#ff0000>ボタンを押せ</font></h1>";
                    echo "<button id=\"HitBtn\"><font color=#ff0000>PUSH</font></button>";
                    echo "<button id=\"LostBtn\" class=\"hidden\">PUSH</button>";
                }
                else if($result == 2) {
                    echo "<h1><span class=\"rainbow_font\">ボタンを押せ</span></h1>";
                    echo "<button id=\"HitBtn\"><span class=\"rainbow_font\">PUSH</font></button>";
                    echo "<button id=\"LostBtn\" class=\"hidden\">PUSH</button>";
                }
                
            }
            ?>

            <input type="hidden" id="url" value="slot_top_o.php?session=<?php echo $session; ?>">
        </body>
    </html>
    <?php
    if($hit == 1) {
        $result_list = [
            'RB' => 4,
            'BB' => 5,
            'HB' => 1,
        ];

        $result_number = random_int(1, array_sum($result_list));
    
        $total_weight = 0;
        foreach ($result_list as $name => $weight)
        {
            $total_weight += $weight;
            if ($result_number <= $total_weight)
            {
                $bonus = $name;
                break;
            }
        }
        if($bonus == 'RB') {
            $situationUpdate = 1;
        }
        else if($bonus == 'BB') {
            $situationUpdate = 2;
        }
        else if($bonus == 'HB') {
            $situationUpdate = 3;
        }
        $sql = "UPDATE t_curse_o SET situation = :situation WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':situation', $situationUpdate);
        $all->bindValue(':mcid', $mcid);
        $all->execute();

        $sql = "UPDATE t_curse_o SET hit = 0 WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':mcid', $mcid);
        $all->execute();

        $sql = "UPDATE t_curse_o SET count = 0 WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':mcid', $mcid);
        $all->execute();
    }
    else if($hit == 2) {
        if(($art >= 1) || ($situation >=1 && $situation <= 3)) {
            $sql = "UPDATE t_curse_o SET art = $art+200 WHERE mcid = :mcid";
            $all = $pdo->prepare($sql);
            $all->bindValue(':mcid', $mcid);
            $all->execute();
        }
        else {
            $sql = "UPDATE t_curse_o SET situation = 6 WHERE mcid = :mcid";
            $all = $pdo->prepare($sql);
            $all->bindValue(':mcid', $mcid);
            $all->execute();

            $sql = "UPDATE t_curse_o SET hit = 0 WHERE mcid = :mcid";
            $all = $pdo->prepare($sql);
            $all->bindValue(':mcid', $mcid);
            $all->execute();

            $sql = "UPDATE t_curse_o SET count = 0 WHERE mcid = :mcid";
            $all = $pdo->prepare($sql);
            $all->bindValue(':mcid', $mcid);
            $all->execute();

            $sql = "UPDATE t_curse_o SET art_count = 0 WHERE mcid = :mcid";
            $all = $pdo->prepare($sql);
            $all->bindValue(':mcid', $mcid);
            $all->execute();

            $sql = "UPDATE t_curse_o SET art = 200 WHERE mcid = :mcid";
            $all = $pdo->prepare($sql);
            $all->bindValue(':mcid', $mcid);
            $all->execute();

            $sql = "UPDATE t_curse_o SET get = 0 WHERE mcid = :mcid";
            $all = $pdo->prepare($sql);
            $all->bindValue(':mcid', $mcid);
            $all->execute();
        }

        $sql = "UPDATE t_curse_o SET hit = 0 WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':mcid', $mcid);
        $all->execute();
    }
    else if($hit == 3) {
        $sql = "UPDATE t_curse_o SET situation = 9 WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':mcid', $mcid);
        $all->execute();

        $sql = "UPDATE t_curse_o SET hit = 0 WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':mcid', $mcid);
        $all->execute();

        $sql = "UPDATE t_curse_o SET count = 0 WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':mcid', $mcid);
        $all->execute();
    }
    else if($hit == 4) {
        $sql = "UPDATE t_curse_o SET situation = 10 WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':mcid', $mcid);
        $all->execute();

        $sql = "UPDATE t_curse_o SET hit = 0 WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':mcid', $mcid);
        $all->execute();

        $sql = "UPDATE t_curse_o SET count = 0 WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':mcid', $mcid);
        $all->execute();

        trophyUpdate($mcid,"trophy_500003",0,2,$pdo);
    }

    else if($hit == 5) {
        $sql = "UPDATE t_curse_o SET hit = 0 WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':mcid', $mcid);
        $all->execute();
    }

    else if($hit == 6) {
        $sql = "UPDATE t_curse_o SET hit = 0 WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':mcid', $mcid);
        $all->execute();

        $sql = "UPDATE t_curse_o SET count = 0 WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':mcid', $mcid);
        $all->execute();

        $sql = "UPDATE t_curse_o SET situation = 10 WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':mcid', $mcid);
        $all->execute();
    }

    }

    else if($cnt > 1)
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

<script>
let url = document.getElementById('url');

const body = document.getElementById('body');

const LostBtn = document.getElementById('LostBtn');
LostBtn.addEventListener('click', () => {
  body.classList.toggle('a');
  LostBtn.classList.toggle('hidden');

  window.setTimeout(timer1, 1000);
    function timer1(){
        window.location.href = url.value;
    }
});

const HitBtn = document.getElementById('HitBtn');
HitBtn.addEventListener('click', () => {
  body.classList.toggle('b');
  HitBtn.classList.toggle('hidden');

  window.setTimeout(timer2, 2000);
    function timer2(){
        window.location.href = url.value;
    }
});
</script>