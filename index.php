<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "db_permohonan");
if (!$conn) {
    die("Sambungan MySQL gagal: " . mysqli_connect_error());
}

$errors = $_SESSION['errors'] ?? [];
$data   = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

$view = $_GET['view'] ?? '';

if (empty($data)) {
    if ($view === 'cookies') {
        $data = isset($_COOKIE['rekod_permohonan']) ? (json_decode($_COOKIE['rekod_permohonan'], true) ?? []) : [];
    } elseif ($view === 'mysql') {
        $res = mysqli_query($conn, "SELECT * FROM permohonan LIMIT 1");
        if ($res && $row = mysqli_fetch_assoc($res)) {
            $data = $row;
        }
    } else {
        // Lalai (default) atau bila klik butang Session
        $data = $_SESSION['rekod_permohonan'] ?? [];
    }
}

mysqli_close($conn);
?>
