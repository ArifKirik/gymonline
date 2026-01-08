<?php

$servername = "localhost";
$username = "root"; // Kendi veritabanı kullanıcı adınız
$password = ""; // Kendi veritabanı şifreniz
$dbname = "spor_koclugu"; // Kendi veritabanı adınız

// Bağlantı oluşturma
$conn = new mysqli($servername, $username, $password, $dbname);

// Bağlantı kontrolü
if ($conn->connect_error) {
    die("Veritabanı bağlantısı başarısız: " . $conn->connect_error);
}

// Gerekli tabloyu oluşturma
$sql = "CREATE TABLE IF NOT EXISTS kullanicilar (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kullanici_adi VARCHAR(50) NOT NULL,
    sifre VARCHAR(255) NOT NULL,
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    // Tablo başarıyla oluşturuldu
} else {
    // Hata durumunda
    // echo "Tablo oluşturulurken hata: " . $conn->error;
}
?>