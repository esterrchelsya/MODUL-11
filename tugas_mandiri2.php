<?php
// 1. Segitiga Siku-Siku
$alas_segitiga = 6;
$tinggi_segitiga = 8;
$miring_segitiga = 10;  // (6^2 + 8^2 = 10^2)
$luas_segitiga = 0.5 * $alas_segitiga * $tinggi_segitiga;
$keliling_segitiga = $alas_segitiga + $tinggi_segitiga + $miring_segitiga;

// 2. Persegi
$sisi_persegi = 5;
$luas_persegi = $sisi_persegi * $sisi_persegi;
$keliling_persegi = 4 * $sisi_persegi;

// 3. Persegi Panjang
$panjang_pp = 10;
$lebar_pp = 4;
$luas_pp = $panjang_pp * $lebar_pp;
$keliling_pp = 2 * ($panjang_pp + $lebar_pp);

// 4. Lingkaran
$jari_jari = 7;
$phi = 3.14;
$luas_lingkaran = $phi * $jari_jari * $jari_jari;
$keliling_lingkaran = 2 * $phi * $jari_jari;
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Penghitung Bangun Datar</title>
        <style>
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }
            h2 {
                color: #333;
                border-bottom: 2px solid #333;
                display: inline-block;
            }
            table {
                width: 100%;
                max-width: 600px;
                border-collapse: collapse;
                margin-bottom: 30px;
                background: white;
                box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            }
            th, td {
                border: 1px solid #ddd;
                padding: 12px;
                text-align: left;
            }
            th {
                background-color: #4CAF50;
                color: white;
            }
            .header-table {
                background-color: #E8F5E9;
                font-weight: bold;
                color: #2E7D32;
            }
        </style>
    </head>
    <body>
        <h2>Hasil Perhitungan Bangun Datar</h2>
        
        <table>
            <tr class="header-table">
                <td colspan="2">1. Segitiga Siku-Siku (a:<?=$alas_segitiga?>, t:<?=$tinggi_segitiga?>)</td>
            </tr>
            <tr>
                <td>Luas</td>
                <td>: <?php echo $luas_segitiga; ?></td>
            </tr>
            <tr>
                <td>Keliling</td>
                <td>: <?php echo $keliling_segitiga; ?></td>
            </tr>
            <tr>
        </table>
        <table>
            <tr class="header-table">
                <td colspan="2">2. Persegi (sisi: <?=$sisi_persegi?>)</td>
            </tr>
            <tr>
                <td>Luas</td>
                <td>: <?php echo $luas_persegi; ?></td>
            </tr>
            <tr>
                <td>Keliling</td>
                <td>: <?php echo $keliling_persegi; ?></td>
            </tr>
            <tr>
        </table>
        <table>
            <tr class="header-table">
                <td colspan="2">3. Persegi Panjang (p:<?=$panjang_pp?>, l:<?=$lebar_pp?>)</td>
            </tr>
            <tr>
                <td>Luas</td>
                <td>: <?php echo $luas_pp; ?></td>
            </tr>
            <tr>
                <td>Keliling</td>
                <td>: <?php echo $keliling_pp; ?></td>
            </tr>
            <tr>
        </table>
        <table>
            <tr class="header-table">
                <td colspan="2">4. Lingkaran (r: <?=$jari_jari?>)</td>
            </tr>
            <tr>
                <td>Luas</td>
                <td>: <?php echo $luas_lingkaran; ?></td>
            </tr>
            <tr>
                <td>Keliling</td>
                <td>: <?php echo $keliling_lingkaran; ?></td>
            </tr>
            <tr>
        </table>
    </body>
</html>