<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Webカジノ - トップページ</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* mypage.php 等の雰囲気に合わせた統一スタイル */
        body {
            font-family: 'Helvetica Neue', Arial, 'Hiragino Kaku Gothic ProN', 'Hiragino Sans', Meiryo, sans-serif;
            background-color: #f4f7f6;
            color: #333;
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }

        #header {
            background-color: #2c3e50;
            color: white;
            padding: 30px 20px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        #header h1 {
            margin: 0;
            font-size: 28px;
            letter-spacing: 2px;
        }

        #main-content {
            max-width: 1000px;
            margin: 20px auto;
            padding: 0 20px 40px;
        }

        /* ナビゲーションボタン */
        .btn-container {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin: 30px 0;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            border-radius: 6px;
            font-weight: bold;
            text-decoration: none;
            text-align: center;
            transition: all 0.2s;
            box-sizing: border-box;
            min-width: 140px;
            cursor: pointer;
            border: none;
        }

        /* mypageのボタン色を継承 */
        .btn-entry { background-color: #27ae60; color: white; }
        .btn-entry:hover { background-color: #2ecc71; }

        .btn-login { background-color: #4a90e2; color: white; }
        .btn-login:hover { background-color: #357abd; }

        .btn-regist { background-color: #9b59b6; color: white; }
        .btn-regist:hover { background-color: #8e44ad; }

        /* 総資産表示（mypageステータス風） */
        .total-stats {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .stat-box {
            background: white;
            padding: 15px 25px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            text-align: center;
            min-width: 220px;
            border: 1px solid #eaeaea;
        }

        .stat-label {
            display: block;
            font-size: 13px;
            color: #777;
            margin-bottom: 5px;
        }

        .stat-value {
            font-size: 20px;
            font-weight: bold;
        }

        .val-never { color: #d4af37; } /* ネバー：ゴールド */
        .val-fpt { color: #e74c3c; }   /* fpt：レッド */

        /* ランキングエリア */
        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid #eaeaea;
        }

        .card h2 {
            text-align: center;
            color: #2c3e50;
            margin-top: 0;
            margin-bottom: 25px;
            font-size: 22px;
            border-bottom: 2px solid #f4f7f6;
            padding-bottom: 15px;
        }

        .ranking-item {
            display: flex;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #f1f1f1;
            transition: background 0.2s;
        }

        .ranking-item:last-child { border-bottom: none; }
        .ranking-item:hover { background-color: #fcfcfc; }

        .rank-num {
            width: 50px;
            font-weight: bold;
            color: #95a5a6;
            font-size: 16px;
        }

        .player-info { flex-grow: 1; }
        
        .trophy-label {
            font-size: 12px;
            color: #95a5a6;
            display: block;
            margin-bottom: 2px;
        }

        .player-name {
            font-weight: bold;
            font-size: 17px;
        }

        .player-score {
            font-weight: bold;
            color: #f39c12;
            font-size: 18px;
            text-align: right;
        }

        /* 注意書きエリア */
        .notes {
            margin-top: 40px;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            border-left: 4px solid #bdc3c7;
            font-size: 13px;
            color: #666;
            box-shadow: 0 2px 5px rgba(0,0,0,0.02);
        }

        .notes p { margin: 5px 0; }

        @media (max-width: 600px) {
            .btn { width: 100%; }
            .stat-box { min-width: 100%; }
            .player-score { font-size: 16px; }
        }
    </style>
</head>
<body>

<div id="header">
    <h1>Web Casino Lobby</h1>
</div>

<div id="main-content">
    
    <div class="btn-container">
        <a href="mypage.php" class="btn btn-entry">入場する</a>
        <a href="login_form.php" class="btn btn-login">ログイン</a>
        <a href="register_form.php" class="btn btn-regist">新規登録</a>
    </div>

    <?php
    ini_set('display_errors', 1);
    try {
        $pdo = new PDO('sqlite:user.db');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // 全プレイヤーの総資産を集計
        $stmt_sum = $pdo->query("SELECT SUM(never) as s_never, SUM(fpt) as s_fpt FROM t_user");
        $totals = $stmt_sum->fetch(PDO::FETCH_ASSOC);
    ?>

    <div class="total-stats">
        <div class="stat-box">
            <span class="stat-label">全プレイヤー総資産</span>
            <span class="stat-value val-never"><?php echo number_format($totals['s_never'] ?? 0); ?> N</span>
        </div>
        <div class="stat-box">
            <span class="stat-label">全プレイヤー総FPT</span>
            <span class="stat-value val-fpt"><?php echo number_format($totals['s_fpt'] ?? 0); ?> fpt</span>
        </div>
    </div>

    <div class="card">
        <h2>所持金ランキング TOP10</h2>
        <?php
        // 所持ネバー順にTOP10を取得
        $stmt = $pdo->query("SELECT * FROM t_user ORDER BY never DESC LIMIT 10");
        $rank = 0;
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $rank++;
        ?>
            <div class="ranking-item">
                <div class="rank-num"><?php echo $rank; ?>位</div>
                <div class="player-info">
                    <span class="trophy-label">《<?php echo $row['set_trophy']; ?>》</span>
                    <div class="player-name">
                        <span class="<?php echo htmlspecialchars($row['name_span']); ?>">
                            <?php echo htmlspecialchars($row['mcid']); ?>
                        </span>
                    </div>
                </div>
                <div class="player-score"><?php echo number_format($row['never']); ?> N</div>
            </div>
        <?php
        }
    } catch (PDOException $e) {
        echo "<div class='card'><p>データ読み込みエラーが発生しました。</p></div>";
    }
    ?>
    </div>

    <div class="notes">
        <p>※このサイトは、Neverland RPGのゲーム内通貨（ネバー）を使用したWebカジノです。実社会の金銭とは一切関係ありません。</p>
        <p>※不具合報告やお問い合わせは、Discordにてお願いします。</p>
    </div>
</div>

</body>
</html>