<!DOCTYPE html>
<html>
<head>
    <title>Menghitung Nilai dan Kelulusan Siswa</title>
</head>
<body>
    <h2>Program Menentukan Kelulusan Lima Siswa</h2>

    <form method="post">
        <h3>Masukkan Nilai Setiap Siswa</h3>

        <?php
        for ($i = 1; $i <= 5; $i++) {
            echo "<fieldset style='width:400px; margin-bottom:10px;'>
                    <legend>Siswa $i</legend>

                    <label>Nilai Bahasa Indonesia: </label>
                    <input type='number' name='bind_$i' required><br><br>

                    <label>Nilai Bahasa Inggris: </label>
                    <input type='number' name='bing_$i' required><br><br>

                    <label>Nilai Kejuruan: </label>
                    <input type='number' name='kejuruan_$i' required><br>
                  </fieldset>";
        }
        ?>
        <input type="submit" name="submit" value="Cek Kelulusan">
    </form>

    <?php
    if (isset($_POST['submit'])) {
        echo "<hr>";
        echo "<h3>Hasil Kelulusan Setiap Siswa:</h3>";
        echo "<table border='1' cellpadding='8' cellspacing='0'>
                <tr>
                    <th>No</th>
                    <th>Bahasa Indonesia</th>
                    <th>Bahasa Inggris</th>
                    <th>Kejuruan</th>
                    <th>Rata-Rata</th>
                    <th>Keterangan</th>
                </tr>";

        for ($i = 1; $i <= 5; $i++) {
            $bind = $_POST["bind_$i"];
            $bing = $_POST["bing_$i"];
            $kejuruan = $_POST["kejuruan_$i"];

            $rata = ($bind + $bing + $kejuruan) / 3;
            if ($rata >= 75) {
                $keterangan = "Lulus";
            } else {
                $keterangan = "Tidak Lulus";
            }

            echo "<tr>
                    <td>$i</td>
                    <td>$bind</td>
                    <td>$bing</td>
                    <td>$kejuruan</td>
                    <td>" . number_format($rata, 2) . "</td>
                    <td><b>$keterangan</b></td>
                  </tr>";
        }

        echo "</table>";
    }
    ?>
</body>
</html>
