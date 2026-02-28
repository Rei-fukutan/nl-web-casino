<?php  
    session_start();   

    date_default_timezone_set('Asia/Tokyo');
    // 動作確認のためにエラー表示をONにしています
    ini_set('display_errors', 1);

    try {
        // データベース接続
        $pdo = new PDO('sqlite:user.db');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        die('DB Error: ' . $e->getMessage());
    }

    // パスワードの一致確認
    if ($_POST["password"] === $_POST["password_check"]) {
        
        try {
            // トランザクション開始
            $pdo->beginTransaction();

            $ts = date("Y/m/d H:i:s");
            $ip = $_SERVER["REMOTE_ADDR"];
            $mcid = $_POST["mcid"];
            // ハッシュ化せず、そのまま保存
            $password = $_POST["password"];
            $session = session_id();

            // プリペアドステートメントで安全に保存
            $sql_user = "INSERT INTO t_user(ts, ip, mcid, password, session) VALUES (?, ?, ?, ?, ?)";
            $stmt_user = $pdo->prepare($sql_user);
            $stmt_user->execute([$ts, $ip, $mcid, $password, $session]);

            // 関連テーブルのリスト
            $tables = [
                't_trophy', 't_permission', 't_slot', 't_slot_t', 't_slot_o', 't_slot_v', 
                't_roar', 't_roar_t', 't_roar_o', 't_roar_v', 't_namespan', 't_curse', 
                't_curse_t', 't_curse_o', 't_curse_v'
            ];

            // 各テーブルにレコードを作成
            foreach ($tables as $table) {
                $sql_extra = "INSERT INTO $table (mcid) VALUES (?)";
                $stmt_extra = $pdo->prepare($sql_extra);
                $stmt_extra->execute([$mcid]);
            }

            // すべて成功したら保存
            $pdo->commit();
               
            $url = 'mypage.php?session='.$session;
            header('Location: '.$url);
            exit();

        } catch (Exception $e) {
            // 失敗したらロールバック
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            die("登録処理に失敗しました: " . $e->getMessage());
        }

    } else {
        echo "パスワードが一致しません。<br>5秒後に登録画面に戻ります。";
        echo '<meta http-equiv="refresh" content="5; url=register_form.php">';
        exit();
    }
?>