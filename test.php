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

    $mcid = "fukutn";
    $post_password = "Rei0811rei"; 

    echo "<br>件数：";
    $sql = "SELECT COUNT(mcid = '$mcid' AND password = '$post_password' OR NULL) FROM t_user";
    $all = $pdo->query($sql);
    $all->bindValue(':mcid', "$mcid");
    $all->bindValue(':post_password', "$post_password");
    $count = $all->fetchColumn();
    echo $count;

    $sql = "SELECT * FROM t_user WHERE mcid = :mcid AND password = :post_password";
    $all = $pdo->prepare($sql);
    $all->bindValue(':mcid', "$mcid");
    $all->bindValue(':post_password', "$post_password");
    $all->execute(); 

    while ($row = $all->fetch()) {
        $password= htmlspecialchars($row['mcid']);  
        $password= htmlspecialchars($row['password']);  
        $never= htmlspecialchars($row['never']); 
        $set_trophy= htmlspecialchars($row['set_trophy']);   
    }   
    $pdo  = null;

    echo $set_trophy;