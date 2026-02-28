<?php
session_start();

// 関数ファイルを読み込む
include '../function/function.php';

ini_set('display_errors', 1);
date_default_timezone_set('Asia/Tokyo');

// 1. ログインチェック
if (!isset($_SESSION['login_mcid'])) {
    header('Location: ../login_form.php');
    exit();
}

try {
    $pdo = new PDO('sqlite:../user.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('DB Error');
}

// 2. データの受け取り
$mcid = $_SESSION['login_mcid']; // POSTではなくセッションから取得してなりすまし防止
$posted_trophy_html = $_POST["trophy"] ?? ''; // 選択された称号のHTMLタグ

// 3. 所有可能な称号の定義リスト (trophy_select.php と全く同じものを定義)
$available_trophies = [
    'trophy_100000' => '新人',
    'trophy_100001' => '<font color="#ff44ff">Idea Suppoter</font>',
    'trophy_100002' => '<font color="#22ff22">先行プレイヤー</font>',
    'trophy_200000' => 'ギャンブラー',
    'trophy_300000' => '<span class="cold"><b>S JP</b></span>',
    'trophy_300001' => '<span class="hot"><b>L JP</b></span>',
    'trophy_300002' => '<span class="gold"><b>JPの支配者</b></span>',
    'trophy_400000' => '<span class="gold"><b>一等星</b></span>',
    'trophy_500000' => '<span class="purple"><b>Void</b></span>',
    'trophy_500004' => '<span class="purple"><b>Out Void</b></span>',
    'trophy_500001' => '<span class="metal_purple"><b>True Void</b></span>',
    'trophy_500002' => '<span class="metal_darkpurple"><b>我に従え</b></span>',
    'trophy_500005' => '<span class="metal_darkpurple"><b>オレンジ君</b></span>',
    'trophy_500003' => '<span class="gaming_font">絶対遵守</span>',
    'trophy_600000' => '<span class="roar">逃げちゃダメだ</span>',
    'trophy_600002' => '<span class="roar">あんたバカァ？</span>',
    'trophy_600001' => '<span class="gaming_font">未来への咆哮</span>',
    'trophy_700000' => '<span class="gold"><b>50億円欲しい！</b></span>',
    'trophy_700001' => '<span class="metal_purple">マナサプライヤー</span>',
    'trophy_700002' => '<span class="metal_red">一石三鳥</span>',
    'trophy_800000' => '<font color="#BE3232">FPT</font>',
    'trophy_900000' => '<span class="rainbowanimation"><b>Administrator</b></span>',
    'trophy_900001' => '<span class="vip"><b>VIP</b></span>',
    'trophy_900002' => '<span class="gold"><b>Premium</b></span>',
    'trophy_900003' => '<span class="gaming_font"><b>諭吉の一撃</b></span>'
];

try {
    // 4. セキュリティチェック（バリデーション）
    $target_column = '';
    
    // POSTされたHTMLタグが、システムのリストに存在するかチェック（ホワイトリスト方式）
    foreach ($available_trophies as $column => $html) {
        if ($posted_trophy_html === $html) {
            $target_column = $column; // どの称号ID（trophy_XXXXX）に該当するかを特定
            break;
        }
    }

    // もしリストにない不正な文字列（悪意のあるスクリプト等）が送られてきたら弾く
    if ($target_column === '') {
        die('不正なデータが送信されました。');
    }

    // 5. 権限チェック
    // そのユーザーが本当にその称号を所有（解放）しているか（値が1か）を確認
    $stmt_check = $pdo->prepare("SELECT * FROM t_trophy WHERE mcid = ?");
    $stmt_check->execute([$mcid]);
    $trophies = $stmt_check->fetch();

    if (!$trophies || $trophies[$target_column] != 1) {
        die('指定された称号を所有していません。');
    }

    // 6. 安全が確認されたら名前色の更新
    $sql = "UPDATE t_user SET set_trophy = :trophy WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':trophy', $posted_trophy_html);
    $all->bindValue(':mcid', $mcid);
    $all->execute();

    // 7. セッション情報の更新（修正した function.php の関数を使用）
    sessionUpdate($mcid, $pdo);

    // 8. マイページへ戻る（URLから ?session=... を削除）
    header('Location: ../mypage.php');
    exit();

} catch (Exception $e) {
    die('更新処理中にエラーが発生しました。');
}
?>