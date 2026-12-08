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

$errors = [];

if ($nama === "") {
    $errors['nama'] = "Sila isi nama penuh.";
} elseif (preg_match('/[0-9]/', $nama)) {
    $errors['nama'] = "Nama tidak boleh mengandungi angka.";
}

if ($kelas === "") {
    $errors['kelas'] = "Sila isi kelas anda.";
}

if ($no_matrik === "") {
    $errors['no_matrik'] = "Sila isi nombor matrik.";
}

if ($subjek === "") {
    $errors['subjek'] = "Sila isi nama subjek.";
}

if ($alasan === "") {
    $errors['alasan'] = "Sila nyatakan alasan permohonan.";
}