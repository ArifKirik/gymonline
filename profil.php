<?php
session_start();
include 'veritabani.php';

// Giriş kontrolü
if (!isset($_SESSION['kullanici_adi'])) {
    header("Location: index.php");
    exit();
}

$kullanici_adi = $_SESSION['kullanici_adi'];
$mesaj = "";
$mesaj_tur = "";

// --- 0. HESAP SİLME İŞLEMİ ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['hesap_sil'])) {
    // Profil resmini bul
    $sorgu = $conn->query("SELECT profil_resmi FROM kullanicilar WHERE kullanici_adi='$kullanici_adi'");
    $veri = $sorgu->fetch_assoc();
    
    // Veritabanından sil
    $sql = "DELETE FROM kullanicilar WHERE kullanici_adi=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $kullanici_adi);
    
    if ($stmt->execute()) {
        // Resmi klasörden sil
        if (!empty($veri['profil_resmi']) && file_exists($veri['profil_resmi']) && $veri['profil_resmi'] != 'default_avatar.png') {
            unlink($veri['profil_resmi']);
        }
        session_destroy();
        header("Location: index.php?silindi=1");
        exit();
    } else {
        $mesaj = "Hesap silinirken hata oluştu.";
        $mesaj_tur = "hatali";
    }
}

// --- 1. AVATAR YÜKLEME ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["avatar_yukle"])) {
    $hedef_dizin = "uploads/"; 
    if (!file_exists($hedef_dizin)) { mkdir($hedef_dizin, 0777, true); }
    
    $dosya_adi = basename($_FILES["avatar_yukle"]["name"]);
    $hedef_dosya = $hedef_dizin . uniqid() . "_" . $dosya_adi;
    
    if(getimagesize($_FILES["avatar_yukle"]["tmp_name"]) !== false) {
        if (move_uploaded_file($_FILES["avatar_yukle"]["tmp_name"], $hedef_dosya)) {
            $sql = "UPDATE kullanicilar SET profil_resmi=? WHERE kullanici_adi=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ss", $hedef_dosya, $kullanici_adi);
            $stmt->execute();
            $mesaj = "Profil fotoğrafın güncellendi!"; $mesaj_tur = "basarili";
        } else { $mesaj = "Hata oluştu."; $mesaj_tur = "hatali"; }
    } else { $mesaj = "Geçersiz dosya."; $mesaj_tur = "hatali"; }
}

// --- 2. PROFİL GÜNCELLEME ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['profil_guncelle'])) {
    $boy = $_POST['boy']; $kilo = $_POST['kilo']; $hedef = $_POST['hedef'];
    $yas = $_POST['yas']; $cinsiyet = $_POST['cinsiyet'];

    $sorgu = $conn->query("SELECT baslangic_kilo FROM kullanicilar WHERE kullanici_adi='$kullanici_adi'");
    $mevcut = $sorgu->fetch_assoc();

    if ($mevcut['baslangic_kilo'] == NULL || $mevcut['baslangic_kilo'] == 0) {
        $sql = "UPDATE kullanicilar SET boy=?, kilo=?, baslangic_kilo=?, hedef=?, yas=?, cinsiyet=? WHERE kullanici_adi=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iddsiss", $boy, $kilo, $kilo, $hedef, $yas, $cinsiyet, $kullanici_adi);
    } else {
        $sql = "UPDATE kullanicilar SET boy=?, kilo=?, hedef=?, yas=?, cinsiyet=? WHERE kullanici_adi=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("idsiss", $boy, $kilo, $hedef, $yas, $cinsiyet, $kullanici_adi);
    }
    
    if ($stmt->execute()) { $mesaj = "Bilgiler güncellendi!"; $mesaj_tur = "basarili"; } 
    else { $mesaj = "Hata oluştu."; $mesaj_tur = "hatali"; }
}

// --- ŞİFRE DEĞİŞTİRME ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['sifre_degistir'])) {
    $mevcut = $_POST['mevcut_sifre']; $yeni = $_POST['yeni_sifre'];
    $sql = "SELECT sifre FROM kullanicilar WHERE kullanici_adi=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $kullanici_adi);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    if (password_verify($mevcut, $row['sifre'])) {
        $hash = password_hash($yeni, PASSWORD_DEFAULT);
        $conn->query("UPDATE kullanicilar SET sifre='$hash' WHERE kullanici_adi='$kullanici_adi'");
        $mesaj = "Şifren değiştirildi!"; $mesaj_tur = "basarili";
    } else { $mesaj = "Mevcut şifre hatalı."; $mesaj_tur = "hatali"; }
}

