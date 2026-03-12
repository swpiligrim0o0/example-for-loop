<?php 
// 1-for
$salom = ["salom", "alik"];
for ($x=0;$x <= count($salom)-1;$x++){
    echo $salom[$x];
}
// 2-for
$alik = ["ism" => "Abdulatif", "yosh" => 20];
for ($x=0;$x <= count($alik)-1;$x++){
    echo $alik[$x];
}
// 3-for
$ism = ["Abdulatif", "Ali"];
for ($x=0;$x <= count($ism)-1;$x++){
    echo $ism[$x];
}
// 4-for
$yosh = ["20", "30"];
for ($x=0;$x <= count($yosh)-1;$x++){
    echo $yosh[$x];
}
// 5-for
$ism = array("username" => "Abdulatif", "age" => 20);
for ($x=0;$x <= count($ism)-1;$x++){
    echo $ism[$x];
}
?>