
<?php
ini_set( 'display_errors', 1 );

try{     
    $pdo = new PDO('sqlite:../user.db');
}catch (PDOException $e){
    die ('DB Error');
}

$mcid= $_POST["mcid"];
$value= $_POST["value"];
$change_permission= $_POST["change_permission"];

if($value == 0)
{
    $value = 1;
}
else if($value == 1)
{
    $value = 0;
}

if($change_permission === "vip")
{
    $sql = "UPDATE t_permission SET vip = :value WHERE mcid = :mcid";
}
else if($change_permission === "premium")
{
    $sql = "UPDATE t_permission SET premium = :value WHERE mcid = :mcid";
}
else if($change_permission === "re_v")
{
    $sql = "UPDATE t_permission SET re_v = :value WHERE mcid = :mcid";
}
else if($change_permission === "roar_v")
{
    $sql = "UPDATE t_permission SET roar_v = :value WHERE mcid = :mcid";
}
else if($change_permission === "curse_v")
{
    $sql = "UPDATE t_permission SET curse_v = :value WHERE mcid = :mcid";
}
else if($change_permission === "re_cntmemory")
{
    $sql = "UPDATE t_permission SET re_cntmemory = :value WHERE mcid = :mcid";
}

$all = $pdo->prepare($sql);
$all->bindValue(':value', $value);
$all->bindValue(':mcid', $mcid);
$all->execute();
        ?>