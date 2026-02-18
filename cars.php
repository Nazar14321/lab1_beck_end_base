<?php
$link=mysqli_connect("localhost","admin","admin","",3706);
if (!$link){
    echo("error ");
}

$db="first_db";

$select_db=mysqli_select_db($link,$db);
if (!$select_db){
    echo("db not selected, ");
}

$sql="SELECT * FROM cars";

echo "<TABLE border=1 style=font-family:Arial;color:green; width=25% >";
echo "<TR>";
echo "<TH>";
echo "Car_ID";
echo "</TH>";
echo "<TH>";
echo "Car_Number";
echo "</TH>";
echo "<TH>";
echo "Brand";
echo "</TH>";
echo "<TH>";
echo "Status";
echo "</TH>";
echo "<TH>";
echo "Owner_ID";
echo "</TH>";
echo "</TR>";
$result = mysqli_query($link, $sql);

while ($cars = mysqli_fetch_array($result)) {
    echo "<TR><TD>";
    print($cars['Car_ID']);
    echo "</TD>";
    echo "<TD>";
    echo($cars['Car_Number']);
    echo "</TD>";
    echo "<TD>";
    echo($cars['Brand']);
    echo "</TD>";
    echo "<TD>";
    echo($cars['Status']);
    echo "</TD>";
    echo "<TD>";
    echo'<a href="owner.php?cars=' .$cars['Owner_ID'] . '">';
    echo($cars['Owner_ID']);
    echo "</TD>";
    echo "</TR>";

}

echo "</TABLE>";

?>