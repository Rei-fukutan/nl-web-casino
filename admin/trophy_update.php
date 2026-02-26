
<?php
ini_set( 'display_errors', 1 );

try{     
    $pdo = new PDO('sqlite:../user.db');
}catch (PDOException $e){
    die ('DB Error');
}

$mcid= $_POST["mcid"];
$value= $_POST["value"];
$change_trophy= $_POST["change_trophy"];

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

if($change_trophy === "trophy_100000")
{
    $sql = "UPDATE t_trophy SET trophy_100000 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_100001")
{
    $sql = "UPDATE t_trophy SET trophy_100001 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_100002")
{
    $sql = "UPDATE t_trophy SET trophy_100002 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_100003")
{
    $sql = "UPDATE t_trophy SET trophy_100003 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_200000")
{
    $sql = "UPDATE t_trophy SET trophy_200000 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_200001")
{
    $sql = "UPDATE t_trophy SET trophy_200001 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_200002")
{
    $sql = "UPDATE t_trophy SET trophy_200002 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_200003")
{
    $sql = "UPDATE t_trophy SET trophy_200003 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_300000")
{
    $sql = "UPDATE t_trophy SET trophy_300000 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_300001")
{
    $sql = "UPDATE t_trophy SET trophy_300001 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_300002")
{
    $sql = "UPDATE t_trophy SET trophy_300002 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_300003")
{
    $sql = "UPDATE t_trophy SET trophy_300003 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_400000")
{
    $sql = "UPDATE t_trophy SET trophy_400000 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_400001")
{
    $sql = "UPDATE t_trophy SET trophy_400001 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_400002")
{
    $sql = "UPDATE t_trophy SET trophy_400002 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_400003")
{
    $sql = "UPDATE t_trophy SET trophy_400003 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_500000")
{
    $sql = "UPDATE t_trophy SET trophy_500000 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_500001")
{
    $sql = "UPDATE t_trophy SET trophy_500001 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_500002")
{
    $sql = "UPDATE t_trophy SET trophy_500002 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_500003")
{
    $sql = "UPDATE t_trophy SET trophy_500003 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_500004")
{
    $sql = "UPDATE t_trophy SET trophy_500004 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_500005")
{
    $sql = "UPDATE t_trophy SET trophy_500005 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_500006")
{
    $sql = "UPDATE t_trophy SET trophy_500006 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_500007")
{
    $sql = "UPDATE t_trophy SET trophy_500007 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_500008")
{
    $sql = "UPDATE t_trophy SET trophy_500008 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_500009")
{
    $sql = "UPDATE t_trophy SET trophy_500009 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_600000")
{
    $sql = "UPDATE t_trophy SET trophy_600000 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_600001")
{
    $sql = "UPDATE t_trophy SET trophy_600001 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_600002")
{
    $sql = "UPDATE t_trophy SET trophy_600002 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_600003")
{
    $sql = "UPDATE t_trophy SET trophy_600003 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_700000")
{
    $sql = "UPDATE t_trophy SET trophy_700000 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_700001")
{
    $sql = "UPDATE t_trophy SET trophy_700001 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_700002")
{
    $sql = "UPDATE t_trophy SET trophy_700002 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_700003")
{
    $sql = "UPDATE t_trophy SET trophy_700003 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_800000")
{
    $sql = "UPDATE t_trophy SET trophy_800000 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_800001")
{
    $sql = "UPDATE t_trophy SET trophy_800001 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_800002")
{
    $sql = "UPDATE t_trophy SET trophy_800002 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_800003")
{
    $sql = "UPDATE t_trophy SET trophy_800003 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_900000")
{
    $sql = "UPDATE t_trophy SET trophy_900000 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_900001")
{
    $sql = "UPDATE t_trophy SET trophy_900001 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_900002")
{
    $sql = "UPDATE t_trophy SET trophy_900002 = :value WHERE mcid = :mcid";
}
else if($change_trophy === "trophy_900003")
{
    $sql = "UPDATE t_trophy SET trophy_900003 = :value WHERE mcid = :mcid";
}

$all = $pdo->prepare($sql);
$all->bindValue(':value', $value);
$all->bindValue(':mcid', $mcid);
$all->execute();
        ?>