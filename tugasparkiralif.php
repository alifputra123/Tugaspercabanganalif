<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $noplat = $_POST['noplat'];
    $jeniskendaraan = $_POST['jenis'];
    $lamaparkir = $_POST['jumlah'];

    if ($jeniskendaraan == "mobil") {
        $biayaparkir = 5000;
    } elseif ($jeniskendaraan == "motor") {
        $biayaparkir = 2000;
    } elseif ($jeniskendaraan == "bus") {
        $biayaparkir = 10000;
    } else {
        $biayaparkir = 0;
    }
    $biayaparkir = 2000;
    $total = $biayaparkir * $lamaparkir;

    echo "Nomor Plat Kendaraan : ".$noplat."<br>";
    echo "Jenis Kendaraan : ".$jeniskendaraan."<br>";
    echo "Lama Parkir (jam) : ".$lamaparkir."<br>";
    echo "Biaya Parkir per jam : Rp ".number_format($biayaparkir, 0, ',', '.') . "<br>";
    echo "Total Bayar : Rp ".number_format($total, 0, ',', '.') . "<br><br>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Silahkan Parkir Kendaraan Anda</h2>
    <form method="post">
        <label>Nomor Plat Kendaraan :</label>
        <input type="text" name="noplat" required><br><br>

        <label>Jenis Kendaraan :</label>
        <select name="jenis" required>
            <option value="">--Pilih Jenis Kendaraan--</option>
            <option value="mobil">Mobil</option>
            <option value="motor">Motor</option>
            <option value="bus">Bus</option>
        </select><br><br>

        <label>Lama Parkir (jam) :</label>
        <input type="number" name="jumlah" min="1" required><br><br>

        <button type="submit">Parkir Kendaraan</button>
    </form>
</body>
</html>