
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Input Data</title>
</head>
<body>

    <h2>Form Input Nama dan Email</h2>

    <form action="proses.php" method="POST">

        <label>Nama:</label><br>
        <input type="text" name="nama" placeholder="Masukkan nama" required>

        <br><br>

        <label>Email:</label><br>
        <input type="email" name="email" placeholder="Masukkan email" required>

        <br><br>

        <button type="submit">Kirim Data</button>

    </form>

</body>
</html>
