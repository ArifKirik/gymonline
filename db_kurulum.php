<?php
// Bu dosya db_kurulum.php
include 'veritabani.php';

// Yeni sütunları eklemek için SQL komutları
$sql_commands = [
    "ALTER TABLE kullanicilar ADD COLUMN boy INT(3) NULL",
    "ALTER TABLE kullanicilar ADD COLUMN kilo DECIMAL(5,2) NULL",
    "ALTER TABLE kullanicilar ADD COLUMN hedef VARCHAR(50) NULL"
];

echo "<h3>Veritabanı Güncelleme İşlemi:</h3>";

foreach ($sql_commands as $sql) {
    if ($conn->query($sql) === TRUE) {
        echo "Başarılı: " . $sql . "<br>";
    } else {
        // Eğer sütun zaten varsa hata verebilir, sorun değil.
        echo "Bilgi (Zaten ekli olabilir): " . $conn->error . "<br>";
    }
}
echo "<br><b>İşlem bitti! Bu dosyayı silebilirsin. Şimdi profil.php'yi oluştur.</b>";
?>