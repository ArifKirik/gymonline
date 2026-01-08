<?php
session_start();
if (!isset($_SESSION['kullanici_adi']) || !isset($_SESSION['hesap_kalori'])) {
    header("Location: index.php");
    exit();
}

// Session verilerini al
$gunluk_kalori = $_SESSION['hesap_kalori'];
$vucut_tipi = isset($_SESSION['vucut_tipi']) ? $_SESSION['vucut_tipi'] : 'normal';
$deneyim = isset($_SESSION['deneyim']) ? $_SESSION['deneyim'] : 'yeni'; 
$pilates_hedef = isset($_SESSION['pilates_hedef']) ? $_SESSION['pilates_hedef'] : 'sikilasma';

// --- 1. MANTIK: ZORLUK SEVİYESİ (DENEYİM) ---
$set_sayisi = "";
$saniye = "";
$seviye_adi = "";

if ($deneyim == 'yeni') {
    $set_sayisi = "2 Set";
    $saniye = "30 sn";
    $seviye_adi = "BAŞLANGIÇ";
} elseif ($deneyim == 'orta') {
    $set_sayisi = "3 Set";
    $saniye = "45 sn";
    $seviye_adi = "ORTA SEVİYE";
} else {
    $set_sayisi = "4 Set";
    $saniye = "60+ sn";
    $seviye_adi = "ADVANCED (İLERİ)";
}

// --- 2. MANTIK: VÜCUT TİPİNE GÖRE BESLENME VE STRATEJİ ---
$hedef_kalori = $gunluk_kalori;
$vucut_ozeti = "";
$ozel_tavsiye_baslik = "";
$ozel_tavsiye_icerik = "";
$tavsiye_renk = "";

// SENARYO A: YAĞLI (Kilo Vermek İsteyen)
if ($vucut_tipi == 'yagli') {
    $hedef_kalori = $gunluk_kalori - 500; // Agresif açık
    $vucut_ozeti = "Maksimum yağ yakımı için kalori açığı oluşturuldu.";
    
    // Antrenman Modifikasyonu
    $ozel_tavsiye_baslik = "🔥 YAĞ YAKIMI MODU";
    $ozel_tavsiye_icerik = "Nabzını yüksek tutmalısın! Set aralarında oturarak dinlenmek yerine, 30 saniye boyunca yerinde koşu veya Jumping Jacks yap.";
    $tavsiye_renk = "#dc3545"; // Kırmızı

// SENARYO B: ZAYIF (Kilo Almak/Dolgunlaşmak İsteyen)
} elseif ($vucut_tipi == 'zayif') {
    $hedef_kalori = $gunluk_kalori + 300; // Surplus (Kilo alımı)
    $vucut_ozeti = "Hatlarını belirginleştirmek ve dolgunlaşmak için kalori artırıldı.";
    
    // Antrenman Modifikasyonu
    $ozel_tavsiye_baslik = "✨ DOLGUNLAŞMA MODU";
    $ozel_tavsiye_icerik = "Hareketleri çok yavaş yap (Time Under Tension). Amacımız kası hissetmek, terlemek değil. Hareketin en zor noktasında 2 saniye bekle.";
    $tavsiye_renk = "#17a2b8"; // Mavi

// SENARYO C: KASLI (Sporcu Geçmişi Olan)
} elseif ($vucut_tipi == 'kasli') {
    $hedef_kalori = $gunluk_kalori + 100; // Performans koruma (Maintenance)
    $vucut_ozeti = "Mevcut kas kütleni korumak ve atletik performans için yüksek enerji.";
    
    // Antrenman Modifikasyonu
    $ozel_tavsiye_baslik = "💪 ATLETİK PERFORMANS MODU";
    $ozel_tavsiye_icerik = "Vücut ağırlığı sana hafif gelebilir. Varsa bilek ağırlığı veya direnç bandı kullan. Hareketleri patlayıcı güçle yapmaya çalış.";
    $tavsiye_renk = "#6610f2"; // Mor

// SENARYO D: NORMAL (Standart Sıkılaşma)
} else {
    $hedef_kalori = $gunluk_kalori - 200; // Hafif açık
    $vucut_ozeti = "Formunu koruyarak incelmek için dengeli plan.";
    
    // Antrenman Modifikasyonu
    $ozel_tavsiye_baslik = "⚖️ FORM TUTMA MODU";
    $ozel_tavsiye_icerik = "Düzenlilik senin anahtarın. Hareket formlarına odaklan ve nefes alışverişini kontrol et.";
    $tavsiye_renk = "#28a745"; // Yeşil
}

