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
        <title>MCIDエラー</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background-color: #f0f0f0;
                text-align: center;
                padding-top: 50px;
            }
            .error-container {
                background-color: #fff;
                max-width: 500px;
                margin: 0 auto;
                padding: 30px;
                border: 1px solid #ccc;
                border-radius: 8px;
                box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            }
            h1 {
                color: #d32f2f;
            }
            p {
                color: #555;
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
        <div class="error-container">
            <h1>MCIDエラー</h1>
            <p>送金相手のMCIDが正しくありません。<br>入力内容を再度ご確認ください。</p>
            <br>
            <p>自動でマイページに切り替わります。</p>
            <a href="mypage.php" class="back-link">すぐに戻る場合はこちら</a>
        </div>
        
        <meta http-equiv="refresh" content="3; url=mypage.php">
    </body>
</html>