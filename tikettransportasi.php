<!DOCTYPE html>
<html>
<head>
    <title>Program Pemesanan Tiket Transportasi</title>
</head>
<body>
    <h2>Program Pemesanan Tiket Transportasi</h2>
    <form method="post">
        Nama Penumpang: <input type="text" name="nama" required><br><br>
        Pilih Transportasi:
        <select name="transportasi" required>
            <option value="">pilihann</option>  
            <option value="Kereta">Kereta</option>
            <option value="Pesawat">Pesawat</option>
            <option value="Kapal">Kapal</option>
            <option value="Bus">Bus</option>
        </select><br><br>
        Jumlah Tiket: <input type="number" name="jumlah" min="1" required><br><br>
        <input type="submit" value="Pesan Tiket">
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $nama = $_POST['nama'];
        $transportasi = $_POST['transportasi'];
        $jumlah = (int)$_POST['jumlah'];

        if ($transportasi == "Kereta") {
            $harga = 100000;
        } elseif ($transportasi == "Pesawat") {
            $harga = 500000;
        } elseif ($transportasi == "Kapal") {
            $harga = 200000;
        } elseif ($transportasi == "Bus") {
            $harga = 80000;
        } else {
            $harga = 0;
        }

        $total = $harga * $jumlah;
        $diskon = 0;

        // Aturan diskon
        if ($jumlah >= 3) {
            $diskon = 0.15 * $total;
        }

        $total_bayar = $total - $diskon;

        echo "<h3>=== Tiket Perjalanan ===</h3>";
        echo "Nama Penumpang : $nama <br>";
        echo "Transportasi   : $transportasi <br>";
        echo "Harga Satuan   : Rp " . number_format($harga, 0, ',', '.') . "<br>";
        echo "Jumlah Tiket   : $jumlah <br>";
        echo "Total Harga    : Rp " . number_format($total, 0, ',', '.') . "<br>";
        echo "Diskon         : Rp " . number_format($diskon, 0, ',', '.') . "<br>";
        echo "<b>Total Bayar   : Rp " . number_format($total_bayar, 0, ',', '.') . "</b><br>";
    }
    ?>
</body>
</html>
