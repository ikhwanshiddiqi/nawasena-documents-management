<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Perkara</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th,
        td {
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
            text-align: center;
        }

        h2 {
            text-align: center;
        }
    </style>
</head>

<body>
    <h2>Laporan</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Bersangkutan</th>
                <th>No Perkara</th>
                <th>Tanggal</th>
                <th>Pasal</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            <?php foreach ($dataPerkara as $row): ?>
                <tr>
                    <td style="text-align: center;"><?= $no++; ?></td>
                    <td><?= $row['nama']; ?></td>
                    <td><?= $row['no_perkara']; ?></td>
                    <td><?= date('d/m/Y', strtotime($row['created_at'])); ?></td>
                    <td><?= $row['pasal']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>