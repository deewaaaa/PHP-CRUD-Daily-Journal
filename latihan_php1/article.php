<?php
// READ: daftar artikel + pencarian
$cari = trim($_GET['cari'] ?? "");
$kata = "%" . $cari . "%";
$stmt = $conn->prepare("SELECT * FROM article WHERE judul LIKE ? OR isi LIKE ? OR tanggal LIKE ? OR username LIKE ? ORDER BY tanggal DESC, id DESC");
$stmt->bind_param("ssss", $kata, $kata, $kata, $kata);
$stmt->execute();
$daftar = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Form dipakai untuk tambah (id = 0) dan edit
function form_artikel($row)
{
    $id = (int) ($row['id'] ?? 0);
    ?>
    <div class="modal fade" id="modalForm<?= $id ?>" tabindex="-1">
      <div class="modal-dialog">
        <form class="modal-content" method="post" action="admin.php" enctype="multipart/form-data">
          <div class="modal-header">
            <h5 class="modal-title"><?= $id ? "Edit" : "Tambah" ?> Article</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body text-start">
            <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>" />
            <input type="hidden" name="aksi" value="simpan" />
            <input type="hidden" name="id" value="<?= $id ?>" />
            <label class="form-label">Judul</label>
            <input type="text" name="judul" class="form-control mb-3" required value="<?= htmlspecialchars($row['judul'] ?? "") ?>" />
            <label class="form-label">Isi</label>
            <textarea name="isi" class="form-control mb-3" rows="5" required><?= htmlspecialchars($row['isi'] ?? "") ?></textarea>
            <label class="form-label">Gambar (maks. 1 MB)</label>
            <input type="file" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.gif" />
            <?php if (!empty($row['gambar'])): ?>
              <small class="text-body-secondary">Kosongkan jika gambar tidak diganti.</small>
            <?php endif; ?>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan</button>
          </div>
        </form>
      </div>
    </div>
    <?php
}
?>
<h3 class="mb-3">Article</h3>

<?php if (!empty($_SESSION['pesan'])): ?>
  <div class="alert alert-info"><?= htmlspecialchars($_SESSION['pesan']) ?></div>
  <?php unset($_SESSION['pesan']); ?>
<?php endif; ?>

<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
  <button class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#modalForm0"><i class="bi bi-plus-lg"></i> Tambah Article</button>
  <form class="d-flex gap-2" method="get">
    <input type="search" name="cari" class="form-control" placeholder="Cari artikel..." value="<?= htmlspecialchars($cari) ?>" />
    <button class="btn btn-outline-primary">Cari</button>
  </form>
</div>
<?php form_artikel([]); ?>

<div class="table-responsive">
  <table class="table table-hover align-middle">
    <thead class="table-dark">
      <tr><th>No</th><th>Judul</th><th>Isi</th><th>Gambar</th><th>Aksi</th></tr>
    </thead>
    <tbody>
      <?php foreach ($daftar as $no => $row): ?>
      <tr>
        <td><?= $no + 1 ?></td>
        <td>
          <strong><?= htmlspecialchars($row['judul']) ?></strong><br />
          <small>pada: <?= htmlspecialchars($row['tanggal']) ?><br />oleh: <?= htmlspecialchars($row['username']) ?></small>
        </td>
        <td><?= nl2br(htmlspecialchars($row['isi'])) ?></td>
        <td>
          <?php if ($row['gambar'] != "" && is_file("img/" . $row['gambar'])): ?>
            <img src="img/<?= htmlspecialchars($row['gambar']) ?>" width="100" class="rounded" alt="" />
          <?php endif; ?>
        </td>
        <td class="text-nowrap">
          <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalForm<?= (int) $row['id'] ?>" title="Edit"><i class="bi bi-pencil"></i></button>
          <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalHapus<?= (int) $row['id'] ?>" title="Hapus"><i class="bi bi-trash"></i></button>
          <?php form_artikel($row); ?>
          <div class="modal fade" id="modalHapus<?= (int) $row['id'] ?>" tabindex="-1">
            <div class="modal-dialog">
              <form class="modal-content" method="post" action="admin.php">
                <div class="modal-body text-wrap">Yakin akan menghapus artikel "<?= htmlspecialchars($row['judul']) ?>"?</div>
                <div class="modal-footer">
                  <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>" />
                  <input type="hidden" name="aksi" value="hapus" />
                  <input type="hidden" name="id" value="<?= (int) $row['id'] ?>" />
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                  <button type="submit" class="btn btn-danger">Hapus</button>
                </div>
              </form>
            </div>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (!$daftar): ?>
      <tr><td colspan="5" class="text-center">Belum ada artikel</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
