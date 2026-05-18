<?php
// 全台共通：設定自動更新システム（3時間ごと）
date_default_timezone_set('Asia/Tokyo');

if (isset($pdo)) {
    // 現在の時刻から「直近の更新ブロック（2時間毎）」の基準時間を計算
    $h = floor(date('H') / 2) * 2;
    $current_block_time = strtotime(date("Y-m-d " . sprintf("%02d", $h) . ":00:00"));

    try {
        // グローバルな最終更新時刻を取得
        $stmt_check = $pdo->query("SELECT setting FROM t_setting WHERE name = 'global_last_update'");
        $row = $stmt_check->fetch();
        $last_update_time = $row ? (int)$row['setting'] : 0;

        // もしDBの更新時刻が、現在のブロック基準時刻より古ければ「更新タイミング」
        if ($last_update_time < $current_block_time) {
            
            // 安全のため専用のトランザクションを開始（同時アクセス時の重複実行を防ぐ）
            $pdo->beginTransaction();
            
            // トランザクション内でもう一度確認
            $stmt_check = $pdo->query("SELECT setting FROM t_setting WHERE name = 'global_last_update'");
            $row = $stmt_check->fetch();
            $last_update_time = $row ? (int)$row['setting'] : 0;

            if ($last_update_time < $current_block_time) {
                // ============================================
                // ★ ここにカジノ内の全ゲーム名を登録 ★
                // ============================================
                $games = ['re','re_t','re_o','curse','curse_t','curse_o','roar','roar_t','roar_o','fortress']; 
                
                foreach ($games as $game_name) {
                    // ご指定の確率で設定を抽選
                    $r = random_int(1, 100);
                    if ($r <= 25) $new_setting = 1;       // 25% (1〜25)
                    elseif ($r <= 50) $new_setting = 2;   // 25% (26〜50)
                    elseif ($r <= 70) $new_setting = 3;   // 20% (51〜70)
                    elseif ($r <= 80) $new_setting = 4;   // 10% (71〜80)
                    elseif ($r <= 90) $new_setting = 5;   // 10% (81〜90)
                    elseif ($r <= 99) $new_setting = 6;   // 9%  (91〜99)
                    else $new_setting = 7;                // 1%  (100)

                    // 各ゲームの設定をDBに上書き（存在しなければ作成）
                    $stmt_game = $pdo->prepare("SELECT setting FROM t_setting WHERE name = :name");
                    $stmt_game->execute([':name' => $game_name]);
                    if ($stmt_game->fetch()) {
                        $pdo->prepare("UPDATE t_setting SET setting = :set WHERE name = :name")->execute([':set' => $new_setting, ':name' => $game_name]);
                    } else {
                        $pdo->prepare("INSERT INTO t_setting (name, setting) VALUES (:name, :set)")->execute([':name' => $game_name, ':set' => $new_setting]);
                    }
                }

                // 最後に全体の更新時刻をDBに記録
                if ($row) {
                    $pdo->prepare("UPDATE t_setting SET setting = :time WHERE name = 'global_last_update'")->execute([':time' => $current_block_time]);
                } else {
                    $pdo->prepare("INSERT INTO t_setting (name, setting) VALUES ('global_last_update', :time)")->execute([':time' => $current_block_time]);
                }
            }
            
            $pdo->commit();
        }
    } catch (Exception $e) {
        // 設定更新中にエラーが起きてもゲーム進行を止めないように握りつぶす
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
    }
}
?>