// --- VERİ ÇEKME ---
$sql = "SELECT * FROM kullanicilar WHERE kullanici_adi=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $kullanici_adi);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// --- HESAPLAMALAR ---
$hedef = $user['hedef'] ?? '';
$yas = $user['yas'] ?? 25;
$cinsiyet = $user['cinsiyet'] ?? 'e';
$profil_resmi = (!empty($user['profil_resmi']) && $user['profil_resmi'] != 'default_avatar.png') ? $user['profil_resmi'] : 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png';
$uyelik_tarihi = date("Y", strtotime($user['reg_date']));

$bmi = 0; $bmi_width = 0; $bmi_color = "#ccc"; $bmi_text = "-";
if ($user['boy'] > 0 && $user['kilo'] > 0) {
    $boy_m = $user['boy']/100;
    $bmi = number_format($user['kilo'] / ($boy_m*$boy_m), 1);
    $bmi_width = ($bmi / 40) * 100; if($bmi_width > 100) $bmi_width = 100;
    if($bmi < 18.5) { $bmi_color="#17a2b8"; $bmi_text="Zayıf"; }
    elseif($bmi < 25) { $bmi_color="#28a745"; $bmi_text="Normal"; }
    elseif($bmi < 30) { $bmi_color="#ffc107"; $bmi_text="Fazla Kilo"; }
    else { $bmi_color="#dc3545"; $bmi_text="Obez"; }
}

