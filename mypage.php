<?php
    ini_set( 'display_errors', 1 ); 

    try
    {     
        $pdo = new PDO('sqlite:user.db');
    }
    catch (PDOException $e)
    {
        die ('DB Error');
    }   

    $count = 0;

    if(isset($_POST["mcid"]))
    {
        $mcid = $_POST["mcid"];
        $post_password = $_POST["password"]; 

        //ログイン確認 mcidとパスワードの一致を確認
        $sql = "SELECT COUNT(mcid = '$mcid' AND password = '$post_password' OR NULL) FROM t_user";
        $all = $pdo->query($sql);
        $count = $all->fetchColumn();

        $sql = "SELECT * FROM t_user WHERE mcid = :mcid AND password = :post_password";
        $all = $pdo->prepare($sql);
        $all->bindValue(':mcid', "$mcid");
        $all->bindValue(':post_password', "$post_password");
        $all->execute(); 

        while ($row = $all->fetch()) {
            $mcid= htmlspecialchars($row['mcid']);  
            $password= htmlspecialchars($row['password']);  
            $never= htmlspecialchars($row['never']); 
            $fpt= htmlspecialchars($row['fpt']); 
            $set_trophy= $row['set_trophy']; 
            $session= htmlspecialchars($row['session']); 
            $vippt= htmlspecialchars($row['vippt']); 
            $name_span= htmlspecialchars($row['name_span']); 
        }   
    }

    else if (isset($_GET["session"]))
    {
        $session = $_GET["session"]; 

        $sql = "SELECT COUNT(session = '$session' OR NULL) FROM t_user";
        $all = $pdo->query($sql);
        $count = $all->fetchColumn();

        $sql = "SELECT * FROM t_user WHERE session = :session";
        $all = $pdo->prepare($sql);
        $all->bindValue(':session', "$session");
        $all->execute(); 

        while ($row = $all->fetch()) {
            $mcid= htmlspecialchars($row['mcid']);  
            $password= htmlspecialchars($row['password']);  
            $never= htmlspecialchars($row['never']); 
            $fpt= htmlspecialchars($row['fpt']); 
            $set_trophy= $row['set_trophy'];   
            $vippt= htmlspecialchars($row['vippt']); 
            $name_span= htmlspecialchars($row['name_span']); 
        }   
    }

    if($count == 1)
    {
        ?>

        <!DOCTYPE html>
        <html lang="ja">
            <head>
                <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
                <meta http-equiv="X-UA-Compatible" content="IE=edge">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <link rel="stylesheet" href="css/style.css">
                <title>マイページ</title>

                <style>
                body {
                    font-family: Arial, sans-serif;
                    background-color: #f0f0f0;
                }

                .wrapper {
                    max-width: 800px;
                    margin: 0 auto;
                    padding: 20px;
                    background-color: #ffffff;
                    border: 1px solid #ccc;
                }

                h1 {
                    font-size: 24px;
                    margin-bottom: 20px;
                }

                h2 {
                    font-size: 20px;
                    margin-bottom: 15px;
                }

                h3 {
                    font-size: 18px;
                    margin-bottom: 10px;
                }

                hr {
                    margin: 20px 0;
                    border: 0;
                    border-top: 1px solid #ccc;
                }

                input[type="submit"] {
                    background-color: #4CAF50;
                    color: white;
                    border: none;
                    padding: 10px 20px;
                    text-align: center;
                    text-decoration: none;
                    display: inline-block;
                    font-size: 16px;
                    margin: 10px 0;
                    cursor: pointer;
                }

                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-bottom: 20px;
                }

                table th, table td {
                    border: 1px solid #ccc;
                    padding: 8px;
                }

                a.link {
                    display: inline-block;
                    padding: 8px 16px;
                    background-color: #337ab7;
                    color: #fff;
                    text-decoration: none;
                    border-radius: 4px;
                    transition: background-color 0.3s ease;
                }

                a.link:hover {
                    background-color: #23527c;
                }
            </style>
            </head>
            <body>
                <div class="wrapper">
                    <h1>マイページ</h1>
                    <form action="mypage.php?session=<?php echo $session; ?>" method="POST">
                        <input type="submit" value="更新">
                    </form>
                    <hr>
                    <h3>《<?php echo $set_trophy; ?>》<span class="<?php echo $name_span; ?>"><?php echo $mcid; ?></span></h3>
                    <br><font color="#E6DC00"><b>所持ネバー : <?php echo number_format($never); ?> N</b></font>
                    <br><font color="#BE3232"><b>所持fpt : <?php echo number_format($fpt); ?> pt </b></font>
                    <br><font color="#5555BE"><b>所持VIPpt : <?php echo number_format($vippt); ?> pt </b></font>
                    <br>
                    <br><a class="link" href="option/namespan_select.php?session=<?php echo $session; ?>">名前色変更</a>
                    <br>
                    <br><a class="link" href="trophy/trophy_select.php?session=<?php echo $session; ?>">称号変更</a>
                    <br>
                    <br><a class="link" href="trophy/trophy_shop.php?session=<?php echo $session; ?>">称号SHOP</a>
                    <br>
                    <br><a class="link" href="fpt_shop/shop_top.php?session=<?php echo $session; ?>">fpt SHOP</a>
                    <br>
                    <br><a class="link" href="vip_shop/vip_shop.php?session=<?php echo $session; ?>">VIP SHOP</a>
                    <br>
                    <hr>
                    <h2>入金申請</h2>
                    <span class=rainbow><b>Neverland RPG  >>>  Webカジノ</b></span><br>
                    <p>入金申請を送信後、Neverland RPG内で<font color=#ff33ff>fukutan</font>に<br>
                    送金して頂ければサイト内に反映されます。<br>
                    送金の際は<font color=#ff5555>「Webに送金です。」</font>と一声頂けると非常に助かります。</p>

                    <form method="POST" action="never_pay.php">
                        <dl>
                        <dt><b>希望する入金額をご記入ください。 ※100,000の倍数のみ入金可能です。</b></dt>
                        <dd><input type="number" min="100000" max="10000000000" step="100000" name="value" required placeholder="入金金額"></dd>
                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid; ?>"></dd>
                        <dd><input type="hidden" name="division" value="入金"></dd>
                        </dl>
                        <p><input type="submit" value="申請"></p>
                    </form>
                    <hr>
                    <h2>出金申請</h2>
                    <span class=rainbow><b>Webカジノ  >>>  Neverland RPG</b></span><br>
                    <p>出金申請をすると、Webカジノ内のネバーをサーバー内に送ることができます。<br>
                    送金は全て手作業なので、しばらくお時間を頂く可能性があることをご了承ください。</p>

                    <form method="POST" action="never_pay.php">
                        <dl>
                        <dt><b>希望する出金額をご記入ください。 ※100,000の倍数のみ出金可能です。</b></dt>
                        <dd><input type="number" min="100000" max="10000000000" step="100000" name="value" required placeholder="出金金額"></dd>
                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid; ?>"></dd>
                        <dd><input type="hidden" name="division" value="出金"></dd>
                        </dl>
                        <p><input type="submit" value="申請"></p>
                    </form>
                    <hr>
                    <h2>ネバー譲渡</h2>
                    <span class=rainbow><b>Webカジノ(自分)  >>>  Webカジノ(相手)</b></span><br>
                    <p>自分の所持しているWebカジノ内のネバーを別プレイヤーに譲渡できます。<br>
                    送りたいプレイヤーのMCIDと送りたい金額を入力して下さい。</p>

                    <form method="POST" action="never_take.php">
                        <dl>
                        <dt><b>相手のMCIDを入力して下さい。</b></dt>
                        <dd><input type="text" name="partner" required placeholder="送金相手MCID"></dd>
                        <dt><b>希望する送金額をご記入ください。 ※100,000の倍数のみ送金可能です。</b></dt>
                        <dd><input type="number" min="100000" max="10000000000" step="100000" name="value" required placeholder="出金金額"></dd>
                        <dd><input type="hidden" name="mcid" value="<?php echo $mcid; ?>"></dd>
                        </dl>
                        <p><input type="submit" value="送金"></p>
                    </form>
                    <br>
                    <h3>ユーザー検索</h3>
                    <p>送りたいプレイヤーのMCIDが正確に分からない時はこちらをご利用ください。<br>
                    何となくMCIDを入力したらそれっぽい人を表示します。</p>
                    <form action="mypage.php?session=<?php echo $session; ?>" method="POST">
                        <dl>
                        <dt><b>検索したいMCIDを入力して下さい。</b></dt>
                        <dd><input type="text" name="partner" required placeholder="検索MCID"></dd>
                        </dl>
                        <p><input type="submit" value="検索"></p>
                    </form>

                    <?php
                    if(isset($_POST['partner'])){
                        echo "<h3><font color=\"#5555ff\">検索MCID : [".$_POST['partner']."]</font></h3><br>";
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
                            $all->bindValue(':id', "$id");
                            $all->execute(); 
                    
                            while ($row = $all->fetch()) {
                                $partner_mcid = htmlspecialchars($row['mcid']);
                            }
                    
                            echo "<h4><font color=\"#ff5555\">最も類似性の高いMCID : [".$partner_mcid."]</font></h4><br>";
                        }
                        echo "その他の類似性の高いMCID<br>";
                        $sql = "SELECT * FROM t_user";
                        $all = $pdo->prepare($sql);
                        $all->execute(); 
                        while ($row = $all->fetch()) {
                            $mcid_check = htmlspecialchars($row['mcid']);

                            similar_text($_POST['partner'], $mcid_check, $percent);
                            if($percent > 40) {
                                echo "・[".$mcid_check."]<br>";
                            }
                        }
                    }
                    ?>
                    <hr>
                    <h3>未完了の入金・出金申請</h3>
                    ※貸金受理はPremium権限保有者限定機能です。
                    <table border="1">  
                        <tr>
                            <th>申請ID</th>
                            <th>金額</th>
                            <th>入出</th>
                            <th>申請時刻</th>
                            <th>キャンセル</th>
                            <th></th>
                            <th>貸金受理</th>
                        </tr>
                    
                    <?php
                        $sql = "SELECT * FROM t_pay WHERE mcid = :mcid";
                        $all = $pdo->query($sql);
                        $all->bindValue(':mcid', $mcid);
                        $all->execute();

                        while ($row = $all->fetch()) 
                        {
                            $id= htmlspecialchars($row['id']);
                            $mcid= htmlspecialchars($row['mcid']);
                            $value= htmlspecialchars($row['value']);
                            $ts= htmlspecialchars($row['ts']);
                            $info= htmlspecialchars($row['info']);
                            $division= htmlspecialchars($row['division']);

                            if($info == 0)
                            {

                                ?>
                                <tr>
                                    <td><?php echo $id; ?></td>
                                    <td><?php echo number_format($value); ?> N</td>
                                
                                <?php
                                if($division == "入金")
                                {
                                    ?>

                                    <td><font color ="green">入金</font></td>
                                
                                    <?php
                                }
                                else if($division == "出金")
                                {
                                    ?>

                                    <td><font color ="red">出金</font></td>
                                
                                    <?php
                                }
                                else
                                {
                                    ?>

                                    <td><font color ="black">Error</font></td>
                                
                                    <?php
                                }
                                ?>
                                <td><?php echo $ts; ?></td>
                                <form action="pay_cancel.php" method="POST">
                                    <dd><input type="hidden" name="id" value="<?php echo $id ?>"></dd>
                                    <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                    <dd><input type="hidden" name="password" value="<?php echo $password ?>"></dd>
                                    <dd><input type="hidden" name="info" value="2"></dd>
                                    <dd><input type="hidden" name="session" value="<?php echo $session ?>"></dd>
                                    <dd><input type="hidden" name="value" value="<?php echo $value ?>"></dd>
                                    <dd><input type="hidden" name="division" value="<?php echo $division ?>"></dd>
                                    <td><input type="submit" name="pay_cancel" value="申請取消"></td>
                                </form>
                                <td></td>
                                <?php
                                if($division == "入金")
                                {
                                ?>
                                <form action="payment_accept.php" method="POST">
                                    <dd><input type="hidden" name="id" value="<?php echo $id ?>"></dd>
                                    <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                    <dd><input type="hidden" name="password" value="<?php echo $password ?>"></dd>
                                    <dd><input type="hidden" name="info" value="2"></dd>
                                    <dd><input type="hidden" name="session" value="<?php echo $session ?>"></dd>
                                    <dd><input type="hidden" name="value" value="<?php echo $value ?>"></dd>
                                    <dd><input type="hidden" name="division" value="<?php echo $division ?>"></dd>
                                    <td><input type="submit" value="貸金受理"></td>
                                </form>
                                <?php
                                }
                                else if($division == "出金")
                                {
                                    ?>

                                    <td></td>
                                
                                    <?php
                                }
                                ?>
                                </tr>
                                

                                <?php
                            }
                        }

                        ?>
                        </table>
                    <br>
                    <hr>
                    <h3>未返済の貸金申請</h3>
                    <table border="1">  
                        <tr>
                            <th>申請ID</th>
                            <th>金額</th>
                            <th>申請時刻</th>
                            <th>Web内返済</th>
                        </tr>
                    
                    <?php
                        $sql = "SELECT * FROM t_pay WHERE mcid = :mcid";
                        $all = $pdo->query($sql);
                        $all->bindValue(':mcid', $mcid);
                        $all->execute();

                        while ($row = $all->fetch()) 
                        {
                            $id= htmlspecialchars($row['id']);
                            $mcid= htmlspecialchars($row['mcid']);
                            $value= htmlspecialchars($row['value']);
                            $ts= htmlspecialchars($row['ts']);
                            $info= htmlspecialchars($row['info']);
                            $division= htmlspecialchars($row['division']);

                            if($info == 3)
                            {

                                ?>
                                <tr>
                                    <td><?php echo $id; ?></td>
                                    <td><?php echo number_format($value); ?> N</td>
                                <td><?php echo $ts; ?></td>
                                <form action="repayment.php" method="POST">
                                    <dd><input type="hidden" name="id" value="<?php echo $id ?>"></dd>
                                    <dd><input type="hidden" name="mcid" value="<?php echo $mcid ?>"></dd>
                                    <dd><input type="hidden" name="password" value="<?php echo $password ?>"></dd>
                                    <dd><input type="hidden" name="info" value="2"></dd>
                                    <dd><input type="hidden" name="session" value="<?php echo $session ?>"></dd>
                                    <dd><input type="hidden" name="value" value="<?php echo $value ?>"></dd>
                                    <dd><input type="hidden" name="division" value="<?php echo $division ?>"></dd>
                                    <td><input type="submit" name="pay_cancel" value="返済"></td>
                                </form>
                                </tr>
                                
                                

                                <?php
                            }
                        }

                        ?>
                        </table>
                    <br>
                    <hr>
                    <hr>
                    <h2><span class="gold">JPガチャ</span></h2>
                    <p>当選させた誰か一人が夢を見る。<br>
                    当選確率が低い代わりに当てた時の恩恵が大きいガチャです。<br>
                    また、当選するまでの「ハマり回数」に応じて賞金の額が大きく変動する為、<br>
                    定期的なチェックは必須！</p>
                    
                    <a class="link" href="jpgt/jpgt_top.php?session=<?php echo $session; ?>">JPガチャページへ</a><font color=#777777> ※1倍レート</font><br><br>
                    <a class="link" href="jpgt/jpgt_top_o.php?session=<?php echo $session; ?>">JPガチャ[絶]ページへ</a><font color=#777777> ※10倍レート</font>
                    <br>
                    <hr>
                    <hr>
                    <h2><span class="cute">宝くじ</span></h2>
                    <p>少額投資で高額当選を狙うならこれ！<br>
                    宝くじの購入者数に応じて賞金の額も変動するので、<br>
                    購入者が多すぎて期待値のないくじを買ってしまう心配なし！<br>
                    当たったら良いな程度で1口いかがでしょうか？</p>
                    
                    <a class="link" href="lottery/lottery_top.php?session=<?php echo $session; ?>">宝くじページへ</a>
                    <br>
                    <hr>
                    <hr>
                    <h2><span class="metal_red">スロット[Re]</span></h2>
                    <p>みんな大好き、ギャンブルの定番！<br>
                    特定のボーナス後には、連続でボーナスを獲得できるチャンスが！？<br>
                    ボーナスの連チャンで大金獲得を目指そう！</p>
                    
                    <a class="link" href="slot_re/slot_top.php?session=<?php echo $session; ?>">スロット[Re]ページへ</a><font color=#777777> ※1倍レート</font><br><br>
                    <a class="link" href="slot_re/slot_top_t.php?session=<?php echo $session; ?>">スロット[Re・改]ページへ</a><font color=#777777> ※4倍レート</font><br><br>
                    <a class="link" href="slot_re/slot_top_o.php?session=<?php echo $session; ?>">スロット[Re・絶]ページへ</a><font color=#777777> ※10倍レート</font><br>
                    <!-- <a class="link" href="slot_re/slot_top_v.php?session=<?php echo $session; ?>">スロット[Re・虚]ページへ</a><br> -->
                    <br>
                    <hr>
                    <hr>
                    <h2><span class="metal_darkpurple">スロット[Curse]</span></h2>
                    <p>Curse RUSHを上乗せしまくって大量獲得を目指そう！<br>
                    CZPを貯めて、Curse RUSHへの突入を目指すゲームです。<br>
                    Curse RUSH中はネバーが増え続ける大チャンス！</p>
                    
                    <a class="link" href="slot_curse/slot_top.php?session=<?php echo $session; ?>">スロット[Curse]ページへ</a><font color=#777777> ※1倍レート</font><br><br>
                    <a class="link" href="slot_curse/slot_top_t.php?session=<?php echo $session; ?>">スロット[Curse・改]ページへ</a><font color=#777777> ※4倍レート</font><br><br>
                    <a class="link" href="slot_curse/slot_top_o.php?session=<?php echo $session; ?>">スロット[Curse・絶]ページへ</a><font color=#777777> ※10倍レート</font><br>
                    <br>
                    <hr>
                    <hr>
                    <h2><span class="roar">チャンパチ[ロアー]</span></h2>
                    <p>あの大人気ゲームがWebカジノにも！<br>
                    パチンコをテーマにしたギャンブルです。<br>
                    ロアーはバランスの良い安定したスペックが特徴です。<br>
                    当選からRUSHを獲得して爆連大金獲得を目指そう！</p>
                    
                    <a class="link" href="pachi_roar/roar_top.php?session=<?php echo $session; ?>">チャンパチ[ロアー]ページへ</a><font color=#777777> ※1倍レート</font><br><br>
                    <a class="link" href="pachi_roar/roar_top_t.php?session=<?php echo $session; ?>">チャンパチ[ロアー・改]ページへ</a><font color=#777777> ※4倍レート</font><br><br>
                    <a class="link" href="pachi_roar/roar_top_o.php?session=<?php echo $session; ?>">チャンパチ[ロアー・絶]ページへ</a><font color=#777777> ※10倍レート</font><br>
                    <br>
                    <hr>
                    <hr>
                    <h2><span class="purple">BETゲーム</span></h2>
                    <p>不定期開催の大会参加型ゲーム！<br>
                    プレイヤー同士の熱き戦いを観戦して、<br>
                    誰が優勝するかを予想しよう！<br>
                    見事的中させたら、掛け金に応じて賞金を獲得！</p>
                    
                    <a class="link" href="bet/bet_top.php?session=<?php echo $session; ?>">BETゲームページへ</a>
                    <br>
                    <hr>
                    <hr>
                    <h2><span class="metal_green">ガチャ</span></h2>
                    <p>シンプルなガチャです。<br>
                    ネバーやアイテムなど、様々な物が当選します。<br>
                    自分が欲しい景品が排出されるガチャを狙おう！</p>
                    
                    <a class="link" href="gatya/gatya_top.php?session=<?php echo $session; ?>">ガチャ選択ページへ</a>
                    <!-- <a class="link" href="#?session=<?php //echo $session; ?>">準備中</a> -->
                    <br>
                    <hr>
                    <hr>
                    <br>
                    <hr>
                    <hr>
                    
                <a href="index.php" class="link">
                トップページへ
                </a>
            </div>
        </body>
        </html>

        <?php
    }

    else if($count > 1)
    {
        echo $count;
        echo $mcid;
        echo "重複したセッションを検出しました。<br>修復しますので再ログインをお願い致します。<br>自動で画面が切り替わります。";
        $_SESSION = array();
        @session_destroy();

        if (isset($_COOKIE["PHPSESSID"])) {
        setcookie("PHPSESSID", '', time() - 1800, '/');
        }

        session_start();   
        
        date_default_timezone_set('Asia/Tokyo');
        ini_set('display_errors',1);

        try{
            $pdo = new PDO('sqlite:user.db');
        }catch(PDOException $e){
            die('DB Error');
        }

        $session = session_id();

        $sql = "UPDATE t_user SET session = :session WHERE mcid = :mcid";
        $all = $pdo->prepare($sql);
        $all->bindValue(':session', $session);
        $all->bindValue(':mcid', $mcid);
        $all->execute();

        ?>
        <meta http-equiv="refresh" content=" 3; url=login_form.php">
        <?php
    }

    else if(isset($_POST["mcid"]))
    {
        echo "IDとパスワードが一致しません。<br>自動で画面が切り替わります。";
        ?>
        <meta http-equiv="refresh" content=" 3; url=login_form.php">
        <?php
    }
    else if(isset($_GET["session"]))
    {
        echo "セッションが期限切れです。<br>自動で画面が切り替わります。";
        ?>
        <meta http-equiv="refresh" content=" 3; url=login_form.php">
        <?php
    }
    else
    {
        echo "不明なエラーです。<br>自動で画面が切り替わります。";
        ?>
        <meta http-equiv="refresh" content=" 3; url=login_form.php">
        <?php
    }

    $pdo  = null;
?>