<?php
session_start();
if (!isset($_SESSION['kullanici_adi']) || !isset($_SESSION['hesap_kalori'])) {
    header("Location: index.php");
    exit();
}

$gunluk_kalori = $_SESSION['hesap_kalori'];
$user_kilo = $_SESSION['user_kilo'];
$vucut_tipi = isset($_SESSION['vucut_tipi']) ? $_SESSION['vucut_tipi'] : 'normal';
$aktivite_duzeyi = isset($_SESSION['aktivite_duzeyi']) ? $_SESSION['aktivite_duzeyi'] : 1.2;
$deneyim = isset($_SESSION['deneyim']) ? $_SESSION['deneyim'] : 'yeni';
$cinsiyet = isset($_SESSION['cinsiyet']) ? $_SESSION['cinsiyet'] : 'e';

// --- 1. AKILLI KALORİ AÇIĞI HESAPLAMA ---
$deficit = 500; 
$strateji_adi = "";
$strateji_notu = "";

if ($vucut_tipi == 'yagli') {
    $deficit = 600; 
    $strateji_adi = "AGGRESSIVE CUT (HIZLI YAĞ YAKIMI)";
    $strateji_notu = "Yağ depoların dolu olduğu için kaloriyi güvenle düşürdük. Hızlı sonuç alacağız.";
} elseif ($vucut_tipi == 'kasli') {
    $deficit = 300; 
    $strateji_adi = "MINI CUT (KAS KORUMA ODAKLI)";
    $strateji_notu = "Mevcut kas kütleni eritmemek için kalori açığını minimumda tuttuk.";
} elseif ($vucut_tipi == 'zayif') {
    $deficit = 200; 
    $strateji_adi = "RECOMP (SIKILAŞMA)";
    $strateji_notu = "Senin sorunun kilo değil, kas azlığı. Çok az açık verip kas inşa edeceğiz.";
} else {
    $deficit = 450;
    $strateji_adi = "STANDARD DEFINASYON";
    $strateji_notu = "Sürdürülebilir ve sağlıklı bir yağ yakım hızı hedeflendi.";
}

$hedef_kalori = $gunluk_kalori - $deficit;

// --- DÜZELTME: GÜVENLİK SINIRI ---
// Kalori çok düşük çıkarsa (örn: 800 kcal), bunu en az 1200'e sabitliyoruz.
if ($hedef_kalori < 1200) {
    $hedef_kalori = 1200;
}

// Makro Hesaplama (Definasyonda Protein Yüksek Tutulur)
$protein_gr = round(($hedef_kalori * 0.40) / 4);
$yag_gr = round(($hedef_kalori * 0.35) / 9);
$karb_gr = round(($hedef_kalori * 0.25) / 4);


// --- 2. ANTRENMAN PROGRAMI SEÇİMİ (ERKEKLER İÇİN) ---
$program_kodu = "BEGINNER"; 

if ($deneyim == 'yeni') {
    $program_kodu = "ADAPTASYON";
} elseif ($deneyim == 'orta') {
    $program_kodu = "METABOLIK";
} elseif ($deneyim == 'ileri' || $vucut_tipi == 'kasli') {
    if ($aktivite_duzeyi >= 1.7) {
        $program_kodu = "PRO_HIGH_ACT"; 
    } else {
        $program_kodu = "PRO_STD";
    }
}

