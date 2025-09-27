<?php 
$loremIpsum = "Lorem ipsum dolor sit amet consectetur adipisicing elit. 
     Voluptatem reprehenderit nobis veritatis commodi fugiat molestias 
     impedit unde ipsum voluptatum, corrupti minus sit excepturi nostrum
     quisquam? Quos impedit eum nulla optio.";

echo "<p>{$loremIpsum}</p>"; // menampilkan teks
echo "Panjang karakter:". strlen($loremIpsum). "<br>"; // menghitung panjang string, termasuk spasi
echo "Panjang kata: ". str_word_count($loremIpsum). "<br>"; // menghitung jumlah kata
echo "<p>". strtoupper($loremIpsum). "</p>"; // mengubah semua karakter menjadi huruf besar
echo "<p>". strtolower($loremIpsum). "</p>"; // mengubah semua karakter menjadi huruf kecil
?>