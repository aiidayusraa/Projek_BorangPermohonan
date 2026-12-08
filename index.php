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
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan</title>
    <link href="bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-4">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 bg-white p-4 border rounded shadow-sm">

            <!-- Kanan Atas: Hanya 3 Butang (Session, Cookies & MySQL) -->
            <div class="text-end mb-3">
                <a href="index.php?view=session" class="btn btn-outline-primary btn-sm">Session</a>
                <a href="index.php?view=cookies" class="btn btn-outline-primary btn-sm">Cookies</a>
                <a href="index.php?view=mysql" class="btn btn-outline-primary btn-sm">MySQL</a>
            </div>

            <!-- Tajuk Borang -->
             <h3 class="text-center mb-1">Borang Permohonan</h3>
            <p class="text-center text-muted fw-normal mb-4">Borang Permohonan Online Class</p>
            <!-- Butiran Permohonan -->
            <form method="POST" action="proses.php">

                <!-- 1. Nama -->
                <div class="mb-3 form-group">
                    <label class="form-label">Nama <font color="red" class="text-danger">*</font></label>
                    <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama'] ?? '') ?>">
                    <?php if (!empty($errors['nama'])): ?>
                        <div class="text-danger small mt-1"><font color="red"><?= $errors['nama'] ?></font></div>
                    <?php endif; ?>
                </div>

                <!-- 2. Kelas -->
                <div class="mb-3 form-group">
                    <label class="form-label">Kelas <font color="red" class="text-danger">*</font></label>
                    <input type="text" name="kelas" class="form-control" value="<?= htmlspecialchars($data['kelas'] ?? '') ?>">
                    <?php if (!empty($errors['kelas'])): ?>
                        <div class="text-danger small mt-1"><font color="red"><?= $errors['kelas'] ?></font></div>
                    <?php endif; ?>
                </div>

                <!-- 3. No. Matrik -->
                <div class="mb-3 form-group">
                    <label class="form-label">No. Matrik <font color="red" class="text-danger">*</font></label>
                    <input type="text" name="no_matrik" class="form-control" value="<?= htmlspecialchars($data['no_matrik'] ?? '') ?>">
                    <?php if (!empty($errors['no_matrik'])): ?>
                        <div class="text-danger small mt-1"><font color="red"><?= $errors['no_matrik'] ?></font></div>
                    <?php endif; ?>
                </div>

                <!-- 4. Subjek -->
                <div class="mb-3 form-group">
                    <label class="form-label">Subjek <font color="red" class="text-danger">*</font></label>
                    <input type="text" name="subjek" class="form-control" value="<?= htmlspecialchars($data['subjek'] ?? '') ?>">
                    <?php if (!empty($errors['subjek'])): ?>
                        <div class="text-danger small mt-1"><font color="red"><?= $errors['subjek'] ?></font></div>
                    <?php endif; ?>
                </div>

                <!-- 5. Alasan -->
                <div class="mb-3 form-group">
                    <label class="form-label">Alasan <font color="red" class="text-danger">*</font></label>
                    <textarea name="alasan" class="form-control" rows="3"><?= htmlspecialchars($data['alasan'] ?? '') ?></textarea>
                    <?php if (!empty($errors['alasan'])): ?>
                        <div class="text-danger small mt-1"><font color="red"><?= $errors['alasan'] ?></font></div>
                    <?php endif; ?>
                </div>

                <!-- Akhir Sekali: Button Submit Sahaja -->
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>

            </form>

        </div>
    </div>
</div>

</body>
</html>