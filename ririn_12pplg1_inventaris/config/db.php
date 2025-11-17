<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ririn_12pplg1_inventaris";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
