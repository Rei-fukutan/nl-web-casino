<?php
include '../function/function.php';

    function TrophyCheck($trophy) {
        if($trophy == 0) {
            echo "<td><font color =\"red\">未所持</font></td>";
        }
        if($trophy == 1) {
            echo "<td><font color =\"green\">所持</font></td>";
        }
        if($trophy == 2) {
            echo "<td><font color =\"blue\">購入可能</font></td>";
        }
    }

    ini_set( 'display_errors', 1 ); 

    try
    {     
        $pdo = new PDO('sqlite:../user.db');
    }
    catch (PDOException $e)
    {
        die ('DB Error');
    }   

    if(isset($_POST['update'])) 
    {
        include 'trophy_update.php';
    }

    if(isset($_POST['update_namespan'])) 
    {
        include 'namespan_update.php';
    }

    if(isset($_POST['update_permission'])) 
    {
        include 'permission_update.php';
    }


    $mcid = $_POST["mcid"]; 

    if(isset($_POST['never_update'])) 
    {
        $value= $_POST["value"];

        $sql = "UPDATE t_user SET never = :value WHERE mcid = :mcid";

        $all = $pdo->prepare($sql);
        $all->bindValue(':value', $value);
        $all->bindValue(':mcid', $mcid);
        $all->execute();
    }

    if(isset($_POST['never_update_2'])) 
    {
        $value= $_POST["value"];
        $ts = date("Y/m/d H:i:s");
        $ip = $_SERVER["REMOTE_ADDR"] ;

        neverUpdate($mcid,$value,$ts,$ip,"ADMIN","ADMIN","ADMIN",$pdo);
    }

    if(isset($_POST['fpt_update'])) 
    {
        $value= $_POST["value"];

        $sql = "UPDATE t_user SET fpt = :value WHERE mcid = :mcid";

        $all = $pdo->prepare($sql);
        $all->bindValue(':value', $value);
        $all->bindValue(':mcid', $mcid);
        $all->execute();
    }

    if(isset($_POST['vippt_update'])) 
    {
        $value= $_POST["value"];

        $sql = "UPDATE t_user SET vippt = :value WHERE mcid = :mcid";

        $all = $pdo->prepare($sql);
        $all->bindValue(':value', $value);
        $all->bindValue(':mcid', $mcid);
        $all->execute();
    }

    if(isset($_POST['session_update'])) 
    {
        $value= $_POST["value"];

        $sql = "UPDATE t_user SET session = :value WHERE mcid = :mcid";

        $all = $pdo->prepare($sql);
        $all->bindValue(':value', $value);
        $all->bindValue(':mcid', $mcid);
        $all->execute();
    }

    $sql = "SELECT * FROM t_user WHERE mcid = :mcid";
    $all = $pdo->prepare($sql);
    $all->bindValue(':mcid', "$mcid");
    $all->execute(); 

    while ($row = $all->fetch()) {
        $id= htmlspecialchars($row['id']);
        $ts= htmlspecialchars($row['ts']);
        $ip= htmlspecialchars($row['ip']);
        $password= htmlspecialchars($row['password']);  
        $never= htmlspecialchars($row['never']); 
        $fpt= htmlspecialchars($row['fpt']); 
        $set_trophy= $row['set_trophy'];
        $session= htmlspecialchars($row['session']);
        $name_span= htmlspecialchars($row['name_span']); 
        $vippt= htmlspecialchars($row['vippt']); 
    }   

    $mypage_url = "../mypage.php?session=".$session;
        ?>

        <!DOCTYPE html>
        <html lang="ja">
            <head>
                <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
                <meta http-equiv="X-UA-Compatible" content="IE=edge">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <link rel="stylesheet" href="../css/style.css">
                <title>【管理】ユーザー情報</title>
            </head>
            <body>
                <a href=user_list.php>戻る</a>
                <hr>
                <h3>《<?php echo $set_trophy; ?>》<span class="<?php echo $name_span; ?>"><?php echo $mcid; ?></span></h3>
                <form action="user_check.php" method="POST">
                    <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                    <input type="submit" value="更新">
                </form>
                <br>
                <table border="1">
                    <tr>
                        <th>ID</th>
                        <th>所持金</th>
                        <th>所持fpt</th>
                        <th>所持VIPpt</th>
                        <th>パスワード</th>
                        <th>登録日時</th>
                        <th>登録IP</th>
                        <th>セッション</th>
                        <th>ログイン</th>
                    </tr>
                    <tr>
                        <td><?php echo $id; ?></td>
                        <td><?php echo number_format($never); ?> N</td>
                        <td><?php echo number_format($fpt); ?> fpt</td>
                        <td><?php echo number_format($vippt); ?> VIPpt</td>
                        <td><font color="#ffffff"><?php echo $password; ?></font></td>
                        <td><?php echo $ts; ?></td>
                        <td><?php echo $ip; ?></td>
                        <td><font color="#ffffff"><?php echo $session; ?></font></td>
                        <td><a href=<?php echo $mypage_url; ?>>マイページ</a></td>
                    </tr>
                </table>
                <br>
                <br>
                <h4>所持金変更(絶対値)</h4>
                <form action="user_check.php" method="POST">
                    <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                    <input type="number" name="value">
                    <td><input type="submit" name="never_update" value="変更"></td>
                </form>
                <hr>
                <h4>所持金変更(相対値)</h4>
                <form action="user_check.php" method="POST">
                    <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                    <input type="number" name="value">
                    <td><input type="submit" name="never_update_2" value="変更"></td>
                </form>
                <hr>
                <h4>所持fpt変更</h4>
                <form action="user_check.php" method="POST">
                    <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                    <input type="number" name="value">
                    <td><input type="submit" name="fpt_update" value="変更"></td>
                </form>
                <hr>
                <h4>所持VIPpt変更</h4>
                <form action="user_check.php" method="POST">
                    <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                    <input type="number" name="value">
                    <td><input type="submit" name="vippt_update" value="変更"></td>
                </form>
                <hr>
                <h4>session変更</h4>
                <form action="user_check.php" method="POST">
                    <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                    <input type="text" name="value">
                    <td><input type="submit" name="session_update" value="変更"></td>
                </form>
                <hr>
                <h3>称号</h3>
                <table border="1">  
                    <tr>
                        <th>称号名</th>
                        <th>所持状況</th>
                        <th>変更</th>
                    </tr>
                
                <?php
                    $sql = "SELECT * FROM t_trophy WHERE mcid = :mcid";
                    $all = $pdo->query($sql);
                    $all->bindValue(':mcid', $mcid);
                    $all->execute();
                    while ($row = $all->fetch()) 
                    {
                        $trophy_100000= htmlspecialchars($row['trophy_100000']);
                        $trophy_100001= htmlspecialchars($row['trophy_100001']);
                        $trophy_100002= htmlspecialchars($row['trophy_100002']);
                        $trophy_100003= htmlspecialchars($row['trophy_100003']);
                        $trophy_200000= htmlspecialchars($row['trophy_200000']);
                        $trophy_200001= htmlspecialchars($row['trophy_200001']);
                        $trophy_200002= htmlspecialchars($row['trophy_200002']);
                        $trophy_200003= htmlspecialchars($row['trophy_200003']);
                        $trophy_300000= htmlspecialchars($row['trophy_300000']);
                        $trophy_300001= htmlspecialchars($row['trophy_300001']);
                        $trophy_300002= htmlspecialchars($row['trophy_300002']);
                        $trophy_300003= htmlspecialchars($row['trophy_300003']);
                        $trophy_400000= htmlspecialchars($row['trophy_400000']);
                        $trophy_400001= htmlspecialchars($row['trophy_400001']);
                        $trophy_400002= htmlspecialchars($row['trophy_400002']);
                        $trophy_400003= htmlspecialchars($row['trophy_400003']);
                        $trophy_500000= htmlspecialchars($row['trophy_500000']);
                        $trophy_500001= htmlspecialchars($row['trophy_500001']);
                        $trophy_500002= htmlspecialchars($row['trophy_500002']);
                        $trophy_500003= htmlspecialchars($row['trophy_500003']);
                        $trophy_500004= htmlspecialchars($row['trophy_500004']);
                        $trophy_500005= htmlspecialchars($row['trophy_500005']);
                        $trophy_500006= htmlspecialchars($row['trophy_500006']);
                        $trophy_500007= htmlspecialchars($row['trophy_500007']);
                        $trophy_500008= htmlspecialchars($row['trophy_500008']);
                        $trophy_500009= htmlspecialchars($row['trophy_500009']);
                        $trophy_600000= htmlspecialchars($row['trophy_600000']);
                        $trophy_600001= htmlspecialchars($row['trophy_600001']);
                        $trophy_600002= htmlspecialchars($row['trophy_600002']);
                        $trophy_600003= htmlspecialchars($row['trophy_600003']);
                        $trophy_700000= htmlspecialchars($row['trophy_700000']);
                        $trophy_700001= htmlspecialchars($row['trophy_700001']);
                        $trophy_700002= htmlspecialchars($row['trophy_700002']);
                        $trophy_700003= htmlspecialchars($row['trophy_700003']);
                        $trophy_800000= htmlspecialchars($row['trophy_800000']);
                        $trophy_800001= htmlspecialchars($row['trophy_800001']);
                        $trophy_800002= htmlspecialchars($row['trophy_800002']);
                        $trophy_800003= htmlspecialchars($row['trophy_800003']);
                        $trophy_900000= htmlspecialchars($row['trophy_900000']);
                        $trophy_900001= htmlspecialchars($row['trophy_900001']);
                        $trophy_900002= htmlspecialchars($row['trophy_900002']);
                        $trophy_900003= htmlspecialchars($row['trophy_900003']);
                    }

                    $sql = "SELECT * FROM t_namespan WHERE mcid = :mcid";
                    $all = $pdo->query($sql);
                    $all->bindValue(':mcid', $mcid);
                    $all->execute();
                    while ($row = $all->fetch()) 
                    {
                        $namespan_00= htmlspecialchars($row['namespan_00']);
                        $namespan_01= htmlspecialchars($row['namespan_01']);
                        $namespan_02= htmlspecialchars($row['namespan_02']);
                        $namespan_03= htmlspecialchars($row['namespan_03']);
                        $namespan_04= htmlspecialchars($row['namespan_04']);
                        $namespan_05= htmlspecialchars($row['namespan_05']);
                        $namespan_06= htmlspecialchars($row['namespan_06']);
                        $namespan_07= htmlspecialchars($row['namespan_07']);
                        $namespan_08= htmlspecialchars($row['namespan_08']);
                        $namespan_09= htmlspecialchars($row['namespan_09']);
                        $namespan_10= htmlspecialchars($row['namespan_10']);
                    }

                    $sql = "SELECT * FROM t_permission WHERE mcid = :mcid";
                    $all = $pdo->query($sql);
                    $all->bindValue(':mcid', $mcid);
                    $all->execute();
                    while ($row = $all->fetch()) 
                    {
                        $permission_vip= htmlspecialchars($row['vip']);
                        $permission_premium= htmlspecialchars($row['premium']);
                        $permission_re= htmlspecialchars($row['re_v']);
                        $permission_roar= htmlspecialchars($row['roar_v']);
                        $permission_curse= htmlspecialchars($row['curse_v']);
                        $permission_re_cntmemory= htmlspecialchars($row['re_cntmemory']);
                    }


                        ?>
                        <tr>
                            <td>新人</td>
                            <?php TrophyCheck($trophy_100000) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_100000 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_100000">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><font color="#ff44ff">Idea Suppoter</font></td>
                            <?php TrophyCheck($trophy_100001) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_100001 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_100001">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><font color="#22ff22">先行プレイヤー</font></td>
                            <?php TrophyCheck($trophy_100002) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_100002 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_100002">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><font color="#ffffff">未設定</font></td>
                            <?php TrophyCheck($trophy_100003) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_100003 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_100003">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td>ギャンブラー</td>
                            <?php TrophyCheck($trophy_200000) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_200000 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_200000">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><font color="#ffffff">未設定</font></td>
                            <?php TrophyCheck($trophy_200001) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_200001 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_200001">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><font color="#ffffff">未設定</font></td>
                            <?php TrophyCheck($trophy_200002) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_200002 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_200002">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><font color="#ffffff">未設定</font></td>
                            <?php TrophyCheck($trophy_200003) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_200003 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_200003">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><span class="cold"><b>S JP</b></span></td>
                            <?php TrophyCheck($trophy_300000) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_300000 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_300000">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><span class="hot"><b>L JP</b></span></td>
                            <?php TrophyCheck($trophy_300001) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_300001 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_300001">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><span class="gold"><b>JPの支配者</b></span></td>
                            <?php TrophyCheck($trophy_300002) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_300002 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_300002">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><font color="#ffffff">未設定</font></td>
                            <?php TrophyCheck($trophy_300003) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_300003 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_300003">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><span class="gold"><b>一等星</b></span></td>
                            <?php TrophyCheck($trophy_400000) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_400000 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_400000">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><font color="#ffffff">未設定</font></td>
                            <?php TrophyCheck($trophy_400001) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_400001 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_400001">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><font color="#ffffff">未設定</font></td>
                            <?php TrophyCheck($trophy_400002) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_400002 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_400002">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><font color="#ffffff">未設定</font></td>
                            <?php TrophyCheck($trophy_400003) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_400003 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_400003">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><span class="purple">Void</font></td>
                            <?php TrophyCheck($trophy_500000) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_500000 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_500000">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><span class="purple">Out Void</font></td>
                            <?php TrophyCheck($trophy_500004) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_500004 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_500004">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><span class="metal_purple">True Void</font></td>
                            <?php TrophyCheck($trophy_500001) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_500001 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_500001">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><span class="metal_darkpurple">我に従え</span></td>
                            <?php TrophyCheck($trophy_500002) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_500002 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_500002">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><span class="metal_darkpurple">オレンジ君</span></td>
                            <?php TrophyCheck($trophy_500005) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_500005 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_500005">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><span class="gaming_font">絶対遵守</span></td>
                            <?php TrophyCheck($trophy_500003) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_500003 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_500003">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><span class="roar">逃げちゃダメだ</span></td>
                            <?php TrophyCheck($trophy_600000) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_600000 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_600000">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><span class="roar">あんたバカァ？</font></td>
                            <?php TrophyCheck($trophy_600002) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_600002 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_600002">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><span class="gaming_font">未来への咆哮</span></td>
                            <?php TrophyCheck($trophy_600001) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_600001 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_600001">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><font color="#ffffff">未設定</font></td>
                            <?php TrophyCheck($trophy_600003) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_600003 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_600003">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><span class="gold"><b>50億円欲しい！</b></span></td>
                            <?php TrophyCheck($trophy_700000) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_700000 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_700000">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><span class="metal_purple">マナサプライヤー</span></td>
                            <?php TrophyCheck($trophy_700001) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_700001 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_700001">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><span class="metal_red">一石三鳥</span></td>
                            <?php TrophyCheck($trophy_700002) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_700002 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_700002">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><font color="#ffffff">未設定</font></td>
                            <?php TrophyCheck($trophy_700003) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_700003 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_700003">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><font color="#ffffff">未設定</font></td>
                            <?php TrophyCheck($trophy_800000) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_800000 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_800000">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><font color="#ffffff">未設定</font></td>
                            <?php TrophyCheck($trophy_800001) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_800001 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_800001">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><font color="#ffffff">未設定</font></td>
                            <?php TrophyCheck($trophy_800002) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_800002 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_800002">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><font color="#ffffff">未設定</font></td>
                            <?php TrophyCheck($trophy_800003) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_800003 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_800003">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><span class="rainbowanimation"><b>Administrator</b></span></td>
                            <?php TrophyCheck($trophy_900000) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_900000 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_900000">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><span class="vip"><b>VIP</b></span></td>
                            <?php TrophyCheck($trophy_900001) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_900001 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_900001">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><span class="gold"><b>Premium</b></span></td>
                            <?php TrophyCheck($trophy_900002) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_900002 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_900002">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>

                        <tr>
                            <td><span class="gaming_font">諭吉の一撃</span></td>
                            <?php TrophyCheck($trophy_900003) ?>
                            <form action="user_check.php" method="POST">
                                <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                                <input type="hidden" name="value" value="<?php echo $trophy_900003 ?>">
                                <input type="hidden" name="change_trophy" value="trophy_900003">
                                <td><input type="submit" name="update" value="変更"></td>
                            </form>
                        </tr>
                </table>
                <br>
                <hr>
                <br>
                <h3>名前色</h3>
                <table border="1">  
                    <tr>
                        <th>サンプル</th>
                        <th>所持状況</th>
                        <th>変更</th>
                    </tr>
                    <tr>
                        <td><span class="normal"><?php echo $mcid ?></span></td>
                        <?php TrophyCheck($namespan_00) ?>
                        <form action="user_check.php" method="POST">
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="<?php echo $namespan_00 ?>">
                            <input type="hidden" name="change_namespan" value="namespan_00">
                            <td><input type="submit" name="update_namespan" value="変更"></td>
                        </form>
                    </tr>
                    <tr>
                        <td><span class="vip"><?php echo $mcid ?></span></td>
                        <?php TrophyCheck($namespan_01) ?>
                        <form action="user_check.php" method="POST">
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="<?php echo $namespan_01 ?>">
                            <input type="hidden" name="change_namespan" value="namespan_01">
                            <td><input type="submit" name="update_namespan" value="変更"></td>
                        </form>
                    </tr>
                    <tr>
                        <td><span class="gold"><?php echo $mcid ?></span></td>
                        <?php TrophyCheck($namespan_02) ?>
                        <form action="user_check.php" method="POST">
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="<?php echo $namespan_02 ?>">
                            <input type="hidden" name="change_namespan" value="namespan_02">
                            <td><input type="submit" name="update_namespan" value="変更"></td>
                        </form>
                    </tr>
                    <tr>
                        <td><span class="gaming_font"><?php echo $mcid ?></span></td>
                        <?php TrophyCheck($namespan_03) ?>
                        <form action="user_check.php" method="POST">
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="<?php echo $namespan_03 ?>">
                            <input type="hidden" name="change_namespan" value="namespan_03">
                            <td><input type="submit" name="update_namespan" value="変更"></td>
                        </form>
                    </tr>
                </table>
                <br>
                <hr>
                <br>
                <h3>権限</h3>
                <table border="1">  
                    <tr>
                        <th>権限</th>
                        <th>所持状況</th>
                        <th>変更</th>
                    </tr>
                    <tr>
                        <td>VIP</td>
                        <?php TrophyCheck($permission_vip) ?>
                        <form action="user_check.php" method="POST">
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="<?php echo $permission_vip ?>">
                            <input type="hidden" name="change_permission" value="vip">
                            <td><input type="submit" name="update_permission" value="変更"></td>
                        </form>
                    </tr>
                    <tr>
                        <td>Premium</td>
                        <?php TrophyCheck($permission_premium) ?>
                        <form action="user_check.php" method="POST">
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="<?php echo $permission_premium ?>">
                            <input type="hidden" name="change_permission" value="premium">
                            <td><input type="submit" name="update_permission" value="変更"></td>
                        </form>
                    </tr>
                    <tr>
                        <td>スロット[Re・虚]</td>
                        <?php TrophyCheck($permission_re) ?>
                        <form action="user_check.php" method="POST">
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="<?php echo $permission_re ?>">
                            <input type="hidden" name="change_permission" value="re_v">
                            <td><input type="submit" name="update_permission" value="変更"></td>
                        </form>
                    </tr>
                    <tr>
                        <td>チャンパチ[ロアー・虚]</td>
                        <?php TrophyCheck($permission_roar) ?>
                        <form action="user_check.php" method="POST">
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="<?php echo $permission_roar ?>">
                            <input type="hidden" name="change_permission" value="roar_v">
                            <td><input type="submit" name="update_permission" value="変更"></td>
                        </form>
                    </tr>
                    <tr>
                        <td>スロット[Curse・虚]</td>
                        <?php TrophyCheck($permission_curse) ?>
                        <form action="user_check.php" method="POST">
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="<?php echo $permission_curse ?>">
                            <input type="hidden" name="change_permission" value="curse_v">
                            <td><input type="submit" name="update_permission" value="変更"></td>
                        </form>
                    </tr>
                    <tr>
                        <td>スロット[Re]カチカチくん</td>
                        <?php TrophyCheck($permission_re_cntmemory) ?>
                        <form action="user_check.php" method="POST">
                            <input type="hidden" name="mcid" value="<?php echo $mcid ?>">
                            <input type="hidden" name="value" value="<?php echo $permission_re_cntmemory ?>">
                            <input type="hidden" name="change_permission" value="re_cntmemory">
                            <td><input type="submit" name="update_permission" value="変更"></td>
                        </form>
                    </tr>
                </table>
        </body>
        </html>

        <?php

    $pdo  = null;
?>