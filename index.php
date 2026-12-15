<?php
session_start();
include 'koneksi.php';

// === LOGIN ===
if (isset($_POST['login'])) {
    $u = mysqli_real_escape_string($koneksi, $_POST['username']);
    $p = md5($_POST['password']);
    $q = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$u' AND password='$p'");
    if (mysqli_num_rows($q) == 1) {
        $d = mysqli_fetch_assoc($q);
        $_SESSION['username'] = $d['username'];
        $_SESSION['role'] = $d['role'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Username / password salah!";
    }
}
if (isset($_GET['logout'])) { session_destroy(); header("Location: index.php"); exit; }

$isLogin = isset($_SESSION['username']);
$role = $isLogin ? $_SESSION['role'] : 'demo';
$isAdmin = ($role == 'admin');
$isMahasiswa = ($role == 'mahasiswa');

// === CRUD: TAMBAH / EDIT - SUDAH ADA CEK NIM DUPLIKAT ===
if (isset($_POST['simpan']) && $role != 'demo') {
    $id = $_POST['editId'];
    $nim = mysqli_real_escape_string($koneksi, $_POST['nim']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $prodi = mysqli_real_escape_string($koneksi, $_POST['prodi']);
    $nilai = (int)$_POST['nilai'];

    // CEK NIM DUPLIKAT - kalau edit, kecualikan data dirinya sendiri
    $idCek = ($id != "") ? (int)$id : 0;
    $cek = mysqli_query($koneksi, "SELECT id FROM mahasiswa WHERE nim='$nim' AND id != '$idCek'");
    if (mysqli_num_rows($cek) > 0) {
        $_SESSION['pesan_error'] = "❌ Gagal! NIM $nim sudah ada. Pakai NIM lain atau Edit data yang lama.";
        header("Location: index.php?tab=mahasiswa"); exit;
    }

    if ($id != "") {
        if ($isAdmin) mysqli_query($koneksi, "UPDATE mahasiswa SET nim='$nim', nama='$nama', prodi='$prodi', nilai='$nilai' WHERE id='$id'");
    } else {
        mysqli_query($koneksi, "INSERT INTO mahasiswa (nim,nama,prodi,nilai) VALUES ('$nim','$nama','$prodi','$nilai')");
    }
    $_SESSION['pesan_sukses'] = "✅ Data $nama (NIM $nim) berhasil disimpan!";
    header("Location: index.php?tab=mahasiswa"); exit;
}
if (isset($_GET['hapus']) && $isAdmin) {
    mysqli_query($koneksi, "DELETE FROM mahasiswa WHERE id='".(int)$_GET['hapus']."'");
    header("Location: index.php?tab=mahasiswa"); exit;
}
$edit = null;
if (isset($_GET['edit']) && $isAdmin) {
    $edit = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id='".(int)$_GET['edit']."'"));
}
$cari = isset($_GET['cari']) ? mysqli_real_escape_string($koneksi, $_GET['cari']) : "";
$mhs = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE nama LIKE '%$cari%' OR nim LIKE '%$cari%' ORDER BY id DESC");
$totalMhs = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM mahasiswa"));
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Database Mahasiswa PI B - Universitas Citra Bangsa</title>
<link rel="stylesheet" href="style.css">
<style>
/* ===== BURGER MENU - HP / TABLET ===== */
.burger{
  display:none;
  width:calc(100% - 32px);
  margin:12px 16px 0 16px;
  padding:12px;
  font-size:16px;
  font-weight:800;
  border:none;
  border-radius:12px;
  background:#4f46e5;
  color:#fff;
  cursor:pointer;
}
@media (max-width:900px){
  .burger{ display:block; }
  nav{
    display:none !important;
    flex-direction:column;
    gap:8px;
    background:#fff;
    margin:10px 16px;
    padding:12px;
    border-radius:16px;
    box-shadow:0 10px 25px rgba(0,0,0,.12);
  }
  nav.show{ display:flex !important; }
  nav a{ width:100%; }
  nav a button{ width:100%; text-align:left; padding:12px; }
  .topbar{ flex-direction:column; align-items:flex-start; gap:10px; }
  .hero{ flex-direction:column; text-align:center; }
  .cards{ grid-template-columns:1fr 1fr !important; }
  .grid2{ grid-template-columns:1fr !important; }
  table{ font-size:13px; }
}
@media (max-width:480px){
  .cards{ grid-template-columns:1fr !important; }
  .form-grid{ grid-template-columns:1fr !important; }
}
</style>
</head>
<body>

<?php if (!$isLogin): ?>
<!-- ===== LOGIN MENARIK ===== -->
<div class="login-wrap">
  <div class="login-left">
    <div class="login-brand">🎓 PRAKTIKUM</div>
    <h1>CRUD Database<br><span>Struktur Data</span></h1>
    <p>Belajar Create, Read, Update, Delete + Stack, Queue & Linked List dalam satu aplikasi. PHP + MySQL.</p>
    <div class="login-features">
      <span>✅ Login Admin & Mahasiswa</span>
      <span>📦 Stack • Queue • Linked List</span>
      <span>💾 Tersimpan di Database</span>
    </div>
    <div style="margin-top:18px; background:rgba(255,255,255,.15); padding:10px 14px; border-radius:12px; font-weight:700;">
      👨‍🎓 Mahasiswa Semester 3 Kelas B — Struktur Data 2026
    </div>
  </div>
  <div class="login-card">
    <div class="login-icon">👋</div>
    <h2>Selamat Datang!</h2>
    <p class="sub">Silakan login untuk mulai praktikum</p>
    <?php if(isset($error)) echo "<p class='err'>$error</p>"; ?>
    <form method="POST">
      <label>👤 Username</label>
      <input name="username" placeholder="admin / mahasiswa" value="admin" required>
      <label>🔒 Password</label>
      <input name="password" type="password" placeholder="••••••••" value="admin123" required>
      <button type="submit" name="login" class="btn-login">Masuk →</button>
    </form>
    <div class="demo-box">
      <b>🔑 Akun Demo — Klik untuk isi otomatis:</b><br>
      <button type="button" onclick="document.querySelector('[name=username]').value='admin';document.querySelector('[name=password]').value='admin123'" class="chip">Admin • admin / admin123</button><br>
      <button type="button" onclick="document.querySelector('[name=username]').value='mahasiswa';document.querySelector('[name=password]').value='mhs123'" class="chip">Mahasiswa • mahasiswa / mhs123</button>
    </div>
  </div>
</div>

<?php else: ?>
<!-- ===== HEADER ===== -->
<header class="topbar">
  <div class="brand">
    <div class="logo" style="background:white; border-radius:50%; width:90px; height:90px; display:flex; align-items:center; justify-content:center; box-shadow:0 4px 15px rgba(0,0,0,0.2); border:3px solid white; padding:0; overflow:hidden; flex-shrink:0;"><img src="logo.png" style="width:82px; height:82px; object-fit:cover;"></div>
    <div>
      <h2>Database Mahasiswa PI B</h2>
      <span>Universitas Citra Bangsa</span>
    </div>
  </div>
  <div class="userbox">
    <span class="badge-role <?= $role ?>">👤 <?= strtoupper($_SESSION['username']) ?> • <?= strtoupper($role) ?></span>
    <a href="?logout=1"><button class="btn-logout">Logout</button></a>
  </div>
</header>

<!-- ===== NAV + BURGER ===== -->
<button class="burger" onclick="document.getElementById('mainNav').classList.toggle('show')">☰ Menu</button>
<nav id="mainNav">
  <a href="?tab=dashboard"><button class="<?= $tab=='dashboard'?'active':'' ?>">🏠 Dashboard</button></a>
  <a href="?tab=mahasiswa"><button class="<?= $tab=='mahasiswa'?'active':'' ?>">👨‍🎓 Data Mahasiswa</button></a>
  <a href="?tab=stack"><button class="<?= $tab=='stack'?'active':'' ?>">📚 Stack</button></a>
  <a href="?tab=queue"><button class="<?= $tab=='queue'?'active':'' ?>">🚶 Queue</button></a>
  <a href="?tab=linked"><button class="<?= $tab=='linked'?'active':'' ?>">🔗 Linked List</button></a>
</nav>

<main>
<?php if ($tab=='dashboard'): ?>
  <div class="hero">
    <div><h1>Halo, <?= ucfirst($_SESSION['username']) ?>! 👋</h1><p>Selamat datang di praktikum. Kamu login sebagai <b><?= strtoupper($role) ?></b> — <?= $isAdmin ? "kamu bisa semua CRUD." : "kamu bisa lihat + tambah data." ?></p><p style="margin-top:8px; background:rgba(255,255,255,.2); display:inline-block; padding:6px 12px; border-radius:999px; font-size:13px; font-weight:700;">👨‍🎓 Mahasiswa Semester 3 Kelas B — Struktur Data 2026</p></div>
    <div class="hero-emoji">💻</div>
  </div>
  <div class="cards">
    <div class="card c1"><div class="card-icon">👨‍🎓</div><h3><?= $totalMhs ?></h3><p>Total Mahasiswa</p><small>Dari database MySQL</small></div>
    <div class="card c2"><div class="card-icon">📚</div><h3>3</h3><p>Modul Struktur Data</p><small>Stack, Queue, Linked List</small></div>
    <div class="card c3"><div class="card-icon">🔄</div><h3>4</h3><p>Operasi CRUD</p><small>Create, Read, Update, Delete</small></div>
    <div class="card c4"><div class="card-icon">🔐</div><h3>2</h3><p>Level Login</p><small>Admin & Mahasiswa</small></div>
  </div>
  <div class="grid2">
    <div class="box">
      <h3>🔐 Hak Akses Kamu</h3>
      <table class="mini">
        <tr><th>Fitur</th><th>Admin</th><th>Mahasiswa</th></tr>
        <tr><td>👀 Lihat</td><td>✅</td><td>✅</td></tr>
        <tr><td>➕ Tambah</td><td>✅</td><td>✅</td></tr>
        <tr><td>✏️ Edit / 🗑️ Hapus</td><td>✅</td><td>❌</td></tr>
        <tr><td>Pop / Dequeue / Clear</td><td>✅</td><td>❌</td></tr>
      </table>
    </div>
    <div class="box">
      <h3>💡 Konsep Hari Ini</h3>
      <div class="konsep"><b>Stack</b><span>LIFO — Terakhir masuk, pertama keluar. Seperti tumpukan piring.</span></div>
      <div class="konsep"><b>Queue</b><span>FIFO — Pertama masuk, pertama keluar. Seperti antrean loket.</span></div>
      <div class="konsep"><b>Linked List</b><span>Node berantai — tiap data menunjuk ke data berikutnya.</span></div>
    </div>
  </div>
<?php endif; ?>

<?php if ($tab=='mahasiswa'): ?>
  <div class="box">
    <h3><?= $edit ? "✏️ Edit Mahasiswa" : "➕ Tambah Mahasiswa" ?></h3>
    <?php if(isset($_SESSION['pesan_error'])){ echo "<p style='background:#fee2e2;color:#b91c1c;padding:10px 14px;border-radius:10px;font-weight:700;margin-bottom:12px;'>".$_SESSION['pesan_error']."</p>"; unset($_SESSION['pesan_error']); } ?>
    <?php if(isset($_SESSION['pesan_sukses'])){ echo "<p style='background:#dcfce7;color:#166534;padding:10px 14px;border-radius:10px;font-weight:700;margin-bottom:12px;'>".$_SESSION['pesan_sukses']."</p>"; unset($_SESSION['pesan_sukses']); } ?>
    <form method="POST" class="form-grid">
      <input type="hidden" name="editId" value="<?= $edit['id'] ?? '' ?>">
      <input name="nim" placeholder="🔢 NIM — contoh 2024001" value="<?= $edit['nim'] ?? '' ?>" required>
      <input name="nama" placeholder="👤 Nama Lengkap" value="<?= $edit['nama'] ?? '' ?>" required>
      <select name="prodi">
        <option <?= (@$edit['prodi']=='Teknik Informatika')?'selected':'' ?>>Teknik Informatika</option>
        <option <?= (@$edit['prodi']=='Pendidikan Teknik Informatika')?'selected':'' ?>>Pendidikan Teknik Informatika</option>
        <option <?= (@$edit['prodi']=='Informatika')?'selected':'' ?>>Informatika</option>
        <option <?= (@$edit['prodi']=='Sistem Informasi')?'selected':'' ?>>Sistem Informasi</option>
        <option <?= (@$edit['prodi']=='PGSD')?'selected':'' ?>>PGSD</option>
      </select>
      <input name="nilai" type="number" placeholder="⭐ Nilai 0-100" value="<?= $edit['nilai'] ?? '' ?>">
      <button type="submit" name="simpan" class="btn-save">💾 Simpan Data</button>
      <a href="?tab=mahasiswa"><button type="button" class="secondary">Batal</button></a>
    </form>
    <?php if($isMahasiswa) echo "<p class='hint'>ℹ️ Mahasiswa: hanya bisa Tambah, tidak bisa Edit/Hapus.</p>"; ?>
  </div>
  <div class="box">
    <form method="GET" class="search-row">
      <input type="hidden" name="tab" value="mahasiswa">
      <input name="cari" placeholder="🔍 Cari Nama / NIM..." value="<?= $cari ?>">
      <button type="submit">Cari</button>
    </form>
    <table>
      <tr><th>No</th><th>NIM</th><th>Nama</th><th>Prodi</th><th>Nilai</th><th>Aksi</th></tr>
      <?php $no=1; while($d=mysqli_fetch_assoc($mhs)): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><b><?= $d['nim'] ?></b></td>
        <td><?= $d['nama'] ?></td>
        <td><span class="pill"><?= $d['prodi'] ?></span></td>
        <td><span class="nilai <?= $d['nilai']>=85?'baik':($d['nilai']>=70?'cukup':'kurang') ?>"><?= $d['nilai'] ?></span></td>
        <td>
          <?php if($isAdmin): ?>
            <a href="?tab=mahasiswa&edit=<?= $d['id'] ?>"><button class="btn-mini">✏️ Edit</button></a>
            <a href="?hapus=<?= $d['id'] ?>" onclick="return confirm('Hapus data ini?')"><button class="danger btn-mini">🗑️ Hapus</button></a>
          <?php else: ?><span style="color:#999">🔒 Hanya Admin</span><?php endif; ?>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
<?php endif; ?>

<?php if ($tab=='stack'): ?>
  <div class="box">
    <h3>📚 Stack — LIFO <small>Terakhir Masuk, Pertama Keluar</small></h3>
    <p class="hint">Contoh: tumpukan piring. Push = taruh di atas, Pop = ambil dari atas.</p>
    <div class="input-row"><input id="inStack" placeholder="Masukkan nilai..."><button onclick="pushStack()">➕ Push</button>
    <button onclick="popStack()" <?= !$isAdmin?'disabled':'' ?>>⬆️ Pop (Admin)</button>
    <button onclick="clearStack()" class="danger" <?= !$isAdmin?'disabled':'' ?>>🧹 Clear (Admin)</button></div>
    <div id="visStack" class="vis"></div><p id="logStack"></p>
  </div>
<?php endif; ?>

<?php if ($tab=='queue'): ?>
  <div class="box">
    <h3>🚶 Queue — FIFO <small>Pertama Masuk, Pertama Keluar</small></h3>
    <p class="hint">Contoh: antrean loket. Enqueue = masuk antrean, Dequeue = keluar antrean.</p>
    <div class="input-row"><input id="inQueue" placeholder="Masukkan nilai..."><button onclick="enQueue()">➕ Enqueue</button>
    <button onclick="deQueue()" <?= !$isAdmin?'disabled':'' ?>>➡️ Dequeue (Admin)</button>
    <button onclick="clearQueue()" class="danger" <?= !$isAdmin?'disabled':'' ?>>🧹 Clear (Admin)</button></div>
    <div id="visQueue" class="vis row"></div><p id="logQueue"></p>
  </div>
<?php endif; ?>

<?php if ($tab=='linked'): ?>
  <div class="box">
    <h3>🔗 Linked List <small>Node Berantai</small></h3>
    <p class="hint">Tiap kotak adalah Node. Panah → menunjukkan Node berikutnya, terakhir NULL.</p>
    <div class="input-row"><input id="inLinked" placeholder="Masukkan nilai...">
    <button onclick="llAddBack()">➕ Insert Belakang</button>
    <button onclick="llAddFront()">⬅️ Insert Depan</button>
    <button onclick="llDelFront()" <?= !$isAdmin?'disabled':'' ?>>🗑️ Hapus Depan</button>
    <button onclick="llDelBack()" <?= !$isAdmin?'disabled':'' ?>>🗑️ Hapus Belakang</button></div>
    <div id="visLinked" class="vis row"></div><p id="logLinked"></p>
  </div>
<?php endif; ?>
</main>

<!-- ===== FOOTER ===== -->
<footer style="text-align:center; padding:20px; line-height:1.7;">
  <div style="font-weight:700; font-size:15px; color:#1e293b;"> Database Mahasiswa PI B • PHP + MySQL</div>
  <div style="background:linear-gradient(135deg,#4f46e5,#7c3aed); color:#fff; display:inline-block; padding:7px 18px; border-radius:999px; font-weight:700; margin-top:8px;">
    👨‍🎓 Mahasiswa Semester 3 Kelas B — Struktur Data 2026
  </div>
  <div style="font-size:12px; color:#64748b; margin-top:8px;">Login Admin: admin / admin123 • Mahasiswa: mahasiswa / mhs123</div>
</footer>
<?php endif; ?>

<script>const ROLE = "<?= $role ?>";</script>
<script src="script.js"></script>
</body>
</html>