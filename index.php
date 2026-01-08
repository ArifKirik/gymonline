<?php
session_start();
include 'veritabani.php';

$hata = "";

// Giriş işlemi
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['giris'])) {
    $kullanici_adi = $_POST['kullanici_adi'];
    $sifre = $_POST['sifre'];

    $sql = "SELECT * FROM kullanicilar WHERE kullanici_adi = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $kullanici_adi);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($sifre, $row['sifre'])) {
            $_SESSION['kullanici_adi'] = $kullanici_adi;
            header("Location: anasayfa.php"); 
            exit();
        } else {
            $hata = "Hatalı şifre.";
        }
    } else {
        $hata = "Kullanıcı bulunamadı.";
    }
}

// Kayıt işlemi
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['kayit'])) {
    $kullanici_adi = $_POST['kullanici_adi'];
    $sifre = password_hash($_POST['sifre'], PASSWORD_DEFAULT);

    $check_sql = "SELECT id FROM kullanicilar WHERE kullanici_adi = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("s", $kullanici_adi);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        $hata = "Bu kullanıcı adı zaten kullanılıyor.";
    } else {
        $insert_sql = "INSERT INTO kullanicilar (kullanici_adi, sifre) VALUES (?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("ss", $kullanici_adi, $sifre);

        if ($insert_stmt->execute()) {
            $_SESSION['kullanici_adi'] = $kullanici_adi;
            header("Location: anasayfa.php"); 
            exit();
        } else {
            $hata = "Kayıt işlemi başarısız: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spor Koçluğu Giriş</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body class="login-background">

    <div id="login-icon-group">
        <a href="https://wa.me/905522801803" target="_blank" class="top-icon" id="whatsapp-icon" title="Koça ulaşmak için tıklayınız">
            <i class="fab fa-whatsapp"></i> 
        </a>
        <a href="https://www.instagram.com/arifkirik_/" target="_blank" class="top-icon" id="instagram-icon" title="Koça ulaşmak için tıklayınız">
            <i class="fab fa-instagram"></i> 
        </a>
        <div id="login-icon" onclick="toggleLoginForm()" title="Giriş Yap / Kayıt Ol" class="top-icon">
            <i class="fas fa-user"></i>
        </div>
    </div>
    
    <div class="glass-modal-wrapper initial-hidden">
        
        <div class="glass-close-btn" onclick="toggleLoginForm()">
            <i class="fas fa-times"></i>
        </div>

        <div class="form-section" id="giris-formu">
            <div class="glass-header">
                <h3>Hoş Geldin</h3>
                <p>Potansiyelini açığa çıkarmaya hazır mısın?</p>
            </div>
            
            <?php if ($hata) { echo "<div class='glass-error'><i class='fas fa-exclamation-triangle'></i> $hata</div>"; } ?>
            
            <form method="POST" action="index.php">
                <div class="glass-input-group">
                    <input type="text" name="kullanici_adi" required autocomplete="off">
                    <label>Kullanıcı Adı</label>
                    <i class="fas fa-user glass-icon"></i>
                </div>
                
                <div class="glass-input-group">
                    <input type="password" name="sifre" required>
                    <label>Şifre</label>
                    <i class="fas fa-lock glass-icon"></i>
                </div>
                
                <button type="submit" name="giris" class="glass-btn">
                    GİRİŞ YAP <i class="fas fa-arrow-right"></i>
                </button>
            </form>
            
            <div class="glass-footer">
                Hesabın yok mu? <a href="#" onclick="toggleSubForm('kayit-formu')">Hemen Kayıt Ol</a>
            </div>
        </div>

        <div class="form-section hidden" id="kayit-formu">
            <div class="glass-header">
                <h3>Aramıza Katıl</h3>
                <p>Değişim bugün başlıyor.</p>
            </div>

            <?php if ($hata) { echo "<div class='glass-error'><i class='fas fa-exclamation-triangle'></i> $hata</div>"; } ?>

            <form method="POST" action="index.php">
                <div class="glass-input-group">
                    <input type="text" name="kullanici_adi" required autocomplete="off">
                    <label>Kullanıcı Adı Belirle</label>
                    <i class="fas fa-user-plus glass-icon"></i>
                </div>

                <div class="glass-input-group">
                    <input type="password" name="sifre" minlength="6" required>
                    <label>Şifre (Min. 6 Karakter)</label>
                    <i class="fas fa-key glass-icon"></i>
                </div>

                <button type="submit" name="kayit" class="glass-btn register-mode">
                    ÜCRETSİZ KAYIT OL
                </button>
            </form>
            
            <div class="glass-footer">
                Zaten hesabın var mı? <a href="#" onclick="toggleSubForm('giris-formu')">Giriş Yap</a>
            </div>
        </div>
    </div>

    <script>
        const modalWrapper = document.querySelector('.glass-modal-wrapper');
        const iconGroup = document.getElementById('login-icon-group');

        function toggleLoginForm() {
            modalWrapper.classList.toggle('active');
            
            if (modalWrapper.classList.contains('active')) {
                // Modal açıldığında ikonları gizle
                iconGroup.style.opacity = '0';
                setTimeout(() => { iconGroup.style.display = 'none'; }, 300);
            } else {
                // Modal kapandığında ikonları göster
                iconGroup.style.display = 'flex';
                setTimeout(() => { iconGroup.style.opacity = '1'; }, 10);
            }
        }
        
        function toggleSubForm(formId) {
            const currentForm = document.querySelector('.form-section:not(.hidden)');
            const targetForm = document.getElementById(formId);
            
            // Geçiş animasyonu için
            currentForm.style.opacity = '0';
            currentForm.style.transform = 'translateX(-20px)';
            
            setTimeout(() => {
                currentForm.classList.add('hidden');
                targetForm.classList.remove('hidden');
                
                // Yeni formun giriş animasyonu
                targetForm.style.opacity = '0';
                targetForm.style.transform = 'translateX(20px)';
                
                setTimeout(() => {
                    targetForm.style.opacity = '1';
                    targetForm.style.transform = 'translateX(0)';
                }, 50);
            }, 300);

            // Hata mesajını temizle
            const errorBox = document.querySelector('.glass-error');
            if(errorBox) errorBox.style.display = 'none';
        }

        document.addEventListener('DOMContentLoaded', () => {
            const hasError = document.querySelector('.glass-error');
            if (hasError) {
                toggleLoginForm(); // Hata varsa modali aç
                
                <?php if(isset($_POST['kayit'])) { ?>
                    document.getElementById('giris-formu').classList.add('hidden');
                    document.getElementById('kayit-formu').classList.remove('hidden');
                <?php } ?>
            }
        });
    </script>
</body>
</html>