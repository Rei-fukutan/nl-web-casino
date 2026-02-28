<?php
session_start();

// 1. ログインチェック（ログインしていない場合はトップへ）
if (!isset($_SESSION['login_mcid'])) {
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>アクセス権限エラー</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 600px;
      margin: 50px auto;
      padding: 20px;
      background-color: #fff;
      border: 1px solid #ddd;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
      text-align: center;
      border-radius: 8px;
    }

    h1 {
      color: #d32f2f;
      font-size: 24px;
      margin-top: 0;
    }

    p {
      color: #666;
      font-size: 16px;
      line-height: 1.5;
    }

    .message {
      color: #333;
      font-weight: bold;
      margin: 20px 0;
    }

    .back-link {
        display: inline-block;
        margin-top: 20px;
        color: #337ab7;
        text-decoration: none;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>アクセス権限エラー</h1>
    <p class="message">この操作を行う権限がありません。</p>
    <p>Premium権限、または必要な操作権限を保有しているかご確認ください。</p>
    
    <p>自動でマイページに戻ります。</p>
    <a href="mypage.php" class="back-link">マイページへ戻る</a>
  </div>

  <meta http-equiv="refresh" content="3; url=mypage.php">
</body>
</html>