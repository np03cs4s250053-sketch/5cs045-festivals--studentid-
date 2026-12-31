<?php
$servername = "localhost";
$username = "np03cs4s250053";
$password = "EavzbpARwyQr7T";
$dbname = "np03cs4s250053";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully";
?>