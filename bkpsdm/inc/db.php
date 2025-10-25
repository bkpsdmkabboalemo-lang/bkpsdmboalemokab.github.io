<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_bkpsdm";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}

// BASE URL PROJECT
$base_url = "http://localhost/bkpsdm/public/";
?>
