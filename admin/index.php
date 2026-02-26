<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>管理者用メニュー</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
    }

    h1 {
      text-align: center;
      padding: 20px 0;
    }

    .category {
      background-color: #f0f0f0;
      padding: 10px;
      margin-top: 20px;
    }

    ul {
      list-style-type: none;
      padding: 0;
      margin: 0;
    }

    li {
      margin: 10px 0;
    }

    a {
      color: #333;
      text-decoration: none;
    }

    a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <h1>管理者用メニュー</h1>

  <div class="category">
    <h2>総合</h2>
    <ul>
      <li><a href="../index.php" target="_blank">トップページ</a></li>
      <li><a href="user_list.php" target="_blank">ユーザーリスト</a></li>
      <li><a href="pay_management.php" target="_blank">送金確認</a></li>
      <li><a href="buy_management.php" target="_blank">fpt購入確認</a></li>
      <li><a href="history_check.php" target="_blank">収支確認</a></li>
      <li><a href="setting.php" target="_blank">設定変更</a></li>
    </ul>
  </div>

  <div class="category">
    <h2>宝くじ</h2>
    <ul>
      <li><a href="lottery_management.php" target="_blank">宝くじ管理</a></li>
    </ul>
  </div>

  <div class="category">
    <h2>BET</h2>
    <ul>
      <li><a href="config.php" target="_blank">コンフィグ変更</a></li>
      <li><a href="active.php" target="_blank">プレイヤー管理</a></li>
      <li><a href="bet_check.php" target="_blank">BET確認</a></li>
    </ul>
  </div>

  <div class="category">
    <h2>ガチャ</h2>
    <ul>
      <li><a href="gatya_management.php" target="_blank">当選アイテム確認</a></li>
    </ul>
  </div>
</body>
</html>
