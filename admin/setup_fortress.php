<?php
// スロット [Fortress] 初期セットアップスクリプト
header('Content-Type: text/html; charset=UTF-8');
ini_set('display_errors', 1);

// データベース接続
try {
    $pdo = new PDO('sqlite:../user.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('DB接続エラー: ' . $e->getMessage());
}

try {
    // 1. ゲーム状態管理テーブル (t_fortress) の作成
    $sql_table = "CREATE TABLE IF NOT EXISTS t_fortress (
        mcid TEXT PRIMARY KEY,
        situation INTEGER DEFAULT 0,    -- 0:通常, 1:朱CZ, 2:翠CZ, 3:蒼CZ, 4:ST, 5:アタック, 7:発展
        count INTEGER DEFAULT 0,        -- STやCZの残りG数
        role TEXT DEFAULT 'None',       -- 直近の成立役
        get INTEGER DEFAULT 0,          -- ST中の累計獲得ネバー（昇格判定用）
        pt_red INTEGER DEFAULT 0,       -- 朱玉ポイント (0-100)
        pt_green INTEGER DEFAULT 0,     -- 翠玉ポイント (0-100)
        pt_blue INTEGER DEFAULT 0,      -- 蒼玉ポイント (0-100)
        lamp_red INTEGER DEFAULT 0,     -- 朱高確 (0:OFF, 1:点灯, 2:点滅)
        lamp_green INTEGER DEFAULT 0,   -- 翠高確 (0:OFF, 1:点灯, 2:点滅)
        lamp_blue INTEGER DEFAULT 0,    -- 蒼高確 (0:OFF, 1:点灯, 2:点滅)
        attack_g INTEGER DEFAULT 0,     -- アタック残りG数 (4 or 6)
        bonus_get INTEGER DEFAULT 0,    -- 今回のボーナスで放出するネバー総額
        cz_state INTEGER DEFAULT 0      -- CZ状態
    )";
    $pdo->exec($sql_table);
    echo "・テーブル t_fortress を作成/確認しました。<br>";

    // 2. 設定管理テーブル (t_setting) に新ゲームを追加
    // すでに t_setting がある前提ですが、念のためチェックして追加します
    $stmt = $pdo->prepare("SELECT * FROM t_setting WHERE name = 'fortress'");
    $stmt->execute();
    if (!$stmt->fetch()) {
        $pdo->exec("INSERT INTO t_setting (name, setting) VALUES ('fortress', 1)");
        echo "・設定テーブルに 'fortress' を追加しました（初期設定1）。<br>";
    } else {
        echo "・設定 'fortress' は既に存在します。<br>";
    }

    // 3. 全機種共通設定更新システム (update_settings.php) 用の登録確認
    // 以前作成した update_settings.php の $games 配列に 'fortress' を加えるのを忘れないでください！
    
    echo "<br><strong style='color:green;'>セットアップが正常に完了しました！</strong><br>";
    echo "このファイルは不要になったらサーバーから削除してください。";

} catch (Exception $e) {
    die('<strong style="color:red;">エラーが発生しました:</strong> ' . $e->getMessage());
}
?>