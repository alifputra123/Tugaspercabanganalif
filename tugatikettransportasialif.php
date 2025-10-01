<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $namapnmpng = $_POST['nama'];
    $jenistransportasi = $_POST['jenis'];
    $jumlahtiket = $_POST['jumlah'];

    if ($jenistransportasi == "pesawat") {
        $hargatiket = 500000;
    } elseif ($jenistransportasi == "kereta") {
        $hargatiket = 300000;
    } elseif ($jenistransportasi == "kapal") {
        $hargatiket = 200000;
    } elseif ($jenistransportasi == "bus") {
        $hargatiket = 150000;
    } else {
        $hargatiket = 0;
    }
echo "Jenis transportasi yang dipilih : ".$jenistransportasi."<br>";
echo "Nama Penumpang : ".$namapnmpng."<br>";
echo "Jumlah Tiket : ".$jumlahtiket."<br>";
echo "Harga Tiket : Rp ".number_format($hargatiket, 0, ',', '.') . "<br>";
echo "Total Bayar : Rp ".number_format($hargatiket * $jumlahtiket, 0, ',', '.') . "<br><br>";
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
    <h2>Silahkan Pesan Tiket Transportasi Anda</h2>
    <form method="post">
        <label>Nama Penumpang :</label>
        <input type="text" name="nama" required><br><br>

        <label>Jenis Transportasi :</label>
        <select name="jenis" required>
            <option value="">--Pilih Jenis Transportasi--</option>
            <option value="pesawat">Pesawat</option>
            <option value="kereta">Kereta</option>
            <option value="kapal">Kapal</option>
            <option value="bus">Bus</option>
        </select><br><br>

        <label>Jumlah Tiket :</label>
        <input type="number" name="jumlah" min="1" required><br><br>

        <button type="submit">Pesan Tiket</button>
    </form>
</body>
</html>