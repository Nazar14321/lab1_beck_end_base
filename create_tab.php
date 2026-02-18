<?php
$link=mysqli_connect("localhost","admin","admin","",3706);
if ($link){
    echo"conected, ";
}else {
    echo("conetion error, ");
}

$db="first_db";


$select_db=mysqli_select_db($link,$db);
if ($select_db){
    echo("db selected, ");
}else {
    echo("db not selected, ");
}

$query="CREATE TABLE Cars 
(Car_ID INT NOT NULL AUTO_INCREMENT,
PRIMARY KEY (Car_id),
Car_Number varchar(50),
Brand varchar(50),
Status varchar(50),
Owner_ID INT NOT NULL,
INDEX (Owner_ID)
)";

$created_table=mysqli_query($link,$query);
if ($created_table){
    echo("created table, ");
}else {
    echo("error table not created, ");
}
?>