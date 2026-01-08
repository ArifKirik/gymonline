<?php
session_start();
if (!isset($_SESSION['kullanici_adi']) || !isset($_SESSION['hesap_kalori'])) {
    header("Location: index.php");
    exit();
}

$user_kilo = $_SESSION['user_kilo'];
$deneyim = isset($_SESSION['deneyim']) ? $_SESSION['deneyim'] : 'yeni'; 
$alt_tur = isset($_SESSION['powerlifting_tur']) ? $_SESSION['powerlifting_tur'] : 'siklet';
$gunluk_kalori = $_SESSION['hesap_kalori'];

// --- DÜZELTME: GÜVENLİK SINIRI ---
// Powerlifting için enerji şart, 1500 altına düşürme.
if ($gunluk_kalori < 1500) $gunluk_kalori = 1500;

if ($alt_tur == 'siklet') {
    // SİKLET SPORCUSU
    $hedef_kalori = $gunluk_kalori; // Kilo koruma
    $baslik = "SİKLET SPORCUSU (COMPETITIVE)";
    $aciklama = "Kilonu koruyarak maksimum güce ulaş. Hedef: Wilks Puanını Artırmak.";
    $tema_renk = "#17a2b8"; // Turkuaz
    
    // DÜZELTME: Oransal Dağılım (Eksi çıkmayı engeller)
    $protein_gr = round(($hedef_kalori * 0.35) / 4); 
    $yag_gr = round(($hedef_kalori * 0.30) / 9);
    $karb_gr = round(($hedef_kalori * 0.35) / 4);

} else {
    // AĞIR SİKLET
    $hedef_kalori = $gunluk_kalori + 600; // Surplus
    $baslik = "AĞIR SİKLET (BEAR MODE)";
    $aciklama = "Boyut = Güç. Maksimum kütle ve patlayıcı kuvvet.";
    $tema_renk = "#343a40"; // Siyah
    
    // DÜZELTME: Oransal Dağılım
    $protein_gr = round(($hedef_kalori * 0.30) / 4);
    $yag_gr = round(($hedef_kalori * 0.25) / 9);
    $karb_gr = round(($hedef_kalori * 0.45) / 4);
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Powerlifting Programı</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        .power-header { text-align: center; margin-bottom: 20px; padding: 20px; border-radius: 10px; color: white; background: <?php echo $tema_renk; ?>; }
        .ogun-karti { 
            background: #fff; 
            border-left: 5px solid <?php echo $tema_renk; ?>; 
            margin-bottom: 15px; 
            padding: 15px; 
            border-radius: 4px; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.05); 
        }
        .program-table th { background: <?php echo $tema_renk; ?>; color: white; padding: 10px; text-align: left; }
        .program-table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 0.9em; }
        .program-table td { border-bottom: 1px solid #eee; padding: 10px; color: #333; }
        .badge { background: #eee; padding: 3px 8px; border-radius: 4px; font-weight: bold; font-size: 0.8em; }
        .seviye-badge { display: inline-block; padding: 5px 10px; background: rgba(255,255,255,0.2); border-radius: 5px; margin-top: 5px; font-size: 0.9em; }
        .accessory-tag { color: #28a745; font-size: 0.75em; font-weight: bold; background: #e6fffa; padding: 2px 5px; border-radius: 3px; }
    </style>
</head>
<body class="login-background">
    <div class="top-icons-group">
        <a href="anasayfa.php" class="top-icon"><i class="fas fa-home"></i></a>
    </div>

    <div class="container" style="max-width: 900px !important;">
        
        <div class="power-header">
            <i class="fas fa-dumbbell" style="font-size: 3em; margin-bottom:10px;"></i>
            <h2><?php echo $baslik; ?></h2>
            <div class="seviye-badge">
                <?php 
                    if($deneyim == 'yeni') echo "BAŞLANGIÇ SEVİYESİ (Linear Progression)";
                    elseif($deneyim == 'orta') echo "ORTA SEVİYE (Texas Method / 5-3-1)";
                    else echo "İLERİ SEVİYE (Conjugate / Westside)";
                ?>
            </div>
            <p style="margin-top:10px; font-size:0.9em; opacity:0.9;"><?php echo $aciklama; ?></p>
        </div>

        <div class="nutrition-card">
            <h4>GÜNLÜK YAKIT HEDEFİ</h4>
            <h1 style="font-size: 3em; margin: 10px 0; color: <?php echo $tema_renk; ?>;"><?php echo $hedef_kalori; ?> kcal</h1>
            
            <div class="makro-container">
                <div class="makro-box">
                    <div class="makro-title">PROTEİN</div>
                    <div class="makro-val"><?php echo $protein_gr; ?>g</div>
                </div>
                <div class="makro-box">
                    <div class="makro-title">KARB</div>
                    <div class="makro-val"><?php echo $karb_gr; ?>g</div>
                </div>
                <div class="makro-box">
                    <div class="makro-title">YAĞ</div>
                    <div class="makro-val"><?php echo $yag_gr; ?>g</div>
                </div>
            </div>
        </div>

        <div class="tab-container">
            <div class="tab-buttons">
                <button class="tab-btn active" onclick="openTab('antrenman')" style="background-color: <?php echo $tema_renk; ?>; border-color:<?php echo $tema_renk; ?>;">Antrenman</button>
                <button class="tab-btn" onclick="openTab('beslenme')" style="background-color: <?php echo $tema_renk; ?>; border-color:<?php echo $tema_renk; ?>;">Beslenme</button>
            </div>

            <div id="antrenman" class="tab-content active">

                <?php if ($alt_tur == 'siklet'): ?>
                    
                    <?php if ($deneyim == 'yeni'): ?>
                        <div class="egzersiz-kart">
                            <strong><i class="fas fa-baby"></i> 3x5 LİNEER İLERLEME + DESTEK</strong>
                            <p>Temel hareketleri öğren, her antrenman ağırlık artır. Haftada 3 gün.</p>
                        </div>
                        <h4 style="color: <?php echo $tema_renk; ?>;">GÜN A (Pazartesi - Cuma)</h4>
                        <table class="program-table">
                            <tr><th>Hareket</th><th>Set x Tekrar</th></tr>
                            <tr><td>Low Bar Squat</td><td><span class="badge">3 x 5 (Ağır)</span></td></tr>
                            <tr><td>Bench Press</td><td><span class="badge">3 x 5 (Ağır)</span></td></tr>
                            <tr><td>Deadlift</td><td><span class="badge">1 x 5 (Tek set)</span></td></tr>
                            <tr><td>Dips <span class="accessory-tag">AKSESUAR</span></td><td><span class="badge">3 x Maks</span></td></tr>
                            <tr><td>Face Pull <span class="accessory-tag">SAĞLIK</span></td><td><span class="badge">3 x 15</span></td></tr>
                        </table>
                        <h4 style="color: <?php echo $tema_renk; ?>;">GÜN B (Çarşamba)</h4>
                        <table class="program-table">
                            <tr><th>Hareket</th><th>Set x Tekrar</th></tr>
                            <tr><td>Squat (Hafif)</td><td><span class="badge">3 x 5 (%80)</span></td></tr>
                            <tr><td>Overhead Press</td><td><span class="badge">3 x 5</span></td></tr>
                            <tr><td>Barbell Row</td><td><span class="badge">3 x 8</span></td></tr>
                            <tr><td>Chin Up (Barfiks) <span class="accessory-tag">SIRT</span></td><td><span class="badge">3 x Maks</span></td></tr>
                            <tr><td>Plank <span class="accessory-tag">CORE</span></td><td><span class="badge">3 x 45sn</span></td></tr>
                        </table>

                    <?php elseif ($deneyim == 'orta'): ?>
                        <div class="egzersiz-kart">
                            <strong><i class="fas fa-layer-group"></i> TEXAS METHOD (MODİFİYE)</strong>
                            <p>Hacim gününde kas inşa et, yoğunluk gününde rekor kır. Haftada 4 gün.</p>
                        </div>
                        <h4 style="color: <?php echo $tema_renk; ?>;">PZT: Üst Vücut (Hacim)</h4>
                        <table class="program-table">
                            <tr><td>Bench Press</td><td><span class="badge">5 x 5</span></td></tr>
                            <tr><td>Overhead Press</td><td><span class="badge">3 x 8</span></td></tr>
                            <tr><td>Incline DB Press <span class="accessory-tag">HİPERTROFİ</span></td><td><span class="badge">3 x 10</span></td></tr>
                            <tr><td>Barbell Curl <span class="accessory-tag">KOL</span></td><td><span class="badge">3 x 12</span></td></tr>
                        </table>
                        <h4 style="color: <?php echo $tema_renk; ?>;">SALI: Alt Vücut (Hacim)</h4>
                        <table class="program-table">
                            <tr><td>Squat</td><td><span class="badge">5 x 5</span></td></tr>
                            <tr><td>RDL (Deadlift Varyasyonu)</td><td><span class="badge">3 x 8</span></td></tr>
                            <tr><td>Leg Curl <span class="accessory-tag">ARKA BACAK</span></td><td><span class="badge">3 x 12</span></td></tr>
                            <tr><td>Calf Raise <span class="accessory-tag">KALF</span></td><td><span class="badge">4 x 15</span></td></tr>
                        </table>
                        <h4 style="color: <?php echo $tema_renk; ?>;">PER/CUMA: Yoğunluk (Rekor)</h4>
                        <table class="program-table">
                            <tr><td>Bench Press</td><td><span class="badge">1 x 5 (Yeni 5RM)</span></td></tr>
                            <tr><td>Squat</td><td><span class="badge">1 x 5 (Yeni 5RM)</span></td></tr>
                            <tr><td>Deadlift</td><td><span class="badge">1 x 5 (Yeni 5RM)</span></td></tr>
                            <tr><td>Weighted Pull Up</td><td><span class="badge">3 x 5</span></td></tr>
                        </table>

                    <?php else: ?>
                        <div class="egzersiz-kart">
                            <strong><i class="fas fa-trophy"></i> PEAKING (ZİRVE) + ZAYIF NOKTA</strong>
                            <p>Yarışma hazırlığı modu. Ana hareketler çok ağır, aksesuarlar zayıf bölgeye özel.</p>
                        </div>
                        <h4 style="color: <?php echo $tema_renk; ?>;">GÜN 1: MAX SQUAT</h4>
                        <table class="program-table">
                            <tr><td>Squat</td><td><span class="badge">5 x 2 (%90 1RM)</span></td></tr>
                            <tr><td>Paused Squat</td><td><span class="badge">3 x 3</span></td></tr>
                            <tr><td>Bulgarian Split Squat <span class="accessory-tag">DENGE</span></td><td><span class="badge">3 x 10</span></td></tr>
                        </table>
                        <h4 style="color: <?php echo $tema_renk; ?>;">GÜN 2: MAX BENCH</h4>
                        <table class="program-table">
                            <tr><td>Bench Press</td><td><span class="badge">5 x 2 (%90 1RM)</span></td></tr>
                            <tr><td>Spoto Press</td><td><span class="badge">4 x 3</span></td></tr>
                            <tr><td>Triceps Pushdown <span class="accessory-tag">KİLİTLEME</span></td><td><span class="badge">4 x 12</span></td></tr>
                        </table>
                        <h4 style="color: <?php echo $tema_renk; ?>;">GÜN 3: MAX DEADLIFT</h4>
                        <table class="program-table">
                            <tr><td>Deadlift</td><td><span class="badge">5 x 1 (%95 1RM)</span></td></tr>
                            <tr><td>Deficit Deadlift</td><td><span class="badge">3 x 3</span></td></tr>
                            <tr><td>Pendlay Row <span class="accessory-tag">PATLAYICI</span></td><td><span class="badge">4 x 8</span></td></tr>
                        </table>
                    <?php endif; ?>

                <?php else: ?>

                    <?php if ($deneyim == 'yeni'): ?>
                        <div class="egzersiz-kart">
                            <strong><i class="fas fa-paw"></i> 5x5 POWERBUILDING</strong>
                            <p>Temel hareketlerle güçlen, ek hareketlerle büyü.</p>
                        </div>
                        <h4 style="color: <?php echo $tema_renk; ?>;">GÜN A</h4>
                        <table class="program-table">
                            <tr><td>Squat</td><td><span class="badge">5 x 5</span></td></tr>
                            <tr><td>Bench Press</td><td><span class="badge">5 x 5</span></td></tr>
                            <tr><td>Barbell Row</td><td><span class="badge">5 x 5</span></td></tr>
                            <tr><td>Skullcrushers <span class="accessory-tag">TRICEPS</span></td><td><span class="badge">3 x 12</span></td></tr>
                            <tr><td>Hammer Curl <span class="accessory-tag">BICEPS</span></td><td><span class="badge">3 x 12</span></td></tr>
                        </table>
                        <h4 style="color: <?php echo $tema_renk; ?>;">GÜN B</h4>
                        <table class="program-table">
                            <tr><td>Squat</td><td><span class="badge">5 x 5</span></td></tr>
                            <tr><td>Overhead Press</td><td><span class="badge">5 x 5</span></td></tr>
                            <tr><td>Deadlift</td><td><span class="badge">1 x 5</span></td></tr>
                            <tr><td>Leg Press <span class="accessory-tag">BACAK</span></td><td><span class="badge">3 x 12</span></td></tr>
                            <tr><td>Lateral Raise <span class="accessory-tag">OMUZ</span></td><td><span class="badge">3 x 15</span></td></tr>
                        </table>

                    <?php elseif ($deneyim == 'orta'): ?>
                        <div class="egzersiz-kart">
                            <strong><i class="fas fa-bear"></i> 5/3/1 BORING BUT BIG (BBB)</strong>
                            <p>Önce güç rekoru, sonra 5x10 hipertrofi seti ile büyüme.</p>
                        </div>
                        <h4 style="color: <?php echo $tema_renk; ?>;">GÜN 1: PRESS GÜNÜ</h4>
                        <table class="program-table">
                            <tr><td>Overhead Press (Ana)</td><td><span class="badge">5/3/1 Tekrar</span></td></tr>
                            <tr><td>Overhead Press (Hacim)</td><td><span class="badge">5 x 10 (%50)</span></td></tr>
                            <tr><td>Pull Up <span class="accessory-tag">SIRT</span></td><td><span class="badge">5 x 10</span></td></tr>
                            <tr><td>Lateral Raise <span class="accessory-tag">OMUZ</span></td><td><span class="badge">4 x 15</span></td></tr>
                        </table>
                        <h4 style="color: <?php echo $tema_renk; ?>;">GÜN 2: DEADLIFT GÜNÜ</h4>
                        <table class="program-table">
                            <tr><td>Deadlift (Ana)</td><td><span class="badge">5/3/1 Tekrar</span></td></tr>
                            <tr><td>Deadlift (Hacim)</td><td><span class="badge">5 x 10 (%50)</span></td></tr>
                            <tr><td>Hanging Leg Raise <span class="accessory-tag">KARIN</span></td><td><span class="badge">5 x 10</span></td></tr>
                            <tr><td>Biceps Curl <span class="accessory-tag">KOL</span></td><td><span class="badge">4 x 12</span></td></tr>
                        </table>
                        <div style="font-size:0.8em; margin-top:5px; color:#666;">*Aynısını Squat ve Bench için de uygula.</div>

                    <?php else: ?>
                        <div class="egzersiz-kart">
                            <strong><i class="fas fa-meteor"></i> CONJUGATE (WESTSIDE) SİSTEMİ</strong>
                            <p>Maksimum Çaba (Max Effort) ve Dinamik Çaba (Hız). Tam donanımlı program.</p>
                        </div>
                        <h4 style="color: <?php echo $tema_renk; ?>;">GÜN 1: MAX EFFORT LOWER</h4>
                        <table class="program-table">
                            <tr><td>Box Squat</td><td><span class="badge">1RM Bulana kadar artır</span></td></tr>
                            <tr><td>Glute Ham Raise</td><td><span class="badge">4 x 10</span></td></tr>
                            <tr><td>Heavy Sled Drag</td><td><span class="badge">4 Tur</span></td></tr>
                            <tr><td>Ab Rollout <span class="accessory-tag">CORE</span></td><td><span class="badge">4 x 15</span></td></tr>
                        </table>
                        <h4 style="color: <?php echo $tema_renk; ?>;">GÜN 2: MAX EFFORT UPPER</h4>
                        <table class="program-table">
                            <tr><td>Floor Press</td><td><span class="badge">1RM Bulana kadar artır</span></td></tr>
                            <tr><td>Tate Press (Triceps)</td><td><span class="badge">4 x 12</span></td></tr>
                            <tr><td>Face Pull</td><td><span class="badge">4 x 20</span></td></tr>
                            <tr><td>Hammer Curl <span class="accessory-tag">KOL</span></td><td><span class="badge">3 x 12</span></td></tr>
                        </table>
                        <h4 style="color: <?php echo $tema_renk; ?>;">GÜN 3/4: DYNAMIC EFFORT</h4>
                        <table class="program-table">
                            <tr><td>Speed Squat / Bench</td><td><span class="badge">10 x 2 (Patlayıcı)</span></td></tr>
                            <tr><td>Dumbbell Row <span class="accessory-tag">SIRT</span></td><td><span class="badge">4 x 10</span></td></tr>
                            <tr><td>Shrugs <span class="accessory-tag">TRAPEZ</span></td><td><span class="badge">4 x 15</span></td></tr>
                        </table>
                    <?php endif; ?>

                <?php endif; ?>
            </div>

            <div id="beslenme" class="tab-content">
                <?php if ($alt_tur == 'siklet'): ?>
                    <div class="ogun-karti">
                        <strong><i class="fas fa-utensils"></i> Temiz Güç Beslenmesi</strong>
                        <p>Kilonu sabit tutmak veya düşürmek için.</p>
                        <ul>
                            <li><strong>Strateji:</strong> Karbonhidrat döngüsü (Sadece idman günleri yüksek).</li>
                            <li><strong>Önemli:</strong> Tuz ve su tüketimini sabit tut (Ödem yapma).</li>
                            <li><strong>Antrenman Öncesi:</strong> Kahve + Az Karb (Muz).</li>
                        </ul>
                    </div>
                <?php else: ?>
                    <div class="ogun-karti">
                        <strong><i class="fas fa-utensils"></i> Bear Mode (Yüksek Kalori)</strong>
                        <p>Güçlenmek için yemelisin. Aç karnına ağır kaldıramazsın.</p>
                        <ul>
                            <li><strong>Strateji:</strong> Her 3 saatte bir protein + karb.</li>
                            <li><strong>Önemli:</strong> Kırmızı et (Kreatin kaynağı) tüketimini artır.</li>
                            <li><strong>Antrenman Sonrası:</strong> Dev bir öğün (Pilav + Et + Tatlı).</li>
                        </ul>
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
            for (i = 0; i < x.length; i++) { x[i].style.display = "none"; }
            document.getElementById(tabName).style.display = "block";
        }
    </script>
</body>
</html>