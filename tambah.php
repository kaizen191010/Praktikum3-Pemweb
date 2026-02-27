<?php
require 'connection.php';

$errors  = array();
$npm     = '';
$nama    = '';
$jurusan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $npm     = isset($_POST['npm'])     ? trim($_POST['npm'])     : '';
    $nama    = isset($_POST['nama'])    ? trim($_POST['nama'])    : '';
    $jurusan = isset($_POST['jurusan']) ? trim($_POST['jurusan']) : '';

    if ($npm     === '') $errors[] = 'NIM wajib diisi.';
    if ($nama    === '') $errors[] = 'Nama wajib diisi.';
    if ($jurusan === '') $errors[] = 'Jurusan wajib diisi.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO mahasiswa (npm, nama, jurusan) VALUES (?, ?, ?)");
        if ($stmt->execute(array($npm, $nama, $jurusan))) {
            header('Location: index.php?msg=tambah_ok');
            exit;
        }
        $errors[] = 'Gagal menyimpan data. Coba lagi.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Mahasiswa</title>
<style>
:root{--blue:#4361ee;--blue-dk:#3a56d4;--red:#ef233c;--bg:#f1f3f9;--white:#ffffff;--text:#1e1e2e;--muted:#6c6c8a;--border:#e2e8f0;}
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Segoe UI',system-ui,sans-serif;background:var(--bg);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:40px 20px;color:var(--text);}
.card{background:var(--white);border-radius:10px;box-shadow:0 4px 20px rgba(0,0,0,.08);padding:36px 32px;width:100%;max-width:460px;}
.back-link{display:inline-flex;align-items:center;gap:4px;font-size:13px;color:var(--muted);text-decoration:none;margin-bottom:14px;}
.back-link:hover{color:var(--blue);}
h2{font-size:20px;font-weight:700;margin-bottom:4px;}
.sub{font-size:13px;color:var(--muted);margin-bottom:24px;}
.alert-err{background:#fff0f0;border:1px solid #fca5a5;color:#b91c1c;padding:11px 14px;border-radius:8px;font-size:13px;margin-bottom:18px;}
.alert-err ul{margin-left:16px;}
.form-group{margin-bottom:18px;}
label{display:block;font-size:13px;font-weight:600;margin-bottom:6px;}
.req{color:var(--red);margin-left:2px;}
input[type=text]{width:100%;padding:10px 14px;border:1.5px solid var(--border);border-radius:8px;font-size:14px;font-family:inherit;color:var(--text);outline:none;transition:border-color .18s,box-shadow .18s;background:#fff;}
input[type=text]:focus{border-color:var(--blue);box-shadow:0 0 0 3px rgba(67,97,238,.12);}
.form-actions{display:flex;gap:10px;margin-top:26px;}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:10px 20px;border-radius:8px;font-size:14px;font-weight:500;cursor:pointer;border:none;text-decoration:none;font-family:inherit;flex:1;transition:filter .15s,transform .1s;}
.btn:active{transform:scale(.97);}
.btn:hover{filter:brightness(.92);}
.btn-blue{background:var(--blue);color:#fff;}
.btn-ghost{background:#f0f0f5;color:var(--muted);}
</style>
</head>
<body>
<div class="card">
    <a href="index.php" class="back-link">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
        Kembali ke Daftar
    </a>
    <h2>Tambah Mahasiswa</h2>
    <p class="sub">Isi data berikut untuk menambahkan mahasiswa baru.</p>

    <?php if (!empty($errors)): ?>
    <div class="alert-err">
        <ul>
        <?php foreach ($errors as $e): ?>
            <li><?php echo htmlspecialchars($e); ?></li>
        <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>NIM <span class="req">*</span></label>
            <input type="text" name="npm" placeholder="Contoh: 220001000001" value="<?php echo htmlspecialchars($npm); ?>">
        </div>
        <div class="form-group">
            <label>Nama Lengkap <span class="req">*</span></label>
            <input type="text" name="nama" placeholder="Nama lengkap mahasiswa" value="<?php echo htmlspecialchars($nama); ?>">
        </div>
        <div class="form-group">
            <label>Jurusan <span class="req">*</span></label>
            <input type="text" name="jurusan" placeholder="Contoh: Teknik Informatika" value="<?php echo htmlspecialchars($jurusan); ?>">
        </div>
        <div class="form-actions">
            <a href="index.php" class="btn btn-ghost">Batal</a>
            <button type="submit" class="btn btn-blue">Simpan Data</button>
        </div>
    </form>
</div>
</body>
</html>
