<?php
// Connect to the database
$host = "localhost";
$user = "root"; 
$pass = "";     
$dbname = "loan";

$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>
