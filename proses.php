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

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = [
        'nama'      => $nama,
        'kelas'     => $kelas,
        'no_matrik' => $no_matrik,
        'subjek'    => $subjek,
        'alasan'    => $alasan
    ];
    mysqli_close($conn);
    header("Location: index.php");
    exit();
}

$data_borang = [
    'nama'      => $nama,
    'kelas'     => $kelas,
    'no_matrik' => $no_matrik,
    'subjek'    => $subjek,
    'alasan'    => $alasan
];

// 1. Simpan ke Session
$_SESSION['rekod_permohonan'] = $data_borang;

// 2. Simpan ke Cookies (tamat tempoh dalam 2 minit / 120 saat untuk ujian)
setcookie("rekod_permohonan", json_encode($data_borang), time() + 120, "/");

// 3. Simpan ke MySQL (Hanya 1 rekod: INSERT kali pertama, UPDATE jika sudah wujud)
$semak = mysqli_query($conn, "SELECT id FROM permohonan LIMIT 1");

if ($semak && $row = mysqli_fetch_assoc($semak)) {
    $id = $row['id'];
    $stmt = mysqli_prepare($conn, "UPDATE permohonan SET nama=?, kelas=?, no_matrik=?, subjek=?, alasan=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "sssssi", $nama, $kelas, $no_matrik, $subjek, $alasan, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
} else {
    $stmt = mysqli_prepare($conn, "INSERT INTO permohonan (nama, kelas, no_matrik, subjek, alasan) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssss", $nama, $kelas, $no_matrik, $subjek, $alasan);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

mysqli_close($conn);

header("Location: index.php");
exit();
