<?php include "koneksi.php";
if (isset($_POST['simpan'])) {
    $judul = trim($_POST['judul']); $isi = trim($_POST['isi']); $penulis = trim($_POST['penulis']);
    if ($judul && $isi && $penulis) {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO berita (judul, isi, penulis, tanggal) VALUES (?,?,?,NOW())");
        mysqli_stmt_bind_param($stmt, "sss", $judul, $isi, $penulis);
        mysqli_stmt_execute($stmt);
        header("Location: index.php"); exit;
    }
    $error = "Semua field wajib diisi!";
}
include "header.php"; ?>
<h2>Input Berita</h2>
<?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
<form method="post">
  <label>Judul</label><input type="text" name="judul" maxlength="200">
  <label>Penulis</label><input type="text" name="penulis" maxlength="100">
  <label>Isi Berita</label><textarea name="isi" rows="10"></textarea>
  <input type="submit" name="simpan" value="Simpan">
</form>
<?php include "footer.php"; ?>
