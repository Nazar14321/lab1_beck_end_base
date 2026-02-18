<?php
$db="first_db";

$link=mysqli_connect("localhost","admin","admin","",3706);
if (!$link){
    echo("error ");
}



$select_db=mysqli_select_db($link,$db);
if (!$select_db){
    echo("db not selected, ");
}
$Owner_ID = $_GET['cars'];

$sql="SELECT * FROM owners WHERE Owner_ID=$Owner_ID";

echo "<TABLE border=1 style=font-family:Arial;color:green; width=25% >";
echo "<TR>";
echo "<TH>";
echo "Owner_ID";
echo "</TH>";
echo "<TH>";
echo "Name";
echo "</TH>";
echo "<TH>";
echo "Surname";
echo "</TH>";
echo "</TR>";
$result = mysqli_query($link, $sql);

$cars = mysqli_fetch_array($result);
echo "<TR><TD>";
print($cars['Owner_ID']);
echo "</TD>";
echo "<TD>";
echo($cars['Name']);
echo "</TD>";
echo "<TD>";
echo($cars['Surname']);
echo "</TD>";
echo "</TR>";
echo "</TABLE>";

?>
<br>
<br>
<a href=cars.php> Повернутися до таблиці машин</a>