<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Dosen</title>
    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 8px;
            text-align: left;
        }
    </style>
</head>
<body>
    <?php
        $Dosen = [
            'Nama' => 'Elok Nur Hamdana',
            'domisili' => 'Malang',
            'Jenis_Kelamin' => 'Perempuan'
        ];
    ?>

    <h2>Data Dosen</h2>
    <table>
        <tr>
            <th>Nama</th>
            <td><?php echo $Dosen['Nama']; ?></td>
        </tr>
        <tr>
            <th>Domisili</th>
            <td><?php echo $Dosen['domisili']; ?></td>
        </tr>
        <tr>
            <th>Jenis Kelamin</th>
            <td><?php echo $Dosen['Jenis_Kelamin']; ?></td>
        </tr>
    </table>

</body>
</html>