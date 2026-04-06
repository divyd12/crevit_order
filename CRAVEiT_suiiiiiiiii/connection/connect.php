<?php

$servername = "localhost"; //server
$username = "root"; //username
$password = ""; //password
$dbname = "foood";  //database


$db = mysqli_connect($servername, $username, $password, $dbname); // connecting 

if (!$db) {       //checking connection to DB	
    die("Connection failed: " . mysqli_connect_error());
}

?>