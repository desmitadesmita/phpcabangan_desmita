<!DOCTYPE html>
<html>
<head>
    <title>Pemesanan Tiket Bioskop</title>
    
</head>
<body>

    <div class="container">
        <h2>Pemesanan Tiket Bioskop</h2>
        <form method="post">
            <label>Nama Pembeli:</label>
            <input type="text" name="nama" required><br>

            <label>Jenis Film:</label>
            <select name="film" required>
                <option value="">pilihann</option>
                <option value="2D">2D - Rp 40.000</option>
                <option value="3D">3D - Rp 60.000</option>
                <option value="IMAX">IMAX - Rp 100.000</option>
            </select><br>

            <label>Jumlah Tiket:</label>
            <input type="number" name="jumlah" min="1" required><br>

            <button type="submit" class="btn">Pesan</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nama = $_POST['nama'];
            $film = $_POST['film'];
            $jumlah = (int)$_POST['jumlah'];

            
            switch ($film) {
                case "2D": $harga = 40000; break;
                case "3D": $harga = 60000; break;
                case "IMAX": $harga = 100000; break;
                default: $harga = 0;
            }

            
            $total = $harga * $jumlah;

            
            if ($jumlah >= 5) {
                $diskon = 0.20 * $total;
            } elseif ($jumlah >= 3) {
                $diskon = 0.10 * $total;
            } else {
                $diskon = 0;
            }

            $totalBayar = $total - $diskon;

            
            echo "<div class='struk'>";
            echo "<h3>=== STRUK PEMESANAN ===</h3>";
            echo "Nama Pembeli   : $nama <br>";
            echo "Jenis Film     : $film <br>";
            echo "Harga per Tiket: Rp " . number_format($harga, 0, ',', '.') . "<br>";
            echo "Jumlah Tiket   : $jumlah <br>";
            echo "Total Harga    : Rp " . number_format($total, 0, ',', '.') . "<br>";
            echo "Diskon         : Rp " . number_format($diskon, 0, ',', '.') . "<br>";
            echo "<strong>Total Bayar    : Rp " . number_format($totalBayar, 0, ',', '.') . "</strong><br>";
            echo "</div>";
        }
        ?>
    </div>
</body>
</html>
