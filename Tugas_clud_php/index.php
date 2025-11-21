<?php
require_once __DIR__ . '/config/database.php';

$keyword = $_GET['keyword'] ?? '';
$filterProdi = $_GET['prodi'] ?? '';
$sort = $_GET['sort'] ?? 'id';
$order = strtoupper($_GET['order'] ?? 'DESC') === 'ASC' ? 'ASC' : 'DESC';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 5;
$offset = ($page - 1) * $perPage;

$allowedSort = ['id','nim','nama','angkatan'];
if (!in_array($sort, $allowedSort)) $sort = 'id';

$where = [];
$params = [];

if ($keyword !== '') {
    $where[] = "(nama LIKE :keyword OR nim LIKE :keyword)";
    $params[':keyword'] = "%$keyword%";
}
if ($filterProdi !== '') {
    $where[] = "prodi = :prodi";
    $params[':prodi'] = $filterProdi;
}

$whereSql = '';
if (count($where)) $whereSql = 'WHERE ' . implode(' AND ', $where);

$countStmt = $conn->prepare("SELECT COUNT(*) FROM mahasiswa $whereSql");
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$pages = max(1, ceil($total / $perPage));

$sql = "SELECT * FROM mahasiswa $whereSql ORDER BY $sort $order LIMIT :offset, :limit";
$stmt = $conn->prepare($sql);
foreach ($params as $k=>$v) $stmt->bindValue($k, $v);
$stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
$stmt->bindValue(':limit', (int)$perPage, PDO::PARAM_INT);
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

function qs($overrides = []) {
    $qs = array_merge($_GET, $overrides);
    return http_build_query($qs);
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Sistem Data Mahasiswa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
:root{--bg:#eef4ff;--card:#fff;--accent:#0b66ff;--muted:#66778a}
body{background:var(--bg);font-family:Inter,system-ui,Arial;color:#1f2937}
.navbar{background:linear-gradient(90deg,var(--accent),#1b82ff);box-shadow:0 4px 18px rgba(11,102,255,0.12)}
.navbar-brand{color:#fff;font-weight:700}
.card-modern{background:var(--card);border-radius:14px;padding:24px;box-shadow:0 6px 30px rgba(15,23,42,0.06)}
.table thead th{background:#e8f1ff;border-bottom:0}
.table tbody tr:hover{background:#f7fbff}
.btn-primary{background:var(--accent);border-color:var(--accent)}
.btn-toggle{background:transparent;border:0;color:#fff}
.footer{color:var(--muted);text-align:center;margin-top:36px}
.dark-mode{--bg:#0b1220;--card:#071124;color:#e6eef8;--accent:#2f9fff;--muted:#9fb4d6}
</style>
</head>
<body>
<nav class="navbar py-3">
  <div class="container d-flex justify-content-between align-items-center">
    <div class="navbar-brand">Sistem Data Mahasiswa</div>
    <div>
        <button id="themeToggle" class="btn-toggle me-2" title="Toggle dark mode"><i class="fa-solid fa-moon"></i></button>
        <a href="create.php" class="btn btn-light btn-sm"><i class="fa-solid fa-plus"></i> Tambah</a>
    </div>
  </div>
</nav>

<div class="container my-5">
  <div class="card-modern">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="mb-0" style="color:var(--accent)"><i class="fa-solid fa-book-open"></i> Daftar Mahasiswa</h4>
      <div class="text-muted">Total: <?= $total ?></div>
    </div>

    <form class="row g-2 mb-3" method="get">
      <div class="col-md-5">
        <input class="form-control" name="keyword" placeholder="Cari nama atau NIM..." value="<?= htmlspecialchars($keyword) ?>">
      </div>
      <div class="col-md-3">
        <select name="prodi" class="form-select">
          <option value="">Semua Prodi</option>
          <?php foreach (['Sistem Informasi','Informatika','Teknik Komputer','Manajemen'] as $p): ?>
            <option value="<?= $p ?>" <?= $filterProdi==$p ? 'selected' : '' ?>><?= $p ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <select name="sort" class="form-select">
          <option value="id" <?= $sort=='id' ? 'selected' : '' ?>>Urut default</option>
          <option value="nim" <?= $sort=='nim' ? 'selected' : '' ?>>Urut NIM</option>
          <option value="nama" <?= $sort=='nama' ? 'selected' : '' ?>>Urut Nama</option>
          <option value="angkatan" <?= $sort=='angkatan' ? 'selected' : '' ?>>Urut Angkatan</option>
        </select>
      </div>
      <div class="col-md-1">
        <select name="order" class="form-select">
          <option value="DESC" <?= $order=='DESC' ? 'selected' : '' ?>>DESC</option>
          <option value="ASC" <?= $order=='ASC' ? 'selected' : '' ?>>ASC</option>
        </select>
      </div>
      <div class="col-md-1 d-grid">
        <button class="btn btn-primary">Cari</button>
      </div>
    </form>

    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th style="width:60px">No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Prodi</th>
            <th>Angkatan</th>
            <th>Foto</th>
            <th style="width:160px">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$data): ?>
            <tr><td colspan="7" class="text-center text-muted">Tidak ada data.</td></tr>
          <?php else: foreach ($data as $i=>$r): ?>
            <tr>
              <td><?= $offset + $i + 1 ?></td>
              <td><?= htmlspecialchars($r['nim']) ?></td>
              <td><?= htmlspecialchars($r['nama']) ?></td>
              <td><?= htmlspecialchars($r['prodi']) ?></td>
              <td><?= htmlspecialchars($r['angkatan']) ?></td>
              <td>
                <?php if ($r['foto']): ?>
                  <img src="uploads/<?= htmlspecialchars($r['foto']) ?>" width="56" height="56" style="object-fit:cover;border-radius:8px" alt="foto">
                <?php else: ?>
                  <span class="text-muted">-</span>
                <?php endif; ?>
              </td>
              <td>
                <a href="edit.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-warning me-1"><i class="fa-solid fa-pen"></i> Edit</a>
                <a href="delete.php?id=<?= $r['id'] ?>" onclick="return confirm('Hapus data ini?')" class="btn btn-sm btn-danger"><i class="fa-solid fa-trash"></i> Hapus</a>
              </td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>

    <nav>
      <ul class="pagination justify-content-center">
        <?php for($p=1;$p<=$pages;$p++): ?>
          <li class="page-item <?= $p==$page ? 'active' : '' ?>"><a class="page-link" href="?<?= qs(['page'=>$p]) ?>"><?= $p ?></a></li>
        <?php endfor; ?>
      </ul>
    </nav>

  </div>
</div>

<footer class="footer">© <?= date('Y') ?> Sistem Informasi Mahasiswa</footer>

<script>
const root = document.documentElement;
const toggle = document.getElementById('themeToggle');
const current = localStorage.getItem('theme') || 'light';
if (current === 'dark') document.documentElement.classList.add('dark-mode');
toggle.addEventListener('click', ()=> {
    document.documentElement.classList.toggle('dark-mode');
    const isDark = document.documentElement.classList.contains('dark-mode');
    localStorage.setItem('theme', isDark ? 'dark' : 'light');
});
</script>
</body>
</html>
