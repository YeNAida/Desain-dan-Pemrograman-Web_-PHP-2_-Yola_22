<!DOCTYPE html>
<html lang="en">
<head>
</head>
<body>
    <h3> Time </h3>
    <?php
        date_default_timezone_set("Asia/Jakarta");          // kode ini mengatur zona waktu menjadi Asia/Jakarta
        echo date("h:i:sa"). "<br>";                       // kode ini menampilkan waktu dengan format h:i:sa
    ?>
</body>
</html>