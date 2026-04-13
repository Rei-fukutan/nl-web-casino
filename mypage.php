<?php
session_start();
ini_set( 'display_errors', 1 ); 
date_default_timezone_set('Asia/Tokyo');

// ログインしていない場合は弾く
if (!isset($_SESSION['login_mcid'])) {
    header("Location: login_form.php");
    exit();
}

try {     
    $pdo = new PDO('sqlite:user.db');
} catch (PDOException $e) {
    die ('DB Error');
}   

// ====================================================
// ★ 全台共通の設定自動更新システムをここで呼び出す ★
// ====================================================
include_once 'function/update_settings.php';

$mcid_session = $_SESSION['login_mcid'];
$current_session = session_id(); 

$sql = "SELECT * FROM t_user WHERE mcid = :mcid";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':mcid', $mcid_session);
$stmt->execute(); 
$row = $stmt->fetch();

// ユーザーがDBに見つからない場合
if (!$row) {
    $_SESSION = array();
    session_destroy();
    header("Location: login_form.php");
    exit();
}

// 重複ログインのチェックと修復ロジック
if ($row['session'] !== $current_session) {
    echo htmlspecialchars($row['mcid']) . " さん、重複したセッションを検出しました。<br>";
    echo "修復しますので再ログインをお願い致します。<br>自動で画面が切り替わります。";
    
    $_SESSION = array();
    session_destroy();
    if (isset($_COOKIE["PHPSESSID"])) {
        setcookie("PHPSESSID", '', time() - 1800, '/');
    }

    session_start();   
    $new_session = session_id();

    $sql_update = "UPDATE t_user SET session = :session WHERE mcid = :mcid";
    $update = $pdo->prepare($sql_update);
    $update->bindValue(':session', $new_session);
    $update->bindValue(':mcid', $row['mcid']);
    $update->execute();

    echo '<meta http-equiv="refresh" content="3; url=login_form.php">';
    exit();
}

