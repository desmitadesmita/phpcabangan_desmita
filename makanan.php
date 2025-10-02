<!DOCTYPE html>
<html>
<head>
    <title>Pemesanan Makanan di Restoran</title>
</head>
<body>
    <div class="container">
        <h2>Pemesanan Makanan Restoran</h2>
        <form method="post">
            <label>Nama Pelanggan:</label>
            <input type="text" name="nama" required><br>

            <label>Pilih Menu Makanan:</label>
            <select name="menu" required>
                <option value="" >Pilih Menu</option>
                <option value="Nasi Goreng">Nasi Goreng - Rp 20.000</option>
                <option value="Mie Ayam">Mie Ayam - Rp 15.000</option>
                <option value="Soto">Soto - Rp 18.000</option>
                <option value="Bakso">Bakso - Rp 12.000</option>
            </select><br>

            <label>Jumlah Porsi:</label>
            <input type="number" name="jumlah" min="1" required><br>

            <button type="submit" class="btn">Pesan</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nama = $_POST['nama'];
            $menu = $_POST['menu'];
            $jumlah = (int)$_POST['jumlah'];

            switch ($menu) {
                case "Nasi Goreng": $harga = 20000; break;
                case "Mie Ayam": $harga = 15000; break;
                case "Soto": $harga = 18000; break;
                case "Bakso": $harga = 12000; break;
                default: $harga = 0;
            }

            $total = $harga * $jumlah;


            if ($jumlah >= 10) {
                $diskon = 0.25 * $total;
            } elseif ($jumlah >= 5) {
                $diskon = 0.15 * $total;
            } else {
                $diskon = 0;
            }

            $totalBayar = $total - $diskon;

            echo "<div class='nota'>";
            echo "<h3>=== NOTA PEMBELIAN ===</h3>";
            echo "Nama Pelanggan : $nama <br>";
            echo "Menu Makanan   : $menu <br>";
            echo "Harga per Porsi: Rp " . number_format($harga, 0, ',', '.') . "<br>";
            echo "Jumlah Porsi   : $jumlah <br>";
            echo "Total Harga    : Rp " . number_format($total, 0, ',', '.') . "<br>";
            echo "Diskon         : Rp " . number_format($diskon, 0, ',', '.') . "<br>";
            echo "<strong>Total Bayar    : Rp " . number_format($totalBayar, 0, ',', '.') . "</strong><br>";
            echo "</div>";
        }
        ?>
    </div>
</body>
</html>
