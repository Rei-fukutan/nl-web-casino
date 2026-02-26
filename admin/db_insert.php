<?php
    ini_set( 'display_errors', 1 );

        try{     
            $pdo = new PDO('sqlite:../user.db');
        }catch (PDOException $e){
            die ('DB Error');
        }

        $sql = "SELECT * FROM t_user";
        $all = $pdo->query($sql);
        
        while ($row = $all->fetch()) {
            try{
                $mcid= htmlspecialchars($row['mcid']);
                $pdo->exec("INSERT INTO t_permission(mcid) VALUES ('$mcid')");
            }
            catch (PDOException $e){
                echo "Error<br>";
            }
        }

    $pdo  = null;

    echo "<h1>処理が終了しました。</h1>"
?>