<?php
// Port number 3307 add karna zaroori hai
$servername = "127.0.0.1:3307"; 
$username = "root";
$password = "";
$dbname = "dogra_heritage_dogri"; 

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>