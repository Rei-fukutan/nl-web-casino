<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Webカジノ トップページ</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f2f2f2;
      margin: 0;
      padding: 0;
    }
    
    #header {
      background-color: #000;
      padding: 20px;
      color: #fff;
      text-align: center;
    }
    
    h1 {
      margin: 0;
      font-size: 36px;
      font-weight: bold;
    }
    
    #main-content {
      max-width: 1200px;
      margin: 20px auto;
      background-color: #fff;
      border: 1px solid #ccc;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
      padding: 20px;
    }
    
    #ranking-area {
      margin-top: 20px;
      background-color: #f9f9f9;
      border: 1px solid #ccc;
      padding: 20px;
    }
    
    h2 {
      margin: 0;
      font-size: 24px;
      font-weight: bold;
      color: #333;
    }
    
    .ranking-item {
      display: flex;
      align-items: center;
      margin-bottom: 10px;
    }
    
    .ranking-item img {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      margin-right: 10px;
    }
    
    .ranking-item .name {
      font-weight: bold;
    }
    
    .ranking-item .score {
      margin-left: auto;
      font-weight: bold;
    }
    
    .button-container {
      text-align: center;
      margin-top: 20px;
    }
    
    .button-container button {
      padding: 10px 20px;
      font-size: 18px;
      font-weight: bold;
      background-color: #000;
      color: #fff;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      margin-right: 10px;
    }
    
    #site-description {
      margin-top: 20px;
      text-align: center;
      font-size: 16px;
      color: #555;
    }
    
    #site-contact {
      margin-top: 10px;
      text-align: center;
      font-size: 14px;
      color: #888;
    }
  </style>
</head>
<body>
  <div id="header">
    <h1>Webカジノ トップページ</h1>
  </div>
  
  <div id="main-content">
    <div class="button-container">
      <button onclick="window.location.href='register_form.php'">アカウント作成</button>
      <button onclick="window.location.href='login_form.php'">ログイン</button>
    </div>
    <!-- <h1><font color="red">現在メンテナンス中です。</font></h1> -->
    
    <h2>所持金ランキング</h2>
    <div id="ranking-area">
    <?php
        ini_set( 'display_errors', 1 );

        try{     
            $pdo = new PDO('sqlite:user.db');
        }catch (PDOException $e){
            die ('DB Error');
        }

        $sql = "SELECT * FROM t_user ORDER BY never desc";
        $all = $pdo->query($sql);

        $i = 0;
        
        while ($row = $all->fetch()) {
            $i++;
            $mcid= htmlspecialchars($row['mcid']);
            $name_span= htmlspecialchars($row['name_span']);
            $set_trophy= $row['set_trophy'];
            $never= number_format($row['never']);
                echo "<div class=\"ranking-item\">";
                echo $i."位</td>";  
                echo "《".$set_trophy."》";
                echo "<div class=\"name\"><span class=\"$name_span\">".$mcid."</span></div>";
                echo "<div class=\"score\">".$never." N</div>";
                echo "</div>";

            if($i == 10) {
                break;
            }
        }

    // 接続を閉じる
    $pdo  = null;
    ?>
      <!-- 追加のランキングアイテムをここに -->
    </div>
    
    <div id="site-description">
      <p>Webカジノへようこそ！</p>
      <p>当サイトでは、ネバーを使用した遊戯が可能となっております。</p>
    </div>
    
    <div id="site-contact">
      <p>入金や出金をしたい際は、Discord: <font color=#5050ff>@fukutan</font> まで！</p>
    </div>
  </div>
</body>
</html>
