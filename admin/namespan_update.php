
<?php
ini_set( 'display_errors', 1 );

try{     
    $pdo = new PDO('sqlite:../user.db');
}catch (PDOException $e){
    die ('DB Error');
}

$mcid= $_POST["mcid"];
$value= $_POST["value"];
$change_namespan= $_POST["change_namespan"];

if($value == 0)
{
    $value = 1;
}
else if($value == 1)
{
    $value = 2;
}
else if($value == 2)
{
    $value = 0;
}

if($change_namespan === "namespan_00")
{
    $sql = "UPDATE t_namespan SET namespan_00 = :value WHERE mcid = :mcid";
}
else if($change_namespan === "namespan_01")
{
    $sql = "UPDATE t_namespan SET namespan_01 = :value WHERE mcid = :mcid";
}
else if($change_namespan === "namespan_02")
{
    $sql = "UPDATE t_namespan SET namespan_02 = :value WHERE mcid = :mcid";
}
else if($change_namespan === "namespan_03")
{
    $sql = "UPDATE t_namespan SET namespan_03 = :value WHERE mcid = :mcid";
}
else if($change_namespan === "namespan_04")
{
    $sql = "UPDATE t_namespan SET namespan_04 = :value WHERE mcid = :mcid";
}
else if($change_namespan === "namespan_05")
{
    $sql = "UPDATE t_namespan SET namespan_05 = :value WHERE mcid = :mcid";
}
else if($change_namespan === "namespan_06")
{
    $sql = "UPDATE t_namespan SET namespan_06 = :value WHERE mcid = :mcid";
}
else if($change_namespan === "namespan_07")
{
    $sql = "UPDATE t_namespan SET namespan_07 = :value WHERE mcid = :mcid";
}
else if($change_namespan === "namespan_08")
{
    $sql = "UPDATE t_namespan SET namespan_08 = :value WHERE mcid = :mcid";
}
else if($change_namespan === "namespan_09")
{
    $sql = "UPDATE t_namespan SET namespan_09 = :value WHERE mcid = :mcid";
}
else if($change_namespan === "namespan_10")
{
    $sql = "UPDATE t_namespan SET namespan_10 = :value WHERE mcid = :mcid";
}

$all = $pdo->prepare($sql);
$all->bindValue(':value', $value);
$all->bindValue(':mcid', $mcid);
$all->execute();
        ?>