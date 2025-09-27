<?php 
function perkenalan($nama, $salam = "Assalamualaikum"){
    echo $salam.", ";
    echo "Perkenalkan, nama Saya Yola".$nama."<br/>"; //Tulis sesuai nama kalian
    echo "Senang berkenalan dengan Anda <br/>";
}

// memanggil fungsi yang sudah dibuat
perkenalan(" Yola"," Hallo");

echo "<hr>";

$saya = " Yola";
$ucapanSalam = "Selamat Pagi";

//memanggil lagi 
perkenalan($saya); 
?>