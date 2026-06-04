<?php
include 'Config/koneksi.php';

// Pastikan data POST sudah terkirim
$nama = isset($_POST['nama']) ? $_POST['nama'] : 'Tamu';
$pilihan = isset($_POST['pilih']) ? $_POST['pilih'] : [];
$jumlah = isset($_POST['jumlah']) ? $_POST['jumlah'] : [];

$daftar_harga = [
    "Cupcake Vanilla" => 15000,
    "Cookies Choco" => 12000,
    "Donut Strawberry" => 18000
];

$detail_pesanan = [];
$total_bayar = 0;

foreach ($pilihan as $nama_produk) {
    if (isset($jumlah[$nama_produk])) {
        $qty = (int)$jumlah[$nama_produk];
        $harga_satuan = $daftar_harga[$nama_produk];
        $subtotal = $harga_satuan * $qty;
        
        $total_bayar += $subtotal;
        $detail_pesanan[] = [
            'nama' => $nama_produk,
            'qty' => $qty,
            'subtotal' => $subtotal
        ];
    }
}

// --- LOGIKA SIMPAN KE DATABASE ---
if (!empty($detail_pesanan)) {
    // Gabungkan detail produk menjadi string
    $produk_array = [];
    foreach ($detail_pesanan as $item) {
        $produk_array[] = $item['nama'] . " (x" . $item['qty'] . ")";
    }
    $produk_string = implode(", ", $produk_array);

    // Simpan ke database
    // Pastikan nama tabel adalah 'pesanan' dan kolomnya ('nama', 'produk')
    $sql = "INSERT INTO pesanan (nama, produk) VALUES ('$nama', '$produk_string')";
    
    if (!mysqli_query($conn, $sql)) {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan Berhasil</title>
    <style>
        body { font-family: 'Poppins', sans-serif; background: #FFF9F4; padding: 40px; }
        .box { background: white; max-width: 400px; margin: auto; padding: 30px; border-radius: 25px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); text-align: center; }
        h2 { color: #8B5E3C; }
        table { width: 100%; margin: 20px 0; color: #555; }
        .total { font-size: 20px; font-weight: bold; color: #D4A373; margin-top: 15px; border-top: 1px solid #eee; padding-top: 10px; }
        .btn-back { display: inline-block; margin-top: 30px; padding: 10px 30px; background-color: #FFD6E0; color: #8B5E3C; border-radius: 10px; text-decoration: none; font-weight: 600; transition: 0.3s; }
        .btn-back:hover { background-color: #ffb8c7; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Pesanan Berhasil!</h2>
        <p>Terima kasih, <b><?php echo htmlspecialchars($nama); ?></b></p>
        
        <table>
            <?php foreach($detail_pesanan as $item): ?>
            <tr>
                <td style="text-align: left;"><?php echo $item['nama']; ?> (x<?php echo $item['qty']; ?>)</td>
                <td style="text-align: right;">Rp<?php echo number_format($item['subtotal'], 0, ',', '.'); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>

        <div class="total">Total: Rp<?php echo number_format($total_bayar, 0, ',', '.'); ?></div>
        
        <a href="index.php" class="btn-back">Kembali</a>
    </div>
</body>
</html>