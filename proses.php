
<?php
$errors = [];

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Akses tidak valid. Silakan isi formulir terlebih dahulu.");
}

$nama = trim($_POST["nama"] ?? "");
$email = trim($_POST["email"] ?? "");
$pesan = trim($_POST["pesan"] ?? "");

if ($nama === "") {
    $errors[] = "Nama wajib diisi.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Format email tidak valid.";
}

if ($pesan === "") {
    $errors[] = "Pesan wajib diisi.";
}

$nama = htmlspecialchars($nama, ENT_QUOTES, "UTF-8");
$email = htmlspecialchars($email, ENT_QUOTES, "UTF-8");
$pesan = htmlspecialchars($pesan, ENT_QUOTES, "UTF-8");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hasil Buku Tamu</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #f1f5f9;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.card {
    background: white;
    width: 100%;
    max-width: 550px;
    padding: 40px;
    border-radius: 18px;
    box-shadow: 0 10px 35px rgba(15,23,42,0.06);
}

.icon {
    width: 65px;
    height: 65px;
    background: #dcfce7;
    color: #16a34a;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    margin-bottom: 20px;
}

h1 {
    font-size: 25px;
    color: #0f172a;
    margin-bottom: 10px;
}

.desc {
    color: #64748b;
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 28px;
}

.data {
    background: #f8fafc;
    padding: 18px;
    border-radius: 12px;
    margin-bottom: 15px;
    overflow-wrap: anywhere;
}

.data small {
    display: block;
    color: #64748b;
    margin-bottom: 7px;
}

.data p {
    color: #0f172a;
    font-size: 15px;
    line-height: 1.6;
    white-space: pre-wrap;
}

a {
    display: block;
    text-align: center;
    background: #2563eb;
    color: white;
    text-decoration: none;
    padding: 14px;
    border-radius: 10px;
    margin-top: 25px;
    font-weight: 600;
}

a:hover {
    background: #1d4ed8;
}

.error {
    color: #dc2626;
    background: #fef2f2;
    padding: 12px;
    margin-bottom: 10px;
    border-radius: 8px;
}
</style>
</head>

<body>

<div class="card">

<?php if (!empty($errors)): ?>

    <div class="icon">!</div>
    <h1>Periksa Kembali Data</h1>
    <p class="desc">Terdapat kesalahan pada formulir Anda.</p>

    <?php foreach ($errors as $error): ?>
        <div class="error">
            <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>
        </div>
    <?php endforeach; ?>

<?php else: ?>

    <div class="icon">✓</div>

    <h1>Pesan Berhasil Dikirim!</h1>

    <p class="desc">
        Terima kasih telah mengisi Buku Tamu Digital.
        Berikut adalah data yang berhasil kami terima.
    </p>

    <div class="data">
        <small>Nama Lengkap</small>
        <p><?= $nama ?></p>
    </div>

    <div class="data">
        <small>Alamat Email</small>
        <p><?= $email ?></p>
    </div>

    <div class="data">
        <small>Pesan</small>
        <p><?= $pesan ?></p>
    </div>

<?php endif; ?>

<a href="index.php">← Kembali ke Buku Tamu</a>

</div>

</body>
</html>
