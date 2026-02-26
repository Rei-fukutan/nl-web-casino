<?php
$session = $_GET["session"];
?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>エラー</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 600px;
      margin: 0 auto;
      padding: 20px;
      background-color: #fff;
      border: 1px solid #ddd;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
      text-align: center;
    }

    h1 {
      color: #333;
      font-size: 24px;
      margin-top: 0;
    }

    p {
      color: #666;
      font-size: 16px;
      line-height: 1.5;
    }

    .message {
      color: #888;
      font-size: 14px;
      margin-top: 20px;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>権限がありません。</h1>
    <p>この機能を利用する権限がありません。<br>
    もし心当たりがない場合は管理者にお問い合わせください。</p>
    <br>
    <p class="message">自動で画面が切り替わります。</p>
  </div>
  <meta http-equiv="refresh" content="3; url=mypage.php?session=<?php echo $session; ?>">
</body>
</html>
