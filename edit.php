<?php include "koneksi.php";
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
if (isset($_POST['update'])) {
    $judul = trim($_POST['judul']); $isi = trim($_POST['isi']); $penulis = trim($_POST['penulis']);
    if ($judul && $isi && $penulis) {
        $stmt = mysqli_prepare($koneksi, "UPDATE berita SET judul=?, isi=?, penulis=? WHERE id_berita=?");
        mysqli_stmt_bind_param($stmt, "sssi", $judul, $isi, $penulis, $id);
        mysqli_stmt_execute($stmt);
        header("Location: detail.php?id=$id"); exit;
    }
    $error = "Semua field wajib diisi!";
}
$stmt = mysqli_prepare($koneksi, "SELECT * FROM berita WHERE id_berita=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$r = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
include "header.php";
if (!$r) { echo "<p>Berita tidak ditemukan.</p>"; }
else { ?>
<h2>Edit Berita</h2>
<?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
<form method="post">
  <input type="hidden" name="id" value="<?php echo $r['id_berita']; ?>">
  <label>Judul</label><input type="text" name="judul" value="<?php echo e($r['judul']); ?>">
  <label>Penulis</label><input type="text" name="penulis" value="<?php echo e($r['penulis']); ?>">
  <label>Isi Berita</label><textarea name="isi" rows="10"><?php echo e($r['isi']); ?></textarea>
  <input type="submit" name="update" value="Update">
</form>
<?php }
include "footer.php"; ?>
