<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Array Asosiatif dengan Internal CSS</title>
    <style>
        table {
            border-collapse: collapse;
            width: 50%;
            margin: 20px auto;
            font-family: Arial, sans-serif;
        }
        th, td {
            border: 1px solid #333;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #4d62ffff;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <?php
        $Dosen = [
            'Nama' => 'Elok Nur Hamdana',
            'Domisili' => 'Malang',
            'Jenis Kelamin' => 'Perempuan' ];

        echo "<table>";
        echo "<tr><th>Key</th><th>Value</th></tr>";

        foreach ($Dosen as $key => $value) {
            echo "<tr>";
            echo "<td>$key</td>";
            echo "<td>$value</td>";
            echo "</tr>";
        }

        echo "</table>";
    ?>
</body>
</html>