// --- DÜZELTME: GÜVENLİK SINIRI (EKSİ DEĞERLERİ ENGELLER) ---
if ($hedef_kalori < 1200) {
    $hedef_kalori = 1200;
}

// Makro Dengesi
$protein_gr = round(($hedef_kalori * 0.30) / 4);
$yag_gr = round(($hedef_kalori * 0.30) / 9);
$karb_gr = round(($hedef_kalori * 0.40) / 4);

// Program Başlıkları
$program_baslik = "";
if ($pilates_hedef == 'karin_bel') { $program_baslik = "İNCE BEL & DÜZ KARIN"; }
elseif ($pilates_hedef == 'esneklik') { $program_baslik = "ESNEKLİK & POSTÜR"; }
else { $program_baslik = "TÜM VÜCUT SIKILAŞMA"; }
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kişiye Özel Pilates Programı</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        .pilates-theme { border-color: #d63384 !important; color: #d63384 !important; }
        .bg-pilates { background-color: #d63384 !important; border-color: #d63384 !important; }
        
        .ogun-karti { 
            background: #fff; 
            border-left: 5px solid #d63384; 
            margin-bottom: 15px; 
            padding: 15px; 
            border-radius: 4px; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.05); 
        }
        .program-table th { background: #d63384; color: white; padding: 10px; text-align: left; }
        .program-table td { border-bottom: 1px solid #eee; padding: 10px; color: #333; }
        .badge { background: #fce4ec; color: #d63384; padding: 3px 8px; border-radius: 4px; font-weight: bold; font-size: 0.8em; }
        .egzersiz-kart { background: #fff; padding: 20px; border-radius: 10px; margin-bottom: 20px; color: #333; }
        .level-badge { display: inline-block; background: #880e4f; color: white; padding: 5px 12px; border-radius: 20px; font-size: 0.75em; margin-bottom: 10px; font-weight: bold; letter-spacing: 1px; }
    </style>
</head>
<body class="login-background">
    <div class="top-icons-group"><a href="anasayfa.php" class="top-icon"><i class="fas fa-home"></i></a></div>

    <div class="container" style="max-width: 900px !important;">
        
        <div class="egzersiz-kart" style="text-align: center; border-left: 5px solid #d63384;">
            <i class="fas fa-spa" style="font-size: 3em; color: #d63384; margin-bottom:10px;"></i>
            <h2 style="color: #d63384; margin-bottom: 5px;"><?php echo $program_baslik; ?></h2>
            <div class="level-badge"><?php echo $seviye_adi; ?></div>
            <p style="font-size: 0.9em; color: #666;">Hedefine özel optimize edildi.</p>
        </div>

        <div class="nutrition-card" style="border-color: #f8bbd0; background: rgba(248, 187, 208, 0.2); color: #880e4f;">
            <h4>GÜNLÜK KALORİ HEDEFİ</h4>
            <h1 style="font-size: 3em; margin: 10px 0; color: #d63384;"><?php echo $hedef_kalori; ?> kcal</h1>
            <p style="font-size:0.9em; margin-bottom:15px; font-style:italic;">(<?php echo $vucut_ozeti; ?>)</p>
            
            <div class="makro-container">
                <div class="makro-box"><div class="makro-title">PRO</div><div class="makro-val"><?php echo $protein_gr; ?>g</div></div>
                <div class="makro-box"><div class="makro-title">KARB</div><div class="makro-val"><?php echo $karb_gr; ?>g</div></div>
                <div class="makro-box"><div class="makro-title">YAĞ</div><div class="makro-val"><?php echo $yag_gr; ?>g</div></div>
            </div>
        </div>

        <div class="tab-container">
            <div class="tab-buttons">
                <button class="tab-btn active bg-pilates" onclick="openTab('antrenman')">Antrenman</button>
                <button class="tab-btn" onclick="openTab('beslenme')">Beslenme</button>
            </div>

            <div id="antrenman" class="tab-content active">
                
                <div class="egzersiz-kart" style="border-left: 5px solid <?php echo $tavsiye_renk; ?>;">
                    <strong style="color: <?php echo $tavsiye_renk; ?>;"><?php echo $ozel_tavsiye_baslik; ?></strong>
                    <p style="margin-top: 5px; font-size: 0.95em;"><?php echo $ozel_tavsiye_icerik; ?></p>
                </div>

                <?php if ($pilates_hedef == 'karin_bel'): ?>
                    <h4 style="color: #d63384;">Core & Bel İnceltme Serisi</h4>
                    <table class="program-table">
                        <tr><th>Hareket</th><th>Set x Süre/Tekrar</th></tr>
                        <tr><td>Plank</td><td><span class="badge"><?php echo $set_sayisi; ?> x <?php echo $saniye; ?></span></td></tr>
                        <tr><td>Russian Twist</td><td><span class="badge"><?php echo $set_sayisi; ?> x 20</span></td></tr>
                        <tr><td>Leg Raise (Alt Karın)</td><td><span class="badge"><?php echo $set_sayisi; ?> x 15</span></td></tr>
                        <tr><td>Bicycle Crunch</td><td><span class="badge"><?php echo $set_sayisi; ?> x 20</span></td></tr>
                        <tr><td>Stomach Vacuum</td><td><span class="badge">Sabahları 5 set</span></td></tr>
                    </table>

                <?php elseif ($pilates_hedef == 'esneklik'): ?>
                    <h4 style="color: #d63384;">Yoga Akışı & Esneme</h4>
                    <table class="program-table">
                        <tr><th>Poz / Hareket</th><th>Set x Süre</th></tr>
                        <tr><td>Güneşe Selam</td><td><span class="badge"><?php echo $set_sayisi; ?> Tekrar</span></td></tr>
                        <tr><td>Aşağı Bakan Köpek</td><td><span class="badge"><?php echo $set_sayisi; ?> x 1 Dakika</span></td></tr>
                        <tr><td>Kedi & İnek Esnemesi</td><td><span class="badge">2 Dakika</span></td></tr>
                        <tr><td>Pigeon Pose</td><td><span class="badge">Her bacak 2 dk</span></td></tr>
                        <tr><td>Child Pose</td><td><span class="badge">3 Dakika</span></td></tr>
                    </table>

                <?php else: ?>
                    <h4 style="color: #d63384;">Tüm Vücut Sıkılaşma</h4>
                    <table class="program-table">
                        <tr><th>Hareket</th><th>Set x Tekrar</th></tr>
                        <tr><td>Squat (Vücut Ağırlığı)</td><td><span class="badge"><?php echo $set_sayisi; ?> x 20</span></td></tr>
                        <tr><td>Glute Bridge</td><td><span class="badge"><?php echo $set_sayisi; ?> x 20</span></td></tr>
                        <tr><td>Donkey Kicks</td><td><span class="badge"><?php echo $set_sayisi; ?> x 15</span></td></tr>
                        <tr><td>Push Up (Diz üstü)</td><td><span class="badge"><?php echo $set_sayisi; ?> x 10</span></td></tr>
                        <tr><td>Mountain Climbers</td><td><span class="badge"><?php echo $set_sayisi; ?> x <?php echo $saniye; ?></span></td></tr>
                    </table>
                <?php endif; ?>

            </div>

            <div id="beslenme" class="tab-content">
                <?php if ($vucut_tipi == 'yagli'): ?>
                    <div class="ogun-karti">
                        <strong><i class="fas fa-ban"></i> Ödem Atıcı Detoks</strong>
                        <p>Yağ yakımını hızlandırmak için: Günde 3 litre su iç ve akşam 19:00'dan sonra yemeği kes.</p>
                    </div>
                <?php elseif ($vucut_tipi == 'zayif'): ?>
                    <div class="ogun-karti">
                        <strong><i class="fas fa-plus-circle"></i> Dolgunlaşma Tüyosu</strong>
                        <p>Antrenman sonrası mutlaka karbonhidrat al (Muz, Yulaf). Öğün atlama, ara öğünlerde kuruyemiş ye.</p>
                    </div>
                <?php else: ?>
                    <div class="ogun-karti">
                        <strong><i class="fas fa-check"></i> Dengeli Beslenme</strong>
                        <p>Şekeri azalt, proteini artır. İşlenmiş gıdalardan uzak durarak formunu koru.</p>
                    </div>
                <?php endif; ?>
            </div>

        </div>
        <a href="degerlendirme.php" class="geri-don"><i class="fas fa-redo"></i> Analizi Tekrarla</a>
    </div>

    <script>
        function openTab(tabName) {
            var i;
            var x = document.getElementsByClassName("tab-content");
            var btn = document.getElementsByClassName("tab-btn");
            for (i = 0; i < x.length; i++) { x[i].style.display = "none"; x[i].classList.remove('bg-pilates'); }
            for (i = 0; i < btn.length; i++) { btn[i].classList.remove("bg-pilates"); }
            document.getElementById(tabName).style.display = "block";
            event.currentTarget.classList.add("bg-pilates");
        }
    </script>
</body>
</html>