
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Buku Tamu Digital</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #f1f5f9;
    color: #1e293b;
    min-height: 100vh;
    padding: 50px 20px;
}

.container {
    max-width: 650px;
    margin: auto;
}

.header {
    text-align: center;
    margin-bottom: 30px;
}

.logo {
    width: 65px;
    height: 65px;
    background: #dbeafe;
    color: #2563eb;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 30px;
    margin: 0 auto 18px;
}

.header h1 {
    font-size: 30px;
    color: #0f172a;
    margin-bottom: 10px;
}

.header p {
    color: #64748b;
    font-size: 14px;
    line-height: 1.6;
}

.form-card {
    background: white;
    padding: 35px;
    border-radius: 18px;
    box-shadow: 0 10px 35px rgba(15,23,42,0.06);
}

.form-card h2 {
    font-size: 21px;
    margin-bottom: 8px;
}

.subtitle {
    color: #94a3b8;
    font-size: 13px;
    margin-bottom: 28px;
}

.form-group {
    margin-bottom: 22px;
}

label {
    display: block;
    font-weight: 600;
    font-size: 14px;
    margin-bottom: 9px;
}

input, textarea {
    width: 100%;
    padding: 14px 15px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    font-size: 14px;
    font-family: inherit;
    outline: none;
    transition: 0.2s;
}

input:focus, textarea:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px #dbeafe;
}

textarea {
    min-height: 125px;
    resize: vertical;
}

button {
    width: 100%;
    padding: 15px;
    background: #2563eb;
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s;
}

button:hover {
    background: #1d4ed8;
    transform: translateY(-2px);
}

.footer {
    text-align: center;
    margin-top: 25px;
    color: #94a3b8;
    font-size: 12px;
}

@media(max-width: 500px) {
    body { padding: 30px 15px; }
    .form-card { padding: 25px 20px; }
    .header h1 { font-size: 25px; }
}
</style>
</head>

<body>

<div class="container">

    <div class="header">
        <div class="logo">✉</div>
        <h1>Buku Tamu Digital</h1>
        <p>Selamat datang! Silakan tinggalkan pesan dan informasi Anda melalui formulir berikut.</p>
    </div>

    <div class="form-card">
        <h2>Formulir Buku Tamu</h2>
        <p class="subtitle">Lengkapi informasi di bawah ini.</p>

        <form action="proses.php" method="post">

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama"
                placeholder="Masukkan nama lengkap Anda"
                required>
            </div>

            <div class="form-group">
                <label>Alamat Email</label>
                <input type="email" name="email"
                placeholder="contoh@email.com"
                required>
            </div>

            <div class="form-group">
                <label>Pesan Anda</label>
                <textarea name="pesan"
                placeholder="Tuliskan pesan Anda di sini..."
                required></textarea>
            </div>

            <button type="submit">Kirim Pesan →</button>

        </form>
    </div>

    <div class="footer">
        © 2026 Buku Tamu Digital | Pemrograman Web Dasar
    </div>

</div>

</body>
</html>
