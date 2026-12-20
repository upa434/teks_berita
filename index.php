<?php include "koneksi.php"; include "header.php";
$q = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY tanggal DESC, id_berita DESC LIMIT 5");
echo "<h2>Berita Terbaru</h2>";
if (mysqli_num_rows($q) == 0) echo "<p>Belum ada berita.</p>";
while ($r = mysqli_fetch_assoc($q)) {
    $ringkas = mb_substr(strip_tags($r['isi']), 0, 200);
    echo "<div class='berita'>
      <h3><a href='detail.php?id={$r['id_berita']}'>".e($r['judul'])."</a></h3>
      <small>".date('d-m-Y H:i', strtotime($r['tanggal']))." | oleh ".e($r['penulis'])."</small>
      <p>".e($ringkas)."... <a href='detail.php?id={$r['id_berita']}'>selengkapnya</a></p>
    </div>";
}
include "footer.php";
