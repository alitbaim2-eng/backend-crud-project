<?php
require_once __DIR__ . '/config/database.php';

$id = $_GET['id'] ?? null;
if (!$id) die('ID tidak diberikan.');

$stmt = $conn->prepare('SELECT * FROM mahasiswa WHERE id = ?');
$stmt->execute([$id]);
$m = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$m) die('Data tidak ditemukan.');

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim = trim($_POST['nim'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $prodi = trim($_POST['prodi'] ?? '');
    $angkatan = (int)($_POST['angkatan'] ?? 0);

    if ($nim === '') $errors[] = 'NIM wajib diisi.';
    if ($nama === '') $errors[] = 'Nama wajib diisi.';
    if ($prodi === '') $errors[] = 'Prodi wajib dipilih.';
    if ($angkatan <= 1900) $errors[] = 'Angkatan tidak valid.';

    $fotoName = $m['foto'];
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg','jpeg','png'])) $errors[] = 'Format foto harus jpg/jpeg/png.';
        if ($_FILES['foto']['size'] > 2 * 1024 * 1024) $errors[] = 'Ukuran foto maksimal 2MB.';
        if (!$errors) {
            $fotoName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/','_', $_FILES['foto']['name']);
            move_uploaded_file($_FILES['foto']['tmp_name'], __DIR__ . '/uploads/' . $fotoName);
        }
    }

    if (!$errors) {
        $u = $conn->prepare('UPDATE mahasiswa SET nim=?, nama=?, prodi=?, angkatan=?, foto=? WHERE id=?');
        $u->execute([$nim,$nama,$prodi,$angkatan,$fotoName,$id]);
        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Edit Mahasiswa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{background:#eef4ff;font-family:Inter,system-ui,Arial}.container{max-width:720px;margin:40px auto}.card{border-radius:12px;padding:20px;box-shadow:0 6px 24px rgba(13,38,76,0.06);background:#fff}.preview{width:120px;height:120px;border-radius:8px;object-fit:cover;border:1px solid #ddd}</style>
</head><body>
<div class="container"><div class="card"><h4 style="color:#0b66ff">✏️ Edit Mahasiswa</h4>
<?php if ($errors): ?><div class="alert alert-danger"><ul><?php foreach($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?></ul></div><?php endif; ?>
<form method="post" enctype="multipart/form-data" id="formEdit" novalidate>
  <div class="row g-3">
    <div class="col-md-6"><label class="form-label">NIM</label><input class="form-control" name="nim" required value="<?= htmlspecialchars($m['nim']) ?>"></div>
    <div class="col-md-6"><label class="form-label">Nama</label><input class="form-control" name="nama" required value="<?= htmlspecialchars($m['nama']) ?>"></div>
    <div class="col-md-6"><label class="form-label">Prodi</label>
      <select name="prodi" class="form-select" required>
        <option value="">-- Pilih --</option>
        <?php foreach(['Sistem Informasi','Informatika','Teknik Komputer','Manajemen'] as $p): ?>
          <option value="<?= $p ?>" <?= $m['prodi']==$p ? 'selected' : '' ?>><?= $p ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-6"><label class="form-label">Angkatan</label><input class="form-control' name='angkatan' type='number' required value='<?= htmlspecialchars($m['angkatan']) ?>'></div>
    <div class="col-md-6"><label class="form-label'>Ganti Foto (optional)</label><input class="form-control" name="foto" id="fotoInput" type="file" accept="image/*"></div>
    <div class="col-md-6 d-flex align-items-center"><div><div class="mb-2">Preview:</div><?php if ($m['foto']): ?><img id="previewImg" class="preview" src="uploads/<?= htmlspecialchars($m['foto']) ?>"><?php else: ?><img id="previewImg" class="preview" src="" style="display:none"><?php endif; ?></div></div>
    <div class="col-12 d-flex gap-2"><button class="btn btn-primary" type="submit">Simpan</button><a href="index.php" class="btn btn-secondary">Batal</a></div>
  </div>
</form></div></div>
<script>document.getElementById('fotoInput').addEventListener('change', function(e){const f=e.target.files[0];const preview=document.getElementById('previewImg');if(!f){preview.style.display='none';return;}if(!['image/jpeg','image/jpg','image/png'].includes(f.type)){alert('Format file tidak diizinkan');e.target.value='';return;}if(f.size>2*1024*1024){alert('Ukuran file terlalu besar (max 2MB)');e.target.value='';return;}preview.src=URL.createObjectURL(f);preview.style.display='block'});(function(){var form=document.getElementById('formEdit');form.addEventListener('submit',function(e){if(!form.checkValidity()){e.preventDefault();e.stopPropagation();alert('Periksa kembali form.');}},false)})();</script>
</body></html>
