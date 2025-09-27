<!DOCTYPE html>
<html lang="en">
<head>
</head>
<body>
    <h2> Array TerIndeks</h2>
    <?php 
        $Listdosen = ["Elok Nur Hamdana", "Unggul Pemenang","Bagas Nugraha"];
        
        echo $Listdosen[2]."<br>";
        echo $Listdosen[0]."<br>";
        echo $Listdosen[1]."<br><br>";
        $Listdosen[] = "Amalia"; // Menambah Data Baru 

        echo "Array Mahasiswa Menggunakan Loop<br><br>";
        foreach ($Listdosen as $dosen) { 
            echo "Nama Dosen: $dosen <br><br>";
        }
    ?>
</body>
</html>