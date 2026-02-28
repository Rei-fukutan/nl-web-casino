<?php
session_start();
// ログインチェック（ログインしていない場合はトップへ）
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

    .loader {
      border: 4px solid #f3f3f3;
      border-top: 4px solid #3498db;
      border-radius: 50%;
      width: 30px;
      height: 30px;
      animation: spin 2s linear infinite;
      margin: 20px auto;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>リクエストエラー</h1>
    <p class="message">このリクエストは既に処理されているか、無効です。</p>
    <p>自動でマイページに戻ります。切り替わらない場合は以下のリンクをクリックしてください。</p>
    <div class="loader"></div>
    <a href="mypage.php" style="color: #3498db; text-decoration: none;">マイページへ戻る</a>
  </div>

  <meta http-equiv="refresh" content="3; url=mypage.php">
</body>
</html>