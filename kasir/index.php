<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kasir Mini</title>
</head>
<body>

    <h2>Kasir Mini Minimarket</h2>

    <form action="proses.php" method="POST">
        <label>Pilih Barang:</label><br>
        <select name="produk" required>
            <option value="">-- Pilih Produk --</option>
            <option value="5000">Minyak Goreng 1L - Rp 5.000</option>
            <option value="15000">Gula Pasir 1kg - Rp 15.000</option>
            <option value="10000">Beras 1kg - Rp 10.000</option>
            <option value="4500">Mie Instan (1 Dus) - Rp 45.000</option>
            <option value="3500">Teh Kotak 300ml - Rp 3.500</option>
        </select>
        <br><br>

        <label>Jumlah Beli (Qty):</label><br>
        <input type="number" name="qty" min="1" value="1" required>
        <br><br>

        <label>Punya Kartu Member?</label><br>
        <select name="member">
            <option value="tidak">Tidak</option>
            <option value="ya">Ya (Diskon Member 5%)</option>
        </select>
        <br><br>

        <label>Uang Dibayar (Tunai):</label><br>
        <input type="number" name="uang_bayar" min="0" required placeholder="Contoh: 50000">
        <br><br>

        <button type="submit">Proses Pembayaran</button>
    </form>

</body>
</html>