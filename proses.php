<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "db_permohonan");
if (!$conn) {
    die("Sambungan MySQL gagal: " . mysqli_connect_error());
}

$nama      = trim($_POST["nama"] ?? "");
$kelas     = trim($_POST["kelas"] ?? "");
$no_matrik = trim($_POST["no_matrik"] ?? "");
$subjek    = trim($_POST["subjek"] ?? "");
$alasan    = trim($_POST["alasan"] ?? "");