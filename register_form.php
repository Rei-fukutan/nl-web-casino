<?php
// セッションを安全にクリア
session_start();
$_SESSION = array();
session_destroy();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>新規アカウント登録 - Webカジノ</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        :root {
            --primary: #4a90e2;
            --primary-hover: #357abd;
            --bg-color: #f4f7f6;
            --card-bg: #ffffff;
            --text-main: #333333;
            --text-muted: #777777;
            --border-color: #eaeaea;
        }

        body {
            font-family: 'Helvetica Neue', Arial, 'Hiragino Kaku Gothic ProN', 'Hiragino Sans', Meiryo, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        #header {
            background-color: #2c3e50;
            padding: 20px 0;
            color: #fff;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        h1 {
            margin: 0;
            font-size: 28px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .wrapper {
            max-width: 450px;
            width: 90%;
            margin: 40px auto;
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            padding: 30px 40px;
            box-sizing: border-box;
        }

        .wrapper h2 {
            text-align: center;
            color: #2c3e50;
            margin-top: 0;
            margin-bottom: 25px;
            font-size: 22px;
            border-bottom: 2px solid var(--bg-color);
            padding-bottom: 15px;
        }

        dl {
            margin: 0;
            padding: 0;
        }

        dt {
            font-weight: bold;
            margin-bottom: 8px;
            color: #34495e;
            font-size: 14px;
        }

        dd {
            margin-left: 0;
            margin-bottom: 20px;
        }

        .text {
            width: 100%;
            padding: 12px 15px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            background-color: #fafafa;
            transition: all 0.3s ease;
        }

        .text:focus {
            outline: none;
            border-color: var(--primary);
            background-color: #fff;
            box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.2);
        }

        .submit-button {
            width: 100%;
            padding: 14px;
            font-size: 18px;
            font-weight: bold;
            background-color: var(--primary);
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.1s;
            margin-top: 10px;
        }

        .submit-button:hover {
            background-color: var(--primary-hover);
        }

        .submit-button:active {
            transform: scale(0.98);
        }

        .links-container {
            margin-top: 25px;
            text-align: center;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .back-link {
            color: var(--primary);
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: var(--primary-hover);
            text-decoration: underline;
        }

        .text-muted {
            color: var(--text-muted);
            font-size: 13px;
        }

        /* 必須マーク */
        .required {
            color: #e74c3c;
            font-size: 12px;
            margin-left: 5px;
            vertical-align: middle;
        }
    </style>
</head>
<body>
    <div id="header">
        <h1>新規登録</h1>
    </div>

    <div class="wrapper">
        <h2>新規アカウント登録</h2>
        
        <form method="POST" action="register_insert.php">
            <dl>
                <dt>MCID <span class="required">必須</span></dt>
                <dd>
                    <input type="text" name="mcid" required class="text" placeholder="MinecraftのIDを入力">
                    <div class="text-muted" style="margin-top: 5px;">※ゲーム内で使用している正確なIDを入力してください。</div>
                </dd>

                <dt>パスワード <span class="required">必須</span></dt>
                <dd><input type="password" name="password" required class="text" placeholder="半角英数字"></dd>

                <dt>パスワード（確認用） <span class="required">必須</span></dt>
                <dd><input type="password" name="password_check" required class="text" placeholder="もう一度入力してください"></dd>
            </dl>

            <button type="submit" class="submit-button">登録してはじめる</button>
        </form>

        <div class="links-container">
            <a href="login_form.php" class="back-link">すでにアカウントをお持ちの方（ログイン）</a>
            <a href="index.php" class="back-link" style="color: var(--text-muted); font-weight: normal;">トップページへ戻る</a>
        </div>
    </div>
</body>
</html>