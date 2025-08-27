<?php
$nama = 'Nama : Catur Zackylha Meiriska Putri';
$nim = 'NIM : E41240787';
$tugas1 = "Deret kelipatan 2 (10 deret)";
$tugas2 = "Deret Kelipatan 2 + Pengurangan 1 (10 angka)";
echo "<br />";
echo $nama;
echo "<br />";
echo $nim;
echo "<br />";
echo "<br />";
echo $tugas1;
echo "<br />";
$angka = 2;
for ($i = 1; $i <= 10; $i++) {
  echo $angka . " ";
  $angka += 2;
}
echo "<br />";
echo "<br />";
echo $tugas2;
echo "<br />";
$angka = 12;
for ($i = 1; $i <= 10; $i++) {
  echo $angka . " ";
  if ($i % 2 == 1) {
    // jika index ganjil → dikali 2
    $angka *= 2;
  } else {
    // jika index genap → dikurangi 1
    $angka -= 1;
  }
}


?>