<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "mu_csefest2k25";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