$kalori = 0;
if ($user['kilo'] > 0 && $user['boy'] > 0) {
    if ($cinsiyet == 'e') { $bmr = 88.362 + (13.397 * $user['kilo']) + (4.799 * $user['boy']) - (5.677 * $yas); } 
    else { $bmr = 447.593 + (9.247 * $user['kilo']) + (3.098 * $user['boy']) - (4.330 * $yas); }
    if($hedef == 'Kilo Vermek') $kalori = ($bmr * 1.4) - 400;
    elseif($hedef == 'Kas Yapmak') $kalori = ($bmr * 1.4) + 300;
    else $kalori = ($bmr * 1.4);
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sporcu Paneli</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        .glass-container {
            background: rgba(15, 15, 15, 0.95); backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 20px;
            padding: 30px; width: 95%; max-width: 1000px; margin: 40px auto;
            color: white; position: relative; z-index: 50;
        }
        .profile-header {
            display: flex; align-items: center; gap: 20px;
            padding-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 20px;
        }
        .avatar-wrapper { position: relative; width: 80px; height: 80px; }
        .avatar-img { width: 100%; height: 100%; object-fit: cover; border-radius: 50%; border: 3px solid #4facfe; }
        .avatar-upload-btn {
            position: absolute; bottom: 0; right: 0; background: #f0ad4e; color: #fff;
            border-radius: 50%; width: 25px; height: 25px; display: flex; align-items: center; justify-content: center;
            font-size: 0.8em; cursor: pointer;
        }
        .user-info h2 { margin: 0; font-size: 1.5em; color: white; }
        .user-badge {
            background: rgba(255,255,255,0.1); padding: 5px 10px; border-radius: 20px;
            font-size: 0.8em; color: #aaa; display: inline-flex; align-items: center; gap: 5px; margin-top: 5px;
        }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 30px; }
        .stat-card { background: rgba(255,255,255,0.05); padding: 15px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.05); text-align: center; }
        .stat-title { font-size: 0.8em; color: #888; text-transform: uppercase; letter-spacing: 1px; }
        .stat-value { font-size: 1.3em; font-weight: 700; margin-top: 5px; color: #fff; }
        
        .bmi-track { width: 100%; height: 8px; background: #333; border-radius: 4px; margin-top: 10px; position: relative; overflow: hidden; }
        .bmi-fill { height: 100%; border-radius: 4px; transition: width 0.5s; }
        
        .form-grid-layout { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
        @media (max-width: 768px) { .form-grid-layout { grid-template-columns: 1fr; } }
        
        .glass-input-group input, select.glass-select {
            background: rgba(0,0,0,0.3) !important; color: white; border: 1px solid rgba(255,255,255,0.1);
            width: 100%; padding: 15px 15px 15px 45px; border-radius: 12px; outline: none;
        }
        select.glass-select option { background: #111; }
        
        /* ÇIKIŞ BUTONU (Senin Sevdiğin Stil) */
        .logout-btn {
            display: block; width: 100%; padding: 15px; margin-top: 20px;
            background: rgba(220, 53, 69, 0.1); border: 1px solid #dc3545;
            color: #dc3545; text-align: center; text-decoration: none;
            border-radius: 12px; font-weight: 600; transition: 0.3s;
        }
        .logout-btn:hover { background: #dc3545; color: white; }

        /* YENİ VE BÜYÜK SİLME BUTONU */
        .delete-btn {
            display: block; width: 100%; padding: 12px; margin-top: 15px;
            background: rgba(255, 255, 255, 0.05); /* Koyu gri/şeffaf zemin */
            color: #aaa; /* Soluk yazı */
            border: 1px dashed rgba(255, 255, 255, 0.2); /* Dikkat çeken kesik çizgi */
            border-radius: 12px; font-weight: 500; font-size: 0.9em;
            cursor: pointer; transition: 0.3s;
        }
        .delete-btn:hover {
            background: rgba(220, 53, 69, 0.2); /* Koyu kırmızı zemin */
            color: #ff6b6b; border-color: #ff6b6b;
        }

        .msg-box { padding: 10px; border-radius: 8px; margin-bottom: 15px; text-align: center; }
        .msg-success { background: rgba(40,167,69,0.2); color: #28a745; border: 1px solid #28a745; }
        .msg-error { background: rgba(220,53,69,0.2); color: #dc3545; border: 1px solid #dc3545; }
    </style>
</head>
<body class="login-background">

    <div style="position: absolute; top: 30px; left: 40px; z-index: 60;">
        <a href="anasayfa.php" style="color:white; text-decoration:none; font-weight:600; display:flex; align-items:center; gap:8px;">
            <i class="fas fa-arrow-left"></i> Anasayfa
        </a>
    </div>

    <div class="glass-container">
        <?php if ($mesaj): ?>
            <div class="msg-box <?php echo ($mesaj_tur == 'basarili') ? 'msg-success' : 'msg-error'; ?>">
                <?php echo $mesaj; ?>
            </div>
        <?php endif; ?>

        <div class="profile-header">
            <div class="avatar-wrapper">
                <img src="<?php echo $profil_resmi; ?>" class="avatar-img" alt="Avatar">
                <form action="" method="POST" enctype="multipart/form-data" id="avatarForm">
                    <label for="avatarInput" class="avatar-upload-btn"><i class="fas fa-camera"></i></label>
                    <input type="file" name="avatar_yukle" id="avatarInput" style="display:none;" onchange="document.getElementById('avatarForm').submit()">
                </form>
            </div>
            <div class="user-info">
                <h2><?php echo $kullanici_adi; ?></h2>
                <div class="user-badge">
                    <i class="fas fa-medal"></i> Üyelik: <?php echo $uyelik_tarihi; ?>
                </div>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card" style="border-color: #4facfe;">
                <div class="stat-title"><i class="fas fa-tasks"></i> Aktif Program</div>
                <div class="stat-value" style="color: #4facfe; font-size: 1.1em;">
                    <?php echo $hedef ? $hedef : 'Program Yok'; ?>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-title"><i class="fas fa-weight"></i> Değişim</div>
                <?php 
                    $fark = 0;
                    if($user['baslangic_kilo'] > 0 && $user['kilo'] > 0) {
                        $fark = $user['kilo'] - $user['baslangic_kilo'];
                    }
                    $fark_renk = ($fark <= 0) ? '#28a745' : '#dc3545';
                    if($hedef == 'Kas Yapmak') $fark_renk = ($fark >= 0) ? '#28a745' : '#dc3545';
                ?>
                <div class="stat-value" style="color: <?php echo $fark_renk; ?>;">
                    <?php echo ($fark > 0 ? '+' : '') . $fark; ?> kg
                </div>
                <small style="color:#aaa; font-size:0.7em;">Başlangıç: <?php echo $user['baslangic_kilo']; ?></small>
            </div>

            <div class="stat-card">
                <div class="stat-title"><i class="fas fa-fire"></i> Günlük Hedef</div>
                <div class="stat-value" style="color: #ffc107;">
                    <?php echo number_format($kalori, 0); ?> kcal
                </div>
            </div>
        </div>

        <?php if($bmi > 0): ?>
        <div style="background: rgba(0,0,0,0.3); padding: 15px; border-radius: 12px; margin-bottom: 30px;">
            <div style="display:flex; justify-content:space-between; font-size:0.9em; color:#ccc;">
                <span>Vücut Kitle İndeksi (BMI): <strong style="color:white;"><?php echo $bmi; ?></strong></span>
                <span style="color:<?php echo $bmi_color; ?>"><?php echo $bmi_text; ?></span>
            </div>
            <div class="bmi-track">
                <div class="bmi-fill" style="width: <?php echo $bmi_width; ?>%; background: <?php echo $bmi_color; ?>;"></div>
            </div>
        </div>
        <?php endif; ?>

        <div class="form-grid-layout">
            <div>
                <h3 class="section-title" style="color: #4facfe; margin-bottom:15px;">Fiziksel Bilgiler</h3>
                <form method="POST">
                    <div class="glass-input-group">
                        <select name="cinsiyet" class="glass-select">
                            <option value="e" <?php if($cinsiyet=='e') echo 'selected'; ?>>Erkek</option>
                            <option value="k" <?php if($cinsiyet=='k') echo 'selected'; ?>>Kadın</option>
                        </select>
                        <i class="fas fa-venus-mars glass-icon"></i>
                    </div>

                    <div class="glass-input-group">
                        <input type="number" name="yas" value="<?php echo $yas; ?>" required>
                        <label>Yaş</label>
                        <i class="fas fa-birthday-cake glass-icon"></i>
                    </div>

                    <div class="glass-input-group">
                        <input type="number" name="boy" value="<?php echo $user['boy']; ?>" required>
                        <label>Boy (cm)</label>
                        <i class="fas fa-ruler-vertical glass-icon"></i>
                    </div>

                    <div class="glass-input-group">
                        <input type="number" step="0.1" name="kilo" value="<?php echo $user['kilo']; ?>" required>
                        <label>Kilo (kg)</label>
                        <i class="fas fa-weight glass-icon"></i>
                    </div>

                    <div class="glass-input-group">
                        <select name="hedef" class="glass-select">
                            <option value="" disabled <?php echo empty($hedef) ? 'selected' : ''; ?>>Hedef Seçiniz</option>
                            <option value="Kilo Vermek" <?php if($hedef=='Kilo Vermek') echo 'selected'; ?>>Kilo Vermek</option>
                            <option value="Kas Yapmak" <?php if($hedef=='Kas Yapmak') echo 'selected'; ?>>Kas Yapmak</option>
                            <option value="Formu Korumak" <?php if($hedef=='Formu Korumak') echo 'selected'; ?>>Formu Korumak</option>
                            <option value="powerlifting" <?php if($hedef=='powerlifting') echo 'selected'; ?>>Powerlifting</option>
                        </select>
                        <i class="fas fa-bullseye glass-icon"></i>
                    </div>

                    <button type="submit" name="profil_guncelle" class="glass-btn">GÜNCELLE</button>
                </form>
            </div>

            <div>
                <h3 class="section-title" style="color: #f0ad4e; margin-bottom:15px;">Güvenlik</h3>
                <form method="POST">
                    <div class="glass-input-group">
                        <input type="password" name="mevcut_sifre" required>
                        <label>Mevcut Şifre</label>
                        <i class="fas fa-lock glass-icon"></i>
                    </div>
                    <div class="glass-input-group">
                        <input type="password" name="yeni_sifre" required minlength="6">
                        <label>Yeni Şifre</label>
                        <i class="fas fa-key glass-icon"></i>
                    </div>
                    <button type="submit" name="sifre_degistir" class="glass-btn" style="background: linear-gradient(135deg, #f0ad4e 0%, #ffc107 100%);">ŞİFREYİ DEĞİŞTİR</button>
                </form>

                <div style="margin-top: 30px; text-align: center;">
                    <a href="degerlendirme.php" style="color: #4facfe; text-decoration: none;"><i class="fas fa-redo"></i> Analiz Testini Tekrar Çöz</a>
                </div>
            </div>
        </div>

        <a href="cikis.php" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i> OTURUMU GÜVENLE KAPAT
        </a>

        <div style="text-align: center;">
            <form method="POST" onsubmit="return confirm('⚠️ DİKKAT!\n\nHesabını silmek istediğine emin misin?\nBu işlem geri alınamaz ve tüm verilerin kaybolur!');">
                <button type="submit" name="hesap_sil" class="delete-btn">Hesabımı Kalıcı Olarak Sil</button>
            </form>
        </div>

    </div>
</body>
</html>