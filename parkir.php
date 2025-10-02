<!DOCTYPE html>
<html>
<head>
    <title>Program Parkir Kendaraan</title>
    
</head>
<body>
    <div class="container">
        <h2>Parkir Kendaraan</h2>
        <form method="post">
            <label>Plat Nomor Kendaraan:</label>
            <input type="text" name="plat" required><br>

            <label>Jenis Kendaraan:</label>
            <select name="jenis" required>
                <option value="">pilihann</option>
                <option value="Motor">Motor - Rp 2.000/jam</option>
                <option value="Mobil">Mobil - Rp 5.000/jam</option>
                <option value="Bus">Bus - Rp 10.000/jam</option>
            </select><br>

            <label>Lama Parkir (jam):</label>
            <input type="number" name="lama" min="1" required><br>

            <button type="submit" class="btn">Hitung Biaya</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $plat = $_POST['plat'];
            $jenis = $_POST['jenis'];
            $lama = (int)$_POST['lama'];

            switch ($jenis) {
                case "Motor": $tarif = 2000; break;
                case "Mobil": $tarif = 5000; break;
                case "Bus": $tarif = 10000; break;
                default: $tarif = 0;
            }

            $total = $tarif * $lama;

            
            if ($lama > 10) {
                $diskon = 0.10 * $total;
            } else {
                $diskon = 0;
            }

            $totalBayar = $total - $diskon;

            echo "<div class='karcis'>";
            echo "<h3>=== KARCIS PARKIR ===</h3>";
            echo "Plat Nomor    : $plat <br>";
            echo "Jenis Kendaraan : $jenis <br>";
            echo "Tarif per Jam   : Rp " . number_format($tarif, 0, ',', '.') . "<br>";
            echo "Lama Parkir     : $lama jam<br>";
            echo "Total Biaya     : Rp " . number_format($total, 0, ',', '.') . "<br>";
            echo "Diskon          : Rp " . number_format($diskon, 0, ',', '.') . "<br>";
            echo "<strong>Total Bayar : Rp " . number_format($totalBayar, 0, ',', '.') . "</strong><br>";
            echo "</div>";
        }
        ?>
    </div>
</body>
</html>
