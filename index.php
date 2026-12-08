?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "db_permohonan");
if (!$conn) {
    die("Sambungan MySQL gagal: " . mysqli_connect_error());
}

$errors = $_SESSION['errors'] ?? [];
$data   = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

$view = $_GET['view'] ?? '';