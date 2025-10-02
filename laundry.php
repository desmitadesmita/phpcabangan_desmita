<!DOCTYPE html>
<html>
<head>
    <title>Program Layanan Laundry</title>
</head>
<body>
    <h2>Program Layanan Laundry</h2>
    <form method="post">
        Nama Pelanggan: <input type="text" name="nama" required><br><br>
        Pilih Layanan:
        <select name="layanan" required>
            <option value="">pilihann</option>
            <option value="Laundry Kiloan">Laundry Kiloan - Rp 7.000/kg</option>
            <option value="Laundry Express">Laundry Express - Rp 10.000/kg</option>
            <option value="Laundry Satuan">Laundry Satuan - Rp 5.000/pcs</option>
        </select><br><br>
        Jumlah (kg/pcs): <input type="number" name="jumlah" min="1" required><br><br>
        <input type="submit" value="Hitung Biaya">
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $nama = $_POST['nama'];
        $layanan = $_POST['layanan'];
        $jumlah = (int)$_POST['jumlah'];

        if ($layanan == "Laundry Kiloan") {
            $tarif = 7000;
            $satuan = "kg";
        } elseif ($layanan == "Laundry Express") {
            $tarif = 10000;
            $satuan = "kg";
        } elseif ($layanan == "Laundry Satuan") {
            $tarif = 5000;
            $satuan = "pcs";
        } else {
            $tarif = 0;
            $satuan = "";
        }

        $total = $tarif * $jumlah;
        $diskon = 0;

        if ($satuan == "kg") {
            if ($jumlah >= 10) {
                $diskon = 0.20 * $total;
            } elseif ($jumlah >= 5) {
                $diskon = 0.10 * $total;
            }
        }

        $total_bayar = $total - $diskon;

        echo "<h3>=== Struk Laundry ===</h3>";
        echo "Nama Pelanggan : $nama <br>";
        echo "Jenis Layanan  : $layanan <br>";
        echo "Tarif          : Rp " . number_format($tarif, 0, ',', '.') . " / $satuan<br>";
        echo "Jumlah         : $jumlah $satuan <br>";
        echo "Total Biaya    : Rp " . number_format($total, 0, ',', '.') . "<br>";
        echo "Diskon         : Rp " . number_format($diskon, 0, ',', '.') . "<br>";
        echo "<b>Total Bayar   : Rp " . number_format($total_bayar, 0, ',', '.') . "</b><br>";
    }
    ?>
</body>
</html>
