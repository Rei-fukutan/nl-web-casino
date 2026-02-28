<?php
// セッションを安全にクリア
session_start();
$_SESSION = array();
session_destroy();

// Cookieから保存された情報を取得（存在しなければ空文字）
$saved_mcid = $_COOKIE['save_mcid'] ?? '';
$saved_pass = $_COOKIE['save_pass'] ?? '';

// CookieにMCIDがあれば、最初からチェックボックスをONにしておく
$is_checked = ($saved_mcid !== '') ? 'checked' : '';
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ログイン - Webカジノ</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* 他のページと統一感のあるスタイル設定 */
        :root {
            --primary: #4a90e2;
            --primary-hover: #357abd;
            --header-bg: #2c3e50;
            --bg-color: #f4f7f6;
            --card-bg: #ffffff;
            --text-main: #333333;
            --border-color: #eaeaea;
        }

        body {
            font-family: 'Helvetica Neue', Arial, 'Hiragino Kaku Gothic ProN', 'Hiragino Sans', Meiryo, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }

        #header {
            background-color: var(--header-bg);
            padding: 30px 20px;
            color: #fff;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        #header h1 {
            margin: 0;
            font-size: 28px;
            letter-spacing: 2px;
        }

        .wrapper {
            max-width: 450px;
            margin: 40px auto;
            background-color: var(--card-bg);
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            padding: 40px;
            border: 1px solid var(--border-color);
            box-sizing: border-box;
        }

        dl {
            margin: 0 0 20px 0;
        }

        dt {
            font-weight: bold;
            margin-bottom: 8px;
            font-size: 14px;
            color: #555;
        }

        dd {
            margin-left: 0;
            margin-bottom: 20px;
        }

        /* テキスト入力欄の改善 */
        .text {
            width: 100%;
            padding: 12px 15px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .text:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 5px rgba(74, 144, 226, 0.3);
        }

        .checkbox-container {
            margin-bottom: 30px;
            font-size: 14px;
            color: #666;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .checkbox-container input {
            margin-right: 10px;
            cursor: pointer;
            width: 16px;
            height: 16px;
        }

        /* ログインボタンの改善（mypageのボタン風） */
        .submit-button {
            width: 100%;
            padding: 14px;
            font-size: 17px;
            font-weight: bold;
            background-color: var(--primary);
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.2s, transform 0.1s;
        }

        .submit-button:hover {
            background-color: var(--primary-hover);
        }

        .submit-button:active {
            transform: translateY(1px);
        }

        /* リンクのデザイン */
        .link-container {
            text-align: center;
            margin-top: 25px;
        }

        .back-link {
            display: inline-block;
            margin: 10px 0;
            color: #7f8c8d;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: var(--primary);
            text-decoration: underline;
        }

        .regist-link {
            color: #9b59b6; /* 新規登録は index.php と同じ紫 */
            font-weight: bold;
        }

        hr {
            border: 0;
            border-top: 1px solid #f1f1f1;
            margin: 25px 0;
        }
    </style>
</head>
<body>
    <div id="header">
        <h1>Web Casino Login</h1>
    </div>

    <div class="wrapper">
        <form method="POST" action="login_insert.php">
            <dl>
                <dt>MCID</dt>
                <dd>
                    <input type="text" name="mcid" required class="text" placeholder="MCIDを入力" 
                           value="<?php echo htmlspecialchars($saved_mcid, ENT_QUOTES, 'UTF-8'); ?>">
                </dd>

                <dt>パスワード</dt>
                <dd>
                    <input type="password" name="password" required class="text" placeholder="パスワードを入力" 
                           value="<?php echo htmlspecialchars($saved_pass, ENT_QUOTES, 'UTF-8'); ?>">
                </dd>
            </dl>

            <label class="checkbox-container">
                <input type="checkbox" name="save" value="on" <?php echo $is_checked; ?>> 
                ログイン情報を保存する
            </label>

            <input type="submit" value="ログイン" class="submit-button">
        </form>

        <hr>
        
        <div class="link-container">
            <a href="register_form.php" class="back-link regist-link">新規アカウント作成</a><br>
            <a href="index.php" class="back-link">← ロビーに戻る</a>
        </div>
    </div>
</body>
</html>