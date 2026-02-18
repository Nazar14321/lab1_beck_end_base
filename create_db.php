<?php
mysqli_report(MYSQLI_REPORT_OFF);
$link=false;
if ($link){
    echo("conected, ");
}else {
    echo("conection error, ");
}

$db="first_db2";
$query="CREATE DATABASE $db";
$craete_db=mysqli_query($link,$query);
if ($craete_db){
    echo("databese created, ");
}else {
    echo("error databese not created, ");
}
?>