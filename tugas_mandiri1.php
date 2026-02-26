<?php
// Deklarasi Variabel Statis (Data Siswa)
$nis = "2026001";
$nama = "GALANG";
$nilai_tugas = 85;
$nilai_uts = 80;
$nilai_uas = 90;

// Perhitungan
$total_nilai = $nilai_tugas + $nilai_uts + $nilai_uas;
$rata_rata = $total_nilai / 3;
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Program Pengolahan Nilai Siswa</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                margin: 20px;
            }
            h2 {
                margin-bottom: 10px;
            }
            table {
                width: 400px;
                border-collapse: collapse;
                border: 1px solid #ccc;
            }
            th, td {
                padding: 10px;
                text-align: left;
                border-bottom: 1px solid #ddd;
            }
            th {
                background-color: #f2f2f2;
                text-align: left;
            }
            .bold-row {
                background-color: #f9f9f9;
                font-weight: bold;
            }
        </style>
    </head>
    <body>
        <h2>Program Pengolahan Nilai Siswa</h2>
        <table>
            <tr>
                <th colspan="2">Laporan Hasil Belajar</th>
            </tr>
            <tr>
                <td>NIS</td>
                <td>: <?php echo $nis; ?></td>
            </tr>
            <tr>
                <td>Nama Siswa</td>
                <td>: <?php echo $nama; ?></td>
            </tr>
            <tr>
                <td>Nilai Tugas</td>
                <td>: <?php echo $nilai_tugas; ?></td>
            </tr>
            <tr>
                <td>Nilai UTS</td>
                <td>: <?php echo $nilai_uts; ?></td>
            </tr>
            <tr>
                <td>Nilai UAS</td>
                <td>: <?php echo $nilai_uas; ?></td>
            </tr>
            <tr class="bold-row">
                <td>Total Nilai</td>
                <td>: <?php echo $total_nilai; ?></td>
            </tr>
            <tr class="bold-row">
                <td>Rata-rata Nilai</td>
                <td>: <?php echo number_format($rata_rata, 2); ?></td>
            </tr>
        </table>
    </body>
</html>