<?php include "koneksi.php"; include "header.php";
$id = (int)($_GET['id'] ?? 0);
$stmt = mysqli_prepare($koneksi, "SELECT * FROM berita WHERE id_berita=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$r = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$r) { echo "<p>Berita tidak ditemukan.</p>"; }
else {
  echo "<div class='berita'><h2>".e($r['judul'])."</h2>
  <small>".date('d-m-Y H:i', strtotime($r['tanggal']))." | oleh ".e($r['penulis'])."</small>
  <p>".nl2br(e($r['isi']))."</p>
  <p><a href='edit.php?id={$r['id_berita']}'>Edit</a> |
     <a href='delete.php?id={$r['id_berita']}' onclick=\"return confirm('Hapus berita ini?')\">Hapus</a></p></div>";
}
include "footer.php";