// --- 3. KARDİYO STRATEJİSİ ---
$kardiyo_metni = "";
if ($vucut_tipi == 'yagli') {
    $kardiyo_metni = "<strong>Düşük Tempo (LISS):</strong> Eklemlerine yük bindirmemek için koşu yerine %10 eğimli yürüyüş veya bisiklet.";
} elseif ($vucut_tipi == 'kasli') {
    $kardiyo_metni = "<strong>HIIT Kardiyo:</strong> Kaslarını eritmemek için antrenman sonu 15dk çok yüksek tempo.";
} else {
    $kardiyo_metni = "<strong>Orta Tempo:</strong> Haftada 3-4 gün, antrenman sonrası 25dk tempolu yürüyüş.";
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Definasyon Programı</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        .koc-notu { display: block; font-size: 0.85em; color: #666; margin-top: 4px; font-style: italic; }
        .hareket-satir { margin-bottom: 12px; border-bottom: 1px solid #eee; padding-bottom: 8px; }
        
        .ogun-karti { 
            background: #fff; 
            border-left: 5px solid #d9534f; 
            margin-bottom: 15px; 
            padding: 15px; 
            border-radius: 4px; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.05); 
            text-align: left; 
        }
        .ogun-baslik { 
            font-weight: bold; 
            color: #d9534f; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 10px;
        }
        .ogun-saat { 
            font-size: 0.8em; 
            background: #f8d7da; 
            padding: 3px 10px; 
            border-radius: 15px; 
            color: #721c24; 
            font-weight: 600;
        }
        .ogun-icerik ul { padding-left: 20px; margin: 0; list-style-type: none; }
        .ogun-icerik li { margin-bottom: 6px; font-size: 0.95em; color: #444; position: relative; }
        .ogun-icerik li::before { content: "•"; color: #d9534f; font-weight: bold; display: inline-block; width: 1em; margin-left: -1em; }
        .yasak-listesi li { color: #d9534f; }
        
        .program-table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 0.9em; }
        .program-table th { background: #d9534f; color: white; padding: 8px; text-align: left; border-radius: 5px 5px 0 0; }
        .program-table td { border-bottom: 1px solid #eee; padding: 8px; color: #333; }
        .program-table tr:last-child td { border-bottom: none; }
        .set-rep-badge { background: #fff3cd; color: #856404; padding: 2px 6px; border-radius: 4px; font-weight: 600; font-size: 0.85em; }
        .gun-baslik { margin-top: 25px; margin-bottom: 5px; color: #d9534f; font-size: 1.1em; border-left: 4px solid #d9534f; padding-left: 10px; }
        .superset-tag { background:#d9534f; color:white; font-size:0.7em; padding:2px 4px; border-radius:3px; margin-right:5px; vertical-align: text-top;}
        
        .strateji-badge { display: inline-block; background: #d9534f; color: white; padding: 5px 10px; border-radius: 15px; font-size: 0.8em; margin-bottom: 10px; text-transform: uppercase; font-weight: bold; }
    </style>
</head>
<body class="login-background">
    <div class="top-icons-group">
        <a href="anasayfa.php" class="top-icon"><i class="fas fa-home"></i></a>
    </div>

    <div class="container" style="max-width: 900px !important;">
        <h2 style="color: #d9534f;">
            <?php 
                if ($cinsiyet == 'k') echo "SIKILAŞMA & YAKIM (KADIN)";
                elseif ($program_kodu == 'ADAPTASYON') echo "ADAPTASYON (GÜVENLİ BAŞLANGIÇ)";
                elseif ($program_kodu == 'PRO_STD') echo "PROFESYONEL DEFİNASYON (5 GÜN)";
                elseif ($program_kodu == 'PRO_HIGH_ACT') echo "HIZLI YAĞ YAKIMI (4 GÜN)";
                elseif ($program_kodu == 'METABOLIK') echo "METABOLİK DİRENÇ (ORTA SEVİYE)";
                else echo "METABOLİK YAĞ YAKIMI (3 GÜN)";
            ?>
        </h2>
        
        <div class="nutrition-card" style="border-color: #f5c6cb; background: rgba(248, 215, 218, 0.2); color: #721c24;">
            <div class="strateji-badge"><?php echo $strateji_adi; ?></div>
            
            <h4>GÜNLÜK KALORİ HEDEFİN</h4>
            <h1 style="font-size: 3em; margin: 10px 0; color: #d9534f;"><?php echo $hedef_kalori; ?> kcal</h1>
            
            <div class="makro-container">
                <div class="makro-box protein">
                    <div class="makro-title">PROTEİN</div>
                    <div class="makro-val"><?php echo $protein_gr; ?>g</div>
                </div>
                <div class="makro-box karb">
                    <div class="makro-title">KARB</div>
                    <div class="makro-val"><?php echo $karb_gr; ?>g</div>
                </div>
                <div class="makro-box yag">
                    <div class="makro-title">YAĞ</div>
                    <div class="makro-val"><?php echo $yag_gr; ?>g</div>
                </div>
            </div>
            <small style="display:block; margin-top:10px; font-style:italic;"><?php echo $strateji_notu; ?></small>
        </div>

        <div class="tab-container">
            <div class="tab-buttons">
                <button class="tab-btn red-mode active" onclick="openTab('antrenman')">Antrenman Planı</button>
                <button class="tab-btn red-mode" onclick="openTab('kardiyo')">Kardiyo</button>
                <button class="tab-btn red-mode" onclick="openTab('beslenme')">Beslenme</button>
            </div>

            <div id="antrenman" class="tab-content active">
    
            <?php if ($cinsiyet == 'k'): ?>
                
                <div class="egzersiz-kart">
                    <strong style="color:#d9534f;"><i class="fas fa-venus"></i> Kadınlara Özel Sıkılaşma</strong>
                    <p>Bacak, kalça ve karın odaklı, nabzı yüksek tutan özel program.</p>
                </div>

                <?php if ($deneyim == 'yeni'): ?>
                    <h4 class="gun-baslik">GÜN 1 & 3: TÜM VÜCUT (Full Body)</h4>
                    <div class="egzersiz-kart">
                        <table class="program-table">
                            <tr><th>Hareket</th><th>Set x Tekrar</th></tr>
                            <tr><td>Goblet Squat (Dambıl)</td><td><span class="set-rep-badge">3 x 15</span></td></tr>
                            <tr><td>Glute Bridge (Köprü)</td><td><span class="set-rep-badge">4 x 20</span></td></tr>
                            <tr><td>Dumbbell Shoulder Press</td><td><span class="set-rep-badge">3 x 12</span></td></tr>
                            <tr><td>Lat Pulldown (Sırt)</td><td><span class="set-rep-badge">3 x 12</span></td></tr>
                            <tr><td>Plank</td><td><span class="set-rep-badge">3 x 30sn</span></td></tr>
                            <tr><td>Tempolu Yürüyüş</td><td><span class="set-rep-badge">20 Dk</span></td></tr>
                        </table>
                    </div>
                    <h4 class="gun-baslik">GÜN 2: BACAK & KARIN</h4>
                    <div class="egzersiz-kart">
                        <table class="program-table">
                            <tr><th>Hareket</th><th>Set x Tekrar</th></tr>
                            <tr><td>Lunge (Adım Alma)</td><td><span class="set-rep-badge">3 x 12 (Her Bacak)</span></td></tr>
                            <tr><td>Donkey Kicks</td><td><span class="set-rep-badge">3 x 15</span></td></tr>
                            <tr><td>Leg Raise (Karın)</td><td><span class="set-rep-badge">3 x 15</span></td></tr>
                            <tr><td>Bicycle Crunch</td><td><span class="set-rep-badge">3 x 20</span></td></tr>
                            <tr><td>Mountain Climbers</td><td><span class="set-rep-badge">3 x 30sn</span></td></tr>
                        </table>
                    </div>

                <?php else: ?>
                    <h4 class="gun-baslik">GÜN 1: GLUTE & HAMSTRING (KALÇA)</h4>
                    <div class="egzersiz-kart">
                        <table class="program-table">
                            <tr><th>Hareket</th><th>Set x Tekrar</th></tr>
                            <tr><td>Hip Thrust (Ağır)</td><td><span class="set-rep-badge">4 x 12</span></td></tr>
                            <tr><td>Romanian Deadlift</td><td><span class="set-rep-badge">3 x 12</span></td></tr>
                            <tr><td>Cable Kickback</td><td><span class="set-rep-badge">3 x 15</span></td></tr>
                            <tr><td>Sumo Squat</td><td><span class="set-rep-badge">3 x 15</span></td></tr>
                            <tr><td>Jumping Jacks (Nabız)</td><td><span class="set-rep-badge">1 Dakika</span></td></tr>
                        </table>
                    </div>
                    <h4 class="gun-baslik">GÜN 2: ÜST VÜCUT SIKILAŞMA</h4>
                    <div class="egzersiz-kart">
                        <table class="program-table">
                            <tr><th>Hareket</th><th>Set x Tekrar</th></tr>
                            <tr><td>Dumbbell Shoulder Press</td><td><span class="set-rep-badge">4 x 12</span></td></tr>
                            <tr><td>Seated Row (Sırt)</td><td><span class="set-rep-badge">3 x 15</span></td></tr>
                            <tr><td>Push Up (Diz Üstü)</td><td><span class="set-rep-badge">3 x 12</span></td></tr>
                            <tr><td>Tricep Extension (Sarkma Karşıtı)</td><td><span class="set-rep-badge">3 x 15</span></td></tr>
                            <tr><td>Russian Twist</td><td><span class="set-rep-badge">3 x 20</span></td></tr>
                        </table>
                    </div>
                    <h4 class="gun-baslik">GÜN 3: HIIT KARDİYO & CORE</h4>
                    <div class="egzersiz-kart">
                        <table class="program-table">
                            <tr><th>Hareket</th><th>Süre</th></tr>
                            <tr><td>Burpees</td><td><span class="set-rep-badge">3 x 10</span></td></tr>
                            <tr><td>High Knees (Diz Çekme)</td><td><span class="set-rep-badge">3 x 30sn</span></td></tr>
                            <tr><td>Plank to Pushup</td><td><span class="set-rep-badge">3 x 10</span></td></tr>
                            <tr><td>Mountain Climbers</td><td><span class="set-rep-badge">3 x 45sn</span></td></tr>
                        </table>
                    </div>
                <?php endif; ?>

            <?php else: ?>

                <?php if ($program_kodu == 'ADAPTASYON'): ?>
                    <div class="egzersiz-kart">
                        <strong style="color:#28a745;">BAŞLANGIÇ ADAPTASYON (HAFİF TEMPO)</strong>
                        <p>Vücudu yormadan yağ yakım sürecine giriş.</p>
                    </div>
                    
                    <h4 class="gun-baslik">PAZARTESİ - ÇARŞAMBA - CUMA</h4>
                    <div class="egzersiz-kart">
                        <table class="program-table">
                            <tr><th>Hareket</th><th>Set x Tekrar</th></tr>
                            <tr><td>Tempolu Yürüyüş (Isınma)</td><td><span class="set-rep-badge">10 Dk</span></td></tr>
                            <tr><td>Leg Press Machine</td><td><span class="set-rep-badge">3 x 15</span></td></tr>
                            <tr><td>Chest Press Machine</td><td><span class="set-rep-badge">3 x 15</span></td></tr>
                            <tr><td>Lat Pulldown</td><td><span class="set-rep-badge">3 x 15</span></td></tr>
                            <tr><td>Shoulder Press Machine</td><td><span class="set-rep-badge">3 x 15</span></td></tr>
                            <tr><td>Mekik (Crunch)</td><td><span class="set-rep-badge">3 x 20</span></td></tr>
                            <tr><td>Eliptik Bisiklet (Soğuma)</td><td><span class="set-rep-badge">15 Dk</span></td></tr>
                        </table>
                    </div>

                <?php elseif ($program_kodu == 'PRO_STD'): ?>
                    <div class="egzersiz-kart"><strong style="color:#d9534f;">5 GÜN DEFINASYON (YOĞUNLUK ODAKLI)</strong></div>
                    <p style="font-size:0.9em; color:#666;">Set aralarında dinlenme süresi maksimum 45 saniye.</p>

                    <h4 class="gun-baslik">GÜN 1: GÖĞÜS & KARIN</h4>
                    <div class="egzersiz-kart">
                        <table class="program-table">
                            <tr><th>Hareket</th><th>Set</th></tr>
                            <tr><td>Incline Bench Press</td><td><span class="set-rep-badge">4 x 12-15</span></td></tr>
                            <tr><td><span class="superset-tag">SÜPERSET</span> Dumbbell Fly + Push Up</td><td><span class="set-rep-badge">3 x 15 + Maks</span></td></tr>
                            <tr><td>Cable Crossover</td><td><span class="set-rep-badge">4 x 15</span></td></tr>
                            <tr><td>Hanging Leg Raise (Karın)</td><td><span class="set-rep-badge">4 x 15</span></td></tr>
                            <tr><td>Plank</td><td><span class="set-rep-badge">3 x 1dk</span></td></tr>
                        </table>
                    </div>

                    <h4 class="gun-baslik">GÜN 2: SIRT & ARKA OMUZ</h4>
                    <div class="egzersiz-kart">
                        <table class="program-table">
                            <tr><th>Hareket</th><th>Set</th></tr>
                            <tr><td>Wide Grip Pulldown</td><td><span class="set-rep-badge">4 x 12-15</span></td></tr>
                            <tr><td><span class="superset-tag">SÜPERSET</span> Seated Row + Face Pull</td><td><span class="set-rep-badge">3 x 15 + 15</span></td></tr>
                            <tr><td>T-Bar Row (Destekli)</td><td><span class="set-rep-badge">3 x 12</span></td></tr>
                            <tr><td>Hyperextension (Bel)</td><td><span class="set-rep-badge">3 x 20</span></td></tr>
                        </table>
                    </div>

                    <h4 class="gun-baslik">GÜN 3: OMUZ & KARDİYO</h4>
                    <div class="egzersiz-kart">
                        <table class="program-table">
                            <tr><th>Hareket</th><th>Set</th></tr>
                            <tr><td>Dumbbell Shoulder Press</td><td><span class="set-rep-badge">4 x 12</span></td></tr>
                            <tr><td><span class="superset-tag">SÜPERSET</span> Lateral Raise + Front Raise</td><td><span class="set-rep-badge">4 x 15 + 15</span></td></tr>
                            <tr><td>Upright Row</td><td><span class="set-rep-badge">3 x 15</span></td></tr>
                            <tr><td>HIIT Kardiyo (Koşu Bandı)</td><td><span class="set-rep-badge">20 Dk</span></td></tr>
                        </table>
                    </div>

                    <h4 class="gun-baslik">GÜN 4: BACAK</h4>
                    <div class="egzersiz-kart">
                        <table class="program-table">
                            <tr><th>Hareket</th><th>Set</th></tr>
                            <tr><td>Goblet Squat (Dambıl)</td><td><span class="set-rep-badge">4 x 15</span></td></tr>
                            <tr><td>Walking Lunge (Yürüyerek)</td><td><span class="set-rep-badge">3 x 20 adım</span></td></tr>
                            <tr><td>Leg Extension</td><td><span class="set-rep-badge">4 x 20 (Drop Set)</span></td></tr>
                            <tr><td>Leg Curl</td><td><span class="set-rep-badge">4 x 15</span></td></tr>
                        </table>
                    </div>
                    
                    <h4 class="gun-baslik">GÜN 5: KOL & TAM VÜCUT</h4>
                    <div class="egzersiz-kart">
                        <table class="program-table">
                            <tr><th>Hareket</th><th>Set</th></tr>
                            <tr><td><span class="superset-tag">SÜPERSET</span> Biceps Curl + Triceps Pushdown</td><td><span class="set-rep-badge">4 x 15 + 15</span></td></tr>
                            <tr><td>Hammer Curl</td><td><span class="set-rep-badge">3 x 15</span></td></tr>
                            <tr><td>Dips</td><td><span class="set-rep-badge">3 x Maks</span></td></tr>
                            <tr><td>Burpees (Kondisyon)</td><td><span class="set-rep-badge">3 x 15</span></td></tr>
                        </table>
                    </div>

                <?php elseif ($program_kodu == 'METABOLIK'): ?>
                    <?php if ($vucut_tipi == 'zayif'): ?>
                        <div class="egzersiz-kart">
                            <strong style="color:#f0ad4e;">HİPERTROFİ ODAKLI YAĞ YAKIMI (ORTA SEVİYE)</strong>
                            <p>Zayıf yapılı olduğun için sadece kardiyo yapmak seni daha da küçültür (Skinny kalırsın). Amacımız kas kütleni artırarak metabolizmanı ateşlemek (Recomp).</p>
                        </div>

                        <h4 class="gun-baslik">GÜN 1 & 3: ÜST VÜCUT (KAS İNŞASI)</h4>
                        <div class="egzersiz-kart">
                            <table class="program-table">
                                <tr><th>Hareket</th><th>Set x Tekrar</th></tr>
                                <tr><td>Incline Bench Press</td><td><span class="set-rep-badge">4 x 10</span></td></tr>
                                <tr><td>Barbell Row</td><td><span class="set-rep-badge">4 x 10</span></td></tr>
                                <tr><td>Overhead Press</td><td><span class="set-rep-badge">3 x 12</span></td></tr>
                                <tr><td>Lateral Raise</td><td><span class="set-rep-badge">3 x 15</span></td></tr>
                                <tr><td>Skullcrushers + Biceps Curl</td><td><span class="set-rep-badge">3 x 12+12</span></td></tr>
                            </table>
                        </div>

                        <h4 class="gun-baslik">GÜN 2 & 4: ALT VÜCUT (GÜÇ)</h4>
                        <div class="egzersiz-kart">
                            <table class="program-table">
                                <tr><th>Hareket</th><th>Set x Tekrar</th></tr>
                                <tr><td>Squat</td><td><span class="set-rep-badge">4 x 8-10</span></td></tr>
                                <tr><td>Romanian Deadlift</td><td><span class="set-rep-badge">4 x 10</span></td></tr>
                                <tr><td>Walking Lunge</td><td><span class="set-rep-badge">3 x 12 Adım</span></td></tr>
                                <tr><td>Plank</td><td><span class="set-rep-badge">3 x 1dk</span></td></tr>
                            </table>
                        </div>

                    <?php else: ?>
                        <div class="egzersiz-kart">
                            <strong style="color:#f0ad4e;">METABOLİK SÜPERSET (ORTA SEVİYE)</strong>
                            <p>Amaç: Zıt kas gruplarını (Örn: Göğüs ve Sırt) dinlenmeden peş peşe çalıştırarak nabzı yüksek tutmak ve maksimum yağ yakmak.</p>
                        </div>

                        <h4 class="gun-baslik">GÜN 1: GÖĞÜS & SIRT (ANTAGONIST SÜPERSET)</h4>
                        <div class="egzersiz-kart">
                            <table class="program-table">
                                <tr><th>Süperset Çiftleri (Dinlenmeden)</th><th>Set x Tekrar</th></tr>
                                <tr><td>Dumbbell Bench Press<br>Dumbbell Row</td><td><span class="set-rep-badge">4 x 12</span></td></tr>
                                <tr><td>Incline Push Up<br>Lat Pulldown</td><td><span class="set-rep-badge">3 x 15</span></td></tr>
                                <tr><td>Cable Fly<br>Face Pull</td><td><span class="set-rep-badge">3 x 15</span></td></tr>
                                <tr><td>Plank (Statik Bekleme)</td><td><span class="set-rep-badge">3 x 1dk</span></td></tr>
                            </table>
                        </div>

                        <h4 class="gun-baslik">GÜN 2: BACAK & KARDİYO</h4>
                        <div class="egzersiz-kart">
                            <table class="program-table">
                                <tr><th>Hareket</th><th>Set x Tekrar</th></tr>
                                <tr><td>Goblet Squat (Ağır)</td><td><span class="set-rep-badge">4 x 10</span></td></tr>
                                <tr><td>Walking Lunge</td><td><span class="set-rep-badge">3 x 20 Adım</span></td></tr>
                                <tr><td>Leg Curl + Leg Extension (Süperset)</td><td><span class="set-rep-badge">3 x 15+15</span></td></tr>
                                <tr><td>HIIT (Koşu Bandı: 1dk Depar / 1dk Yürüyüş)</td><td><span class="set-rep-badge">15 Dakika</span></td></tr>
                            </table>
                        </div>

                        <h4 class="gun-baslik">GÜN 3: OMUZ & KOL (METABOLİK)</h4>
                        <div class="egzersiz-kart">
                            <table class="program-table">
                                <tr><th>Süperset Çiftleri (Dinlenmeden)</th><th>Set x Tekrar</th></tr>
                                <tr><td>Shoulder Press<br>Mountain Climber (Nabız)</td><td><span class="set-rep-badge">4 x 12 + 30sn</span></td></tr>
                                <tr><td>Lateral Raise<br>Burpees (Nabız)</td><td><span class="set-rep-badge">3 x 15 + 10</span></td></tr>
                                <tr><td>Biceps Curl<br>Triceps Pushdown</td><td><span class="set-rep-badge">4 x 12</span></td></tr>
                            </table>
                        </div>
                    <?php endif; ?>

                <?php elseif ($program_kodu == 'PRO_HIGH_ACT'): ?>
                    <div class="egzersiz-kart"><strong style="color:#d9534f;">4 GÜN METABOLİK GÜÇ</strong></div>
                    <h4 class="gun-baslik">ANTRENMAN A (Pzt/Per)</h4>
                    <div class="egzersiz-kart">
                        <table class="program-table">
                            <tr><th>Hareket</th><th>Set</th></tr>
                            <tr><td>Squat</td><td><span class="set-rep-badge">4 x 10</span></td></tr>
                            <tr><td>Bench Press</td><td><span class="set-rep-badge">4 x 10</span></td></tr>
                            <tr><td>Row</td><td><span class="set-rep-badge">4 x 12</span></td></tr>
                            <tr><td>Kettlebell Swing (Nabız)</td><td><span class="set-rep-badge">4 x 20</span></td></tr>
                        </table>
                    </div>
                    <h4 class="gun-baslik">ANTRENMAN B (Salı/Cuma)</h4>
                    <div class="egzersiz-kart">
                        <table class="program-table">
                            <tr><th>Hareket</th><th>Set</th></tr>
                            <tr><td>Deadlift</td><td><span class="set-rep-badge">3 x 8</span></td></tr>
                            <tr><td>Overhead Press</td><td><span class="set-rep-badge">4 x 10</span></td></tr>
                            <tr><td>Lunge</td><td><span class="set-rep-badge">3 x 15/Bacak</span></td></tr>
                            <tr><td>Plank to Pushup</td><td><span class="set-rep-badge">3 x 12</span></td></tr>
                        </table>
                    </div>

                <?php else: ?>
                    <div class="egzersiz-kart"><strong style="color:#28a745;">3 GÜN CIRCUIT (İSTASYON)</strong></div>
                    <p>Hareketler arası dinlenme yok. Set sonu 2 dk dinlen.</p>
                    <div class="egzersiz-kart">
                        <table class="program-table">
                            <tr><th>Hareket</th><th>Set</th></tr>
                            <tr><td>Goblet Squat</td><td><span class="set-rep-badge">3 x 15</span></td></tr>
                            <tr><td>Push Up (Şınav)</td><td><span class="set-rep-badge">3 x Maks</span></td></tr>
                            <tr><td>Dumbbell Row</td><td><span class="set-rep-badge">3 x 15</span></td></tr>
                            <tr><td>Shoulder Press</td><td><span class="set-rep-badge">3 x 15</span></td></tr>
                            <tr><td>Mountain Climbers</td><td><span class="set-rep-badge">3 x 30sn</span></td></tr>
                        </table>
                    </div>
                <?php endif; ?>

            <?php endif; ?>
            </div> 
            
            <div id="kardiyo" class="tab-content">
                <div class="cardio-box" style="background: #fff3cd; color: #856404; border: 1px solid #ffeeba; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                    <i class="fas fa-heartbeat"></i> <strong>Senin İçin En Uygun Yöntem:</strong>
                    <p style="margin-top:5px;"><?php echo $kardiyo_metni; ?></p>
                </div>

                <div class="ogun-karti" style="border-left-color: #0275d8;">
                    <div class="ogun-baslik" style="color: #0275d8;">
                        <span><i class="fas fa-mountain"></i> "12-3-30" Kuralı (Popüler)</span>
                    </div>
                    <div class="ogun-icerik">
                        <p>Koşu bandında: %12 Eğim, 3 Hız (veya 4.8 km/s), 30 Dakika.</p>
                    </div>
                </div>

                <div class="egzersiz-kart">
                    <strong style="color:#d9534f;">⚠️ Bunları Asla Yapma!</strong>
                    <ul class="yasak-listesi" style="margin-left: 20px; margin-top: 10px;">
                        <li><strong>Ağırlıktan Önce Kardiyo:</strong> Enerjini koşu bandında bitirme. Önce ağırlık kaldır, sonra kardiyo yap.</li>
                        <li><strong>Aç Karnına HIIT:</strong> Eğer kan şekerin düşüyorsa veya tansiyonun varsa yapma.</li>
                    </ul>
                </div>
            </div>

            <div id="beslenme" class="tab-content">
                <div class="egzersiz-kart" style="background: #e9ecef; border-left: 5px solid #6c757d;">
                    <strong style="color:#333;"><i class="fas fa-info-circle"></i> Vücut Tipine Göre Taktik</strong>
                    <p style="font-size:0.9em; margin-top:5px;">
                        <?php 
                            if($vucut_tipi == 'yagli') echo "İnsülin direncin olabilir. Karbonhidratı sadece antrenman çevresinde tüket.";
                            elseif($vucut_tipi == 'kasli') echo "Protein alımını yüksek tutmalısın, yoksa yağ ile birlikte kas da gider.";
                            else echo "Dengeli beslen, akşam öğünlerinde karbonhidratı azalt.";
                        ?>
                    </p>
                </div>

                <div class="ogun-karti">
                    <div class="ogun-baslik">
                        <span><i class="fas fa-egg"></i> Kahvaltı</span>
                        <span class="ogun-saat">08:00 - 09:00</span>
                    </div>
                    <div class="ogun-icerik">
                        <ul>
                            <li><strong>Protein:</strong> 3 Adet Haşlanmış Yumurta (Sarısı ile).</li>
                            <li><strong>Kaliteli Karb:</strong> 3 yemek kaşığı Yulaf Ezmesi (Su veya az sütle).</li>
                            <li><strong>Yeşillik:</strong> Roka, Maydanoz (Ödem atmak için).</li>
                        </ul>
                    </div>
                </div>

                <div class="ogun-karti">
                    <div class="ogun-baslik">
                        <span><i class="fas fa-drumstick-bite"></i> Öğle Yemeği</span>
                        <span class="ogun-saat">12:30 - 13:30</span>
                    </div>
                    <div class="ogun-icerik">
                        <ul>
                            <li><strong>Protein:</strong> 150gr Tavuk Göğsü veya Izgara Köfte.</li>
                            <li><strong>Karb:</strong> 5-6 yemek kaşığı Bulgur Pilavı veya Esmer Pirinç.</li>
                            <li><strong>Lif:</strong> Mevsim Salatası (Az zeytinyağlı).</li>
                        </ul>
                    </div>
                </div>

                <div class="ogun-karti">
                    <div class="ogun-baslik">
                        <span><i class="fas fa-apple-alt"></i> Antrenman Öncesi</span>
                        <span class="ogun-saat">16:00 - 16:30</span>
                    </div>
                    <div class="ogun-icerik">
                        <ul>
                            <li>1 Adet Yeşil Elma (Şekeri düşüktür, enerji verir).</li>
                            <li>10 Adet Çiğ Badem veya Fındık (Tok tutar).</li>
                            <li>1 Fincan Şekersiz Filtre Kahve (Metabolizma hızlandırır).</li>
                        </ul>
                    </div>
                </div>

                <div class="ogun-karti">
                    <div class="ogun-baslik">
                        <span><i class="fas fa-leaf"></i> Akşam Yemeği (KRİTİK ÖĞÜN)</span>
                        <span class="ogun-saat">19:30 - 20:00</span>
                    </div>
                    <div class="ogun-icerik">
                        <ul>
                            <li style="color:#d9534f;"><strong>Kural:</strong> Bu öğünde ekmek, pilav, makarna YASAK.</li>
                            <li><strong>Protein:</strong> Ton Balığı, Izgara Balık veya Hindi.</li>
                            <li><strong>Sebze:</strong> Haşlanmış Brokoli, Kabak veya Bol Salata.</li>
                        </ul>
                    </div>
                </div>

                <div class="egzersiz-kart">
                    <h4 style="margin-bottom:10px; color:#d9534f;">Altın Kurallar</h4>
                    <ul class="yasak-listesi" style="margin-left:20px;">
                        <li><strong>Şeker:</strong> Kola, meyve suyu ve tatlılar göbek yağını doğrudan besler. Tamamen kes.</li>
                        <li><strong>Su:</strong> Günde 3 litre su içmezsen yağ yakamazsın.</li>
                        <li><strong>Uyku:</strong> 7 saatten az uyursan vücut stres yapar ve göbekte yağ depolar.</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <a href="degerlendirme.php" class="geri-don"><i class="fas fa-redo"></i> Analizi Tekrarla</a>
    </div>

    <script>
        function openTab(tabName) {
            var i;
            var x = document.getElementsByClassName("tab-content");
            var btn = document.getElementsByClassName("tab-btn");
            for (i = 0; i < x.length; i++) { x[i].style.display = "none"; x[i].classList.remove('active'); }
            for (i = 0; i < btn.length; i++) { btn[i].classList.remove("active"); }
            document.getElementById(tabName).style.display = "block";
            event.currentTarget.classList.add("active");
        }
    </script>
</body>
</html>