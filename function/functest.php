<?php
include 'function.php';

ini_set('display_errors',1);

try{
    $pdo = new PDO('sqlite:../user.db');
}catch(PDOException $e){
    die('DB Error');
}

echo permissionCheck("fukutan","premium",$pdo);

?>