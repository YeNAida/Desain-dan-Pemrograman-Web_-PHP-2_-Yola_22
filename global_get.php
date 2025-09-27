<?php
// Mengambil nilai 'nama' dari URL. Tanda @ menyembunyikan error jika 'nama' tidak ada.
$nama = @$_GET['nama'];

// Mengambil nilai 'usia' dari URL. Tanda @ menyembunyikan error jika 'usia' tidak ada.
$usia = @$_GET['usia']; 

// Mencetak hasil ke layar menggunakan nilai yang sudah diambil
echo "Halo {$nama}! Apakah benar anda berusia {$usia} tahun?";
?>