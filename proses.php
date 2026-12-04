
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = $_POST["nama"];
    $email = $_POST["email"];

    echo "<h2>Data Berhasil Dikirim!</h2>";

    echo "Nama: " . htmlspecialchars($nama) . "<br>";
    echo "Email: " . htmlspecialchars($email) . "<br>";

} else {
    echo "Silakan isi form terlebih dahulu.";
}

?>
