<!DOCTYPE html>
<html>
<head>
    <title>Program Biaya Sewa Lapangan Olahraga</title>
</head>
<body>
    <h2>Program Biaya Sewa Lapangan Olahraga</h2>
    <form method="post">
        Nama Penyewa: <input type="text" name="nama" required><br><br>
        Pilih Lapangan:
        <select name="lapangan" required>
            <option value="">pilihann</option>
            <option value="Futsal">Futsal - Rp 100.000/jam</option>
            <option value="Basket">Basket - Rp 80.000/jam</option>
            <option value="Badminton">Badminton - Rp 50.000/jam</option>
        </select><br><br>
        Lama Sewa (jam): <input type="number" name="jam" min="1" required><br><br>
        <input type="submit" value="Hitung Biaya">
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $nama = $_POST['nama'];
        $lapangan = $_POST['lapangan'];
        $jam = (int)$_POST['jam'];

        if ($lapangan == "Futsal") {
            $tarif = 100000;
        } elseif ($lapangan == "Basket") {
            $tarif = 80000;
        } elseif ($lapangan == "Badminton") {
            $tarif = 50000;
        } else {
            $tarif = 0;
        }

        $total = $tarif * $jam;
        $diskon = 0;

        if ($jam >= 5) {
            $diskon = 0.20 * $total;
        } elseif ($jam >= 3) {
            $diskon = 0.10 * $total;
        }

        $total_bayar = $total - $diskon;

        echo "<h3>=== Nota Sewa Lapangan ===</h3>";
        echo "Nama Penyewa   : $nama <br>";
        echo "Jenis Lapangan : $lapangan <br>";
        echo "Tarif per Jam  : Rp " . number_format($tarif, 0, ',', '.') . "<br>";
        echo "Lama Sewa      : $jam jam <br>";
        echo "Total Biaya    : Rp " . number_format($total, 0, ',', '.') . "<br>";
        echo "Diskon         : Rp " . number_format($diskon, 0, ',', '.') . "<br>";
        echo "<b>Total Bayar   : Rp " . number_format($total_bayar, 0, ',', '.') . "</b><br>";
    }
    ?>
</body>
</html>