// 表示用データの準備
$mcid = htmlspecialchars($row['mcid']);  
$password = htmlspecialchars($row['password']);  
$never = htmlspecialchars($row['never']); 
$fpt = htmlspecialchars($row['fpt']); 
$set_trophy = $row['set_trophy']; // エスケープしない
$vippt = htmlspecialchars($row['vippt']); 
$name_span = htmlspecialchars($row['name_span']); 
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>マイページ - Webカジノ</title>
    <link rel="stylesheet" href="css/style.css">
    
    <style>
        :root {
            --primary: #4a90e2;
            --primary-hover: #357abd;
            --danger: #e74c3c;
            --danger-hover: #c0392b;
            --success: #2ecc71;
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
            line-height: 1.6;
        }

        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 0 15px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .page-header h1 {
            font-size: 28px;
            margin: 0;
            color: #2c3e50;
        }

        .card {
            background-color: var(--card-bg);
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            padding: 25px;
            margin-bottom: 25px;
            border: 1px solid var(--border-color);
        }

        .card h2 {
            font-size: 20px;
            margin-top: 0;
            margin-bottom: 15px;
            border-bottom: 2px solid var(--bg-color);
            padding-bottom: 10px;
            color: #2c3e50;
        }

        .card h3 {
            font-size: 18px;
            margin-top: 0;
            color: #34495e;
        }

        /* ユーザーステータス */
        .status-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .status-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
        }

        .status-item span {
            display: block;
            font-size: 14px;
            color: var(--text-muted);
            margin-bottom: 5px;
        }

        .status-item strong {
            font-size: 22px;
        }

        .text-gold { color: #d4af37; }
        .text-red { color: #e74c3c; }
        .text-purple { color: #8e44ad; }

        /* ボタンとリンク */
        .btn {
            display: inline-block;
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 15px;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: background-color 0.2s;
            font-weight: bold;
            box-sizing: border-box;
        }

        .btn:hover { background-color: var(--primary-hover); }
        .btn-danger { background-color: var(--danger); }
        .btn-danger:hover { background-color: var(--danger-hover); }
        .btn-outline {
            background-color: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
        }
        .btn-outline:hover {
            background-color: var(--primary);
            color: white;
        }
        .btn-sm { padding: 6px 12px; font-size: 13px; }

        .action-links {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        /* フォーム */
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 16px;
        }

        .form-control:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 5px rgba(74, 144, 226, 0.3);
        }

        /* テーブル */
        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            white-space: nowrap;
        }

        table th, table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        table th {
            background-color: #f8f9fa;
            color: #2c3e50;
            font-weight: bold;
        }

        table tr:last-child td { border-bottom: none; }

        /* ゲームグリッド */
        .game-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 20px;
        }

        .game-card {
            background: #f8f9fa;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .game-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }

        .game-card h3 {
            margin-top: 0;
            margin-bottom: 10px;
            font-size: 18px;
        }

        .game-card p {
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 15px;
            min-height: 40px;
        }

        .game-card .btn { 
            width: 100%; 
            margin-bottom: 8px; 
            display: block; /* inline-blockからblockに変更して確実に縦に並べる */
        }
        
        /* ユーティリティ */
        .text-muted { color: var(--text-muted); font-size: 12px; }
        .mt-3 { margin-top: 15px; }
        .mb-0 { margin-bottom: 0; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        
        <div class="page-header">
            <h1>Webカジノ マイページ</h1>
            <div>
                <form action="mypage.php" method="POST" style="display:inline;">
                    <button type="submit" class="btn btn-outline">更新</button>
                </form>
                <a href="index.php" class="btn btn-outline" style="margin-left:10px;">トップへ</a>
            </div>
        </div>

        <div class="card">
            <h3 class="mb-0">《<?php echo $set_trophy; ?>》 <span class="<?php echo $name_span; ?>"><?php echo $mcid; ?></span></h3>
            <hr style="border:0; border-top:1px solid #eee; margin:15px 0;">
            
            <div class="status-grid">
                <div class="status-item">
                    <span>所持ネバー</span>
                    <strong class="text-gold"><?php echo number_format($never); ?> N</strong>
                </div>
                <div class="status-item">
                    <span>所持fpt</span>
                    <strong class="text-red"><?php echo number_format($fpt); ?> pt</strong>
                </div>
                <div class="status-item">
                    <span>所持VIPpt</span>
                    <strong class="text-purple"><?php echo number_format($vippt); ?> pt</strong>
                </div>
            </div>

            <div class="action-links">
                <a class="btn btn-outline btn-sm" href="option/namespan_select.php">名前色変更</a>
                <a class="btn btn-outline btn-sm" href="trophy/trophy_select.php">称号変更</a>
                <a class="btn btn-outline btn-sm" href="trophy/trophy_shop.php">称号SHOP</a>
                <a class="btn btn-outline btn-sm" href="fpt_shop/shop_top.php">fpt SHOP</a>
                <a class="btn btn-outline btn-sm" href="vip_shop/vip_shop.php">VIP SHOP</a>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
            
            <div class="card">
                <h2>入金申請</h2>
                <p class="text-muted">Neverland RPG ➔ Webカジノ<br>
                申請後、ゲーム内で<span style="color:#e84393;">fukutan</span>に送金してください。<br>※100,000単位</p>
                <form method="POST" action="never_pay.php">
                    <div class="form-group">
                        <input type="number" class="form-control" min="100000" max="10000000000" step="100000" name="value" required placeholder="入金金額 (例: 100000)">
                    </div>
                    <input type="hidden" name="mcid" value="<?php echo $mcid; ?>">
                    <input type="hidden" name="division" value="入金">
                    <button type="submit" class="btn" style="width:100%;">申請する</button>
                </form>
            </div>

            <div class="card">
                <h2>出金申請</h2>
                <p class="text-muted">Webカジノ ➔ Neverland RPG<br>
                手作業のため反映にお時間をいただきます。<br>※100,000単位</p>
                <form method="POST" action="never_pay.php">
                    <div class="form-group">
                        <input type="number" class="form-control" min="100000" max="10000000000" step="100000" name="value" required placeholder="出金金額 (例: 100000)">
                    </div>
                    <input type="hidden" name="mcid" value="<?php echo $mcid; ?>">
                    <input type="hidden" name="division" value="出金">
                    <button type="submit" class="btn btn-danger" style="width:100%;">申請する</button>
                </form>
            </div>

            <div class="card">
                <h2>ネバー譲渡</h2>
                <p class="text-muted">Webカジノ(自分) ➔ Webカジノ(相手)<br>
                別プレイヤーにネバーを送金します。<br>※100,000単位</p>
                <form method="POST" action="never_take.php">
                    <div class="form-group">
                        <input type="text" class="form-control" name="partner" required placeholder="送金相手のMCID">
                    </div>
                    <div class="form-group">
                        <input type="number" class="form-control" min="100000" max="10000000000" step="100000" name="value" required placeholder="送金金額 (例: 100000)">
                    </div>
                    <input type="hidden" name="mcid" value="<?php echo $mcid; ?>">
                    <button type="submit" class="btn" style="width:100%; background-color:#9b59b6;">送金する</button>
                </form>
            </div>
        </div>

        <div class="card">
            <h2>ユーザー検索</h2>
            <p class="text-muted">送金相手のMCIDがうろ覚えの際にご利用ください。</p>
            <form action="mypage.php" method="POST" style="display:flex; gap:10px;">
                <input type="text" class="form-control" name="partner" required placeholder="検索したいMCID" style="margin-bottom:0;">
                <button type="submit" class="btn" style="white-space:nowrap;">検索</button>
            </form>

            <?php
            if(isset($_POST['partner'])){
                echo "<div style='margin-top:20px; padding:15px; background:#f8f9fa; border-radius:8px;'>";
                echo "<h4 style='margin-top:0; color:var(--primary);'>検索結果: ".htmlspecialchars($_POST['partner'])."</h4>";
                $percent_check = 0;
                $id = 0;

                $sql = "SELECT * FROM t_user";
                $all = $pdo->prepare($sql);
                $all->execute(); 
                while ($row = $all->fetch()) {
                    $id_check = htmlspecialchars($row['id']);
                    $mcid_check = htmlspecialchars($row['mcid']);

                    similar_text($_POST['partner'], $mcid_check, $percent);
                    if($percent > $percent_check) {
                        $percent_check = $percent;
                        $id = $id_check;
                    }
                }

                if($id > 0) {
                    $sql = "SELECT * FROM t_user WHERE id = :id";
                    $all = $pdo->prepare($sql);
                    $all->bindValue(':id', $id);
                    $all->execute(); 
            
                    while ($row = $all->fetch()) {
                        $partner_mcid = htmlspecialchars($row['mcid']);
                    }
                    echo "<p style='color:var(--danger); font-weight:bold;'>最も類似性の高いMCID : [ {$partner_mcid} ]</p>";
                }
                
                echo "<p class='text-muted mb-0'>その他の類似性が高いMCID:</p><ul style='margin-top:5px; padding-left:20px;'>";
                $sql = "SELECT * FROM t_user";
                $all = $pdo->prepare($sql);
                $all->execute(); 
                while ($row = $all->fetch()) {
                    $mcid_check = htmlspecialchars($row['mcid']);
                    similar_text($_POST['partner'], $mcid_check, $percent);
                    if($percent > 40) {
                        echo "<li>{$mcid_check}</li>";
                    }
                }
                echo "</ul></div>";
            }
            ?>
        </div>

        <div class="card">
            <h2>未完了の入出金・未返済データ</h2>
            <p class="text-muted">※貸金受理はPremium権限保有者限定機能です。</p>
            
            <div class="table-responsive">
                <table>  
                    <tr>
                        <th>ID</th>
                        <th>金額</th>
                        <th>種別/状態</th>
                        <th>申請時刻</th>
                        <th>アクション</th>
                    </tr>
                
                <?php
                    $sql = "SELECT * FROM t_pay WHERE mcid = :mcid ORDER BY id DESC";
                    $all = $pdo->prepare($sql);
                    $all->bindValue(':mcid', $mcid);
                    $all->execute();

                    $has_record = false;
                    while ($row = $all->fetch()) 
                    {
                        $pid = htmlspecialchars($row['id']);
                        $pvalue = htmlspecialchars($row['value']);
                        $pts = htmlspecialchars($row['ts']);
                        $pinfo = htmlspecialchars($row['info']);
                        $pdiv = htmlspecialchars($row['division']);

                        // 0:未完了, 3:貸金中
                        if($pinfo == 0 || $pinfo == 3)
                        {
                            $has_record = true;
                            echo "<tr>";
                            echo "<td>#{$pid}</td>";
                            echo "<td>".number_format($pvalue)." N</td>";
                            
                            // 状態表示
                            echo "<td>";
                            if($pinfo == 3) {
                                echo "<span style='color:#f39c12; font-weight:bold;'>貸金未返済</span>";
                            } else {
                                if($pdiv == "入金") echo "<span style='color:var(--success); font-weight:bold;'>入金待</span>";
                                else if($pdiv == "出金") echo "<span style='color:var(--danger); font-weight:bold;'>出金待</span>";
                                else echo "Error";
                            }
                            echo "</td>";
                            
                            echo "<td>{$pts}</td>";
                            
                            // アクションボタン
                            echo "<td style='display:flex; gap:5px;'>";
                            if($pinfo == 0) {
                                // キャンセルボタン
                                echo "<form action='pay_cancel.php' method='POST' style='margin:0;'>";
                                echo "<input type='hidden' name='id' value='{$pid}'>";
                                echo "<input type='hidden' name='session' value='{$current_session}'>"; // 既存システム維持用
                                echo "<button type='submit' class='btn btn-danger btn-sm'>取消</button>";
                                echo "</form>";
                                
                                // 受理ボタン(入金のみ)
                                if($pdiv == "入金") {
                                    echo "<form action='payment_accept.php' method='POST' style='margin:0;'>";
                                    echo "<input type='hidden' name='id' value='{$pid}'>";
                                    echo "<input type='hidden' name='session' value='{$current_session}'>";
                                    echo "<button type='submit' class='btn btn-outline btn-sm'>貸金</button>";
                                    echo "</form>";
                                }
                            } else if ($pinfo == 3) {
                                // 返済ボタン
                                echo "<form action='repayment.php' method='POST' style='margin:0;'>";
                                echo "<input type='hidden' name='id' value='{$pid}'>";
                                echo "<input type='hidden' name='session' value='{$current_session}'>";
                                echo "<button type='submit' class='btn btn-sm' style='background-color:#f39c12;'>返済する</button>";
                                echo "</form>";
                            }
                            echo "</td></tr>";
                        }
                    }
                    if(!$has_record) {
                        echo "<tr><td colspan='5' class='text-center text-muted'>現在、未処理のデータはありません。</td></tr>";
                    }
                    ?>
                </table>
            </div>
        </div>

        <h2 style="color:#2c3e50; margin: 40px 0 20px; border-left: 5px solid var(--primary); padding-left: 10px;">遊べるゲーム</h2>
        
        <div class="game-grid">
            <div class="game-card">
                <h3 style="color:#c0392b;">🎰 スロット[Re]</h3>
                <p>定番ギャンブル！ボーナス連チャンで大金獲得を目指そう！</p>
                <a href="slot_re/slot_top.php" class="btn">遊ぶ (1倍)</a>
                <a href="slot_re/slot_top_t.php" class="btn btn-outline">改 (4倍)</a>
                <a href="slot_re/slot_top_o.php" class="btn btn-outline" style="color:#e74c3c; border-color:#e74c3c;">絶 (10倍)</a>
            </div>

            <div class="game-card">
                <h3 style="color:#8e44ad;">👿 スロット[Curse]</h3>
                <p>Curse RUSHで上乗せしまくれ！CZPを貯めて大チャンス！</p>
                <a href="slot_curse/slot_top.php" class="btn" style="background-color:#8e44ad;">遊ぶ (1倍)</a>
                <a href="slot_curse/slot_top_t.php" class="btn btn-outline" style="color:#8e44ad; border-color:#8e44ad;">改 (4倍)</a>
                <a href="slot_curse/slot_top_o.php" class="btn btn-outline" style="color:#e74c3c; border-color:#e74c3c;">絶 (10倍)</a>
            </div>

            <div class="game-card">
                <h3 style="color:#2980b9;">🎱 チャンパチ[ロアー]</h3>
                <p>パチンコ風！安定スペックからRUSH獲得で爆連を目指せ！</p>
                <a href="pachi_roar/roar_top.php" class="btn" style="background-color:#2980b9;">遊ぶ (1倍)</a>
                <!-- <a href="pachi_roar/roar_top_t.php" class="btn btn-outline" style="color:#2980b9; border-color:#2980b9;">改 (4倍)</a>
                <a href="pachi_roar/roar_top_o.php" class="btn btn-outline" style="color:#e74c3c; border-color:#e74c3c;">絶 (10倍)</a> -->
            </div>

            <div class="game-card">
                <h3 style="color:#f39c12;">💎 JPガチャ</h3>
                <p>確率は低いが恩恵は絶大！ハマり回数で賞金が大きく変動！</p>
                <a href="jpgt/jpgt_top.php" class="btn" style="background-color:#f39c12;">遊ぶ (1倍)</a>
                <a href="jpgt/jpgt_top_o.php" class="btn btn-outline" style="color:#e74c3c; border-color:#e74c3c;">絶 (10倍)</a>
            </div>

            <!-- <div class="game-card">
                <h3 style="color:#16a085;">🎟 その他ゲーム</h3>
                <p>宝くじ、大会予想、シンプルガチャなど盛りだくさん！</p>
                <a href="lottery/lottery_top.php" class="btn" style="background-color:#16a085;">宝くじ</a>
                <a href="bet/bet_top.php" class="btn" style="background-color:#34495e;">BETゲーム</a>
                <a href="gatya/gatya_top.php" class="btn" style="background-color:#27ae60;">シンプルガチャ</a>
            </div> -->
        </div>

        <div class="text-center" style="margin: 40px 0;">
            <a href="index.php" class="btn btn-outline">トップページへ戻る</a>
        </div>

    </div>
</body>
</html>