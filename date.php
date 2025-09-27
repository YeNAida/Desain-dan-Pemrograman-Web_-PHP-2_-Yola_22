<!DOCTYPE html>
<html lang="en">
<head>
</head>
<body>
    <h3> Date </h3>
    <?php 
         echo "Today is ". date("Y/m/d"). "<br>"; // kode ini menampilkan tanggal dengan string format Y/m/d
         echo "Today is ". date("Y.m.d"). "<br>"; // kode ini menampilkan tanggal dengan string format Y.m.d
         echo "Today is ". date("Y-m-d"). "<br>"; // kode ini menampilkan tanggal dengan string format Y-m-d
         echo "Today is ". date("l"). "<br>"; // kode l dalam string ini menampilkan hari dalam seminggu
    ?>
</body>
</html>