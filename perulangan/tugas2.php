<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <title>OrcaShop</title>
</head>
<body>
    <h2>OrcaShop</h2>
    <hr>
    <?php
    $barangbelanja = [
        "Pringles" => 15000,
        "Coca Cola" => 12000,
        "Pocari Sweat" => 10000,
        "Oreo" => 8000,
        "Susu" => 4000,
        "Roti" => 3000
    ];
    if (!isset($_POST['submit'])) {
        echo "<form method='post'>";
        echo "<table border='1' cellpadding='6' cellspacing='0'>";
        echo "<tr><th>No</th><th>Nama Barang</th><th>Harga (Rp)</th><th>Jumlah Beli</th></tr>";

        $no = 1;
        foreach ($barangbelanja as $nama => $harga) {
            echo "<tr>";
            echo "<td>$no</td>";
            echo "<td>$nama</td>";
            echo "<td align='right'>" . number_format($harga, 0, ',', '.') . "</td>";
            echo "<td><input type='number' name='jumlah[$nama]' min='0' value='0' required></td>";
            echo "</tr>";
            $no++;
        }
        echo "</table><br>";
        echo "<input type='submit' name='submit' value='Cetak Struk'>";
        echo "</form>";
    } 
    else {
        $jumlahBeli = $_POST['jumlah'];
        $totalBelanja = 0;

        echo "<h3>Struk Belanja NovaMart</h3>";
        echo "<table border='1' cellpadding='6' cellspacing='0'>";
        echo "<tr><th>No</th><th>Nama Barang</th><th>Jumlah</th><th>Harga Satuan (Rp)</th><th>Subtotal (Rp)</th></tr>";
        $no = 1;
        foreach ($jumlahBeli as $nama => $jumlah) {
            if ($jumlah > 0) {
                $harga = $barangbelanja[$nama];
                $subtotal = $harga * $jumlah;
                $totalBelanja += $subtotal;
                echo "<tr>";
                echo "<td>$no</td>";
                echo "<td>$nama</td>";
                echo "<td align='center'>$jumlah</td>";
                echo "<td align='right'>" . number_format($harga, 0, ',', '.') . "</td>";
                echo "<td align='right'>" . number_format($subtotal, 0, ',', '.') . "</td>";
                echo "</tr>";
                $no++;
            }
        }
        echo "</table><hr>";
        if ($totalBelanja >= 30000) {
            $diskonPersen = 10;
        } else {
            $diskonPersen = 0;
        }
        $diskonNominal = ($diskonPersen / 100) * $totalBelanja;
        $totalAkhir = $totalBelanja - $diskonNominal;
        echo "<p><b>Total Belanja:</b> Rp " . number_format($totalBelanja, 0, ',', '.') . "</p>";
        echo "<p><b>Diskon:</b> $diskonPersen% (Rp " . number_format($diskonNominal, 0, ',', '.') . ")</p>";
        echo "<p><b>Total Bayar:</b> Rp " . number_format($totalAkhir, 0, ',', '.') . "</p>";
        echo "<hr>";
        echo "<p><i>Terima kasih telah berbelanja di OrcaMart!</i></p>";
    }
    ?>
</body>
</html>
