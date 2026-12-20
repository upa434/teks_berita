<?php include "koneksi.php"; include "header.php";
$perhal = 10;
$hal = max(1, (int)($_GET['hal'] ?? 1));
$total = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM berita"))[0];
$jmlhal = max(1, ceil($total / $perhal));
$mulai = ($hal - 1) * $perhal;
$q = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY tanggal DESC, id_berita DESC LIMIT $mulai, $perhal");
echo "<h2>Arsip Berita</h2><table><tr><th>No</th><th>Judul</th><th>Tanggal</th><th>Aksi</th></tr>";
$no = $mulai + 1;
while ($r = mysqli_fetch_assoc($q)) {
  echo "<tr><td>".$no++."</td><td><a href='detail.php?id={$r['id_berita']}'>".e($r['judul'])."</a></td>
  <td>".date('d-m-Y', strtotime($r['tanggal']))."</td>
  <td><a href='edit.php?id={$r['id_berita']}'>Edit</a> |
  <a href='delete.php?id={$r['id_berita']}' onclick=\"return confirm('Hapus berita ini?')\">Hapus</a></td></tr>";
}
echo "</table><p class='paging'>Halaman: ";
for ($i = 1; $i <= $jmlhal; $i++) echo $i == $hal ? "<b>$i</b> " : "<a href='arsip.php?hal=$i'>$i</a> ";
echo "</p>";
include "footer.php";
