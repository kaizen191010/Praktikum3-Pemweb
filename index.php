<?php
require 'connection.php';

// SELECT eksplisit — tidak bergantung pada konfigurasi PHP apapun
$stmt = $pdo->query("SELECT id, npm, nama, jurusan FROM mahasiswa ORDER BY id DESC");
$list = $stmt->fetchAll(PDO::FETCH_ASSOC);

$msg = isset($_GET['msg']) ? $_GET['msg'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Mahasiswa</title>
<style>
:root{--blue:#4361ee;--blue-dk:#3a56d4;--red:#ef233c;--red-dk:#d90429;--orange:#f48c06;--orange-dk:#dc7b00;--bg:#f1f3f9;--white:#ffffff;--text:#1e1e2e;--muted:#6c6c8a;--border:#e2e8f0;}
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Segoe UI',system-ui,sans-serif;background:var(--bg);min-height:100vh;padding:40px 20px;color:var(--text);}
.wrap{max-width:960px;margin:0 auto;}
.page-header{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;}
.page-title{font-size:22px;font-weight:700;}
.page-sub{font-size:13px;color:var(--muted);margin-top:3px;}
.btn{display:inline-flex;align-items:center;gap:6px;padding:9px 18px;border-radius:8px;font-size:14px;font-weight:500;cursor:pointer;border:none;text-decoration:none;font-family:inherit;transition:filter .15s,transform .1s;}
.btn:active{transform:scale(.97);}
.btn:hover{filter:brightness(.92);}
.btn-blue{background:var(--blue);color:#fff;}
.btn-orange{background:var(--orange);color:#fff;}
.btn-red{background:var(--red);color:#fff;}
.btn-ghost{background:#f0f0f5;color:var(--muted);}
.btn-sm{padding:5px 13px;font-size:12px;border-radius:6px;}
.alert{padding:12px 16px;border-radius:8px;font-size:14px;margin-bottom:20px;}
.alert-ok{background:#d1fae5;color:#065f46;}
.alert-err{background:#fee2e2;color:#991b1b;}
.card{background:var(--white);border-radius:10px;box-shadow:0 4px 20px rgba(0,0,0,.08);overflow:hidden;}
table{width:100%;border-collapse:collapse;font-size:14px;}
thead{background:var(--blue);color:#fff;}
thead th{padding:14px 16px;text-align:left;font-size:13px;font-weight:600;}
tbody tr{border-bottom:1px solid var(--border);transition:background .12s;}
tbody tr:last-child{border-bottom:none;}
tbody tr:hover{background:#f8f9ff;}
tbody td{padding:13px 16px;vertical-align:middle;}
.col-no{width:50px;color:var(--muted);font-size:13px;}
.col-aksi{width:150px;}
.badge{display:inline-block;background:#eff3ff;color:var(--blue);padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600;}
.aksi-wrap{display:flex;gap:6px;}
.empty-state{text-align:center;padding:60px 20px;color:var(--muted);}
.empty-state .ico{font-size:48px;opacity:.4;margin-bottom:12px;}
.empty-state p{font-size:15px;margin-bottom:16px;}

/* Modal */
.backdrop{position:fixed;inset:0;background:rgba(10,10,25,.55);backdrop-filter:blur(4px);z-index:1000;display:flex;align-items:center;justify-content:center;opacity:0;pointer-events:none;transition:opacity .22s;}
.backdrop.show{opacity:1;pointer-events:all;}
.modal{background:#fff;border-radius:16px;padding:40px 32px 30px;width:100%;max-width:390px;text-align:center;box-shadow:0 24px 64px rgba(0,0,0,.22);transform:translateY(20px) scale(.96);transition:transform .22s,opacity .22s;opacity:0;}
.backdrop.show .modal{transform:translateY(0) scale(1);opacity:1;}
.modal-ico{width:72px;height:72px;border-radius:50%;background:#fee2e2;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;}
.modal-ico svg{width:34px;height:34px;stroke:var(--red);fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;}
.modal h3{font-size:19px;font-weight:700;margin-bottom:10px;}
.modal .desc{font-size:14px;color:var(--muted);line-height:1.65;margin-bottom:28px;}
.modal .desc strong{color:var(--text);font-weight:600;}
.modal-btns{display:flex;gap:10px;}
.modal-btns .btn{flex:1;justify-content:center;padding:11px;}
</style>
</head>
<body>
<div class="wrap">

<div class="page-header">
    <div>
        <div class="page-title">Data Mahasiswa</div>
        <div class="page-sub">Sistem Pendataan Mahasiswa &mdash; Praktikum 3</div>
    </div>
    <a href="tambah.php" class="btn btn-blue">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Tambah Data
    </a>
</div>

<?php if ($msg === 'hapus_ok'): ?>
    <div class="alert alert-ok">&#10003;&nbsp; Data berhasil dihapus.</div>
<?php elseif ($msg === 'hapus_gagal'): ?>
    <div class="alert alert-err">&#10005;&nbsp; Gagal menghapus data.</div>
<?php elseif ($msg === 'tambah_ok'): ?>
    <div class="alert alert-ok">&#10003;&nbsp; Data berhasil ditambahkan.</div>
<?php elseif ($msg === 'edit_ok'): ?>
    <div class="alert alert-ok">&#10003;&nbsp; Data berhasil diperbarui.</div>
<?php endif; ?>

<div class="card">
    <table>
        <thead>
            <tr>
                <th class="col-no">No</th>
                <th>NIM</th>
                <th>Nama Mahasiswa</th>
                <th>Jurusan</th>
                <th class="col-aksi">Aksi</th>
            </tr>
        </thead>
        <tbody>
<?php if (empty($list)): ?>
            <tr>
                <td colspan="5">
                    <div class="empty-state">
                        <div class="ico">&#128194;</div>
                        <p>Belum ada data mahasiswa.</p>
                        <a href="tambah.php" class="btn btn-blue">+ Tambah Sekarang</a>
                    </div>
                </td>
            </tr>
<?php else: ?>
<?php
$no = 1;
foreach ($list as $mhs):
    $id      = (int) $mhs['id'];
    $npm     = htmlspecialchars($mhs['npm'],     ENT_QUOTES, 'UTF-8');
    $nama    = htmlspecialchars($mhs['nama'],    ENT_QUOTES, 'UTF-8');
    $jurusan = htmlspecialchars($mhs['jurusan'], ENT_QUOTES, 'UTF-8');
?>
            <tr>
                <td class="col-no"><?php echo $no++; ?></td>
                <td><span class="badge"><?php echo $npm; ?></span></td>
                <td><?php echo $nama; ?></td>
                <td><?php echo $jurusan; ?></td>
                <td>
                    <div class="aksi-wrap">
                        <a href="edit.php?id=<?php echo $id; ?>" class="btn btn-orange btn-sm">Edit</a>
                        <button
                            class="btn btn-red btn-sm"
                            data-id="<?php echo $id; ?>"
                            data-nama="<?php echo $nama; ?>"
                            onclick="bukaModal(this)"
                        >Hapus</button>
                    </div>
                </td>
            </tr>
<?php endforeach; ?>
<?php endif; ?>
        </tbody>
    </table>
</div>

</div><!-- /wrap -->

<!-- Modal Hapus -->
<div class="backdrop" id="backdrop">
    <div class="modal">
        <div class="modal-ico">
            <svg viewBox="0 0 24 24">
                <polyline points="3 6 5 6 21 6"/>
                <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>
                <path d="M10 11v6"/><path d="M14 11v6"/>
                <path d="M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2"/>
            </svg>
        </div>
        <h3>Hapus Data Mahasiswa</h3>
        <p class="desc">
            Anda akan menghapus data<br>
            <strong id="modalNama"></strong><br>
            Tindakan ini tidak dapat dibatalkan.
        </p>
        <div class="modal-btns">
            <button class="btn btn-ghost" onclick="tutupModal()">Batal</button>
            <a id="modalUrl" href="#" class="btn btn-red">Ya, Hapus</a>
        </div>
    </div>
</div>

<script>
function bukaModal(btn) {
    var id   = btn.getAttribute('data-id');
    var nama = btn.getAttribute('data-nama');
    document.getElementById('modalNama').textContent = nama;
    document.getElementById('modalUrl').setAttribute('href', 'hapus.php?id=' + id);
    document.getElementById('backdrop').classList.add('show');
}
function tutupModal() {
    document.getElementById('backdrop').classList.remove('show');
}
document.getElementById('backdrop').addEventListener('click', function(e) {
    if (e.target === this) tutupModal();
});
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') tutupModal();
});
</script>
</body>
</html>
