<?php

$dbhost = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "bus-reservation-system";

if(!$conn = mysqli_connect($dbhost,$dbuser,$dbpass,$dbname))
{

	die("failed to connect!");
}

?>