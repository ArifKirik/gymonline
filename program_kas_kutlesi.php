<?php
session_start();
if (!isset($_SESSION['kullanici_adi']) || !isset($_SESSION['hesap_kalori'])) {
    header("Location: index.php");
    exit();
}

$gunluk_kalori = $_SESSION['hesap_kalori'];
$user_kilo = $_SESSION['user_kilo'];
$vucut_tipi = isset($_SESSION['vucut_tipi']) ? $_SESSION['vucut_tipi'] : 'normal';
$deneyim = isset($_SESSION['deneyim']) ? $_SESSION['deneyim'] : 'yeni';
$cinsiyet = isset($_SESSION['cinsiyet']) ? $_SESSION['cinsiyet'] : 'e'; 

// --- AKILLI KALORİ VE STRATEJİ HESABI ---
$surplus = 0;
$strateji_adi = "";
$strateji_notu = "";

// SENARYO 1: ZAYIF (Ektomorf)
if ($vucut_tipi == 'zayif') {
    $surplus = 600; 
    $strateji_adi = "AGGRESSIVE BULK (HIZLI HACİM)";
    $strateji_notu = "Metabolizman çok hızlı. Mideni doldurmadan yüksek kalori almak için 'Sıvı Kaloriler' kullanacağız.";
    
    $hedef_kalori = $gunluk_kalori + $surplus;
    $protein_gr = round(($hedef_kalori * 0.25) / 4);
    $karb_gr = round(($hedef_kalori * 0.55) / 4);
    $yag_gr = round(($hedef_kalori * 0.20) / 9);

// SENARYO 2: YAĞLI (Endomorf)
} elseif ($vucut_tipi == 'yagli') {
    $surplus = 100; 
    $strateji_adi = "RECOMPOSITION (YAĞ YAKARKEN KAS)";
    $strateji_notu = "Karbonhidratı sadece antrenman çevresinde tüketerek insülin hassasiyetini yöneteceğiz.";
    
    $hedef_kalori = $gunluk_kalori + $surplus;
    $protein_gr = round(($hedef_kalori * 0.40) / 4);
    $karb_gr = round(($hedef_kalori * 0.35) / 4);
    $yag_gr = round(($hedef_kalori * 0.25) / 9);

// SENARYO 3: KASLI (Mezomorf / Sporcu)
} elseif ($vucut_tipi == 'kasli') {
    $surplus = 500; 
    $strateji_adi = "PERFORMANCE BULK (PRO)";
    $strateji_notu = "Kaslarını dolu tutmak için antrenman öncesi ve sonrası yüksek karbonhidrat yüklemesi yapacağız.";
    
    $hedef_kalori = $gunluk_kalori + $surplus;
    $protein_gr = round(($hedef_kalori * 0.35) / 4);
    $karb_gr = round(($hedef_kalori * 0.45) / 4);
    $yag_gr = round(($hedef_kalori * 0.20) / 9);

// SENARYO 4: NORMAL
} else {
    $surplus = 350; 
    $strateji_adi = "LEAN BULK (TEMİZ BÜYÜME)";
    $strateji_notu = "Yağlanmadan büyümek için kompleks karbonhidratlar (esmer pirinç, yulaf) tüketeceğiz.";
    
    $hedef_kalori = $gunluk_kalori + $surplus;
    $protein_gr = round(($hedef_kalori * 0.30) / 4);
    $karb_gr = round(($hedef_kalori * 0.50) / 4);
    $yag_gr = round(($hedef_kalori * 0.20) / 9);
}

// PROGRAM SEVİYESİ BELİRLEME
$program_basligi = "";
if ($deneyim == 'yeni') {
    $program_basligi = "TEMEL İNŞA (0-3 AY)";
} elseif ($deneyim == 'orta') {
    $program_basligi = "HİPERTROFİ SPLIT (ORTA SEVİYE)";
} else {
    $program_basligi = "MAX HACİM PPL (İLERİ SEVİYE)";
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hacim & Kas İnşası Programı</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        /* Kas İnşası İçin Mavi Tema */
        .ogun-karti { 
            background: #fff; 
            border-left: 5px solid #0275d8; 
            margin-bottom: 15px; 
            padding: 15px; 
            border-radius: 4px; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.05); 
            text-align: left; 
        }
        .ogun-baslik { 
            font-weight: bold; 
            color: #0275d8; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 10px;
            font-size: 1.1em;
        }
        .ogun-saat { 
            font-size: 0.8em; 
            background: #d1ecf1; 
            padding: 3px 10px; 
            border-radius: 15px; 
            color: #0c5460; 
            font-weight: 600;
        }
        .ogun-icerik ul { padding-left: 20px; margin: 0; }
        .ogun-icerik li { margin-bottom: 5px; color: #444; }
        
        .program-table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 0.9em; }
        .program-table th { background: #0275d8; color: white; padding: 8px; text-align: left; border-radius: 5px 5px 0 0; }
        .program-table td { border-bottom: 1px solid #eee; padding: 8px; color: #333; }
        .set-rep-badge { background: #e2e6ea; color: #333; padding: 2px 6px; border-radius: 4px; font-weight: 600; font-size: 0.85em; }
        .gun-baslik { margin-top: 25px; margin-bottom: 5px; color: #0275d8; font-size: 1.1em; border-left: 4px solid #0275d8; padding-left: 10px; }
        
        .tab-btn.active { background-color: #0275d8 !important; border-color: #0275d8 !important; }
        
        .strateji-badge { display: inline-block; background: #0275d8; color: white; padding: 5px 10px; border-radius: 15px; font-size: 0.8em; margin-bottom: 10px; text-transform: uppercase; font-weight: bold; }
        
        /* Supplement Kutusu */
        .supp-box { display:flex; gap:10px; flex-wrap:wrap; margin-top:10px; }
        .supp-item { background: #f8f9fa; border:1px solid #ddd; padding:5px 10px; border-radius:5px; font-size:0.85em; font-weight:bold; color:#555; }
    </style>
</head>
<body class="login-background">
    <div class="top-icons-group">
        <a href="anasayfa.php" class="top-icon"><i class="fas fa-home"></i></a>
    </div>

    <div class="container" style="max-width: 900px !important;">
        <h2 style="color: #0275d8;"><?php echo $program_basligi; ?></h2>
        
        <div class="nutrition-card" style="border-color: #b8daff; background: rgba(184, 218, 255, 0.2); color: #004085;">
            <div class="strateji-badge"><?php echo $strateji_adi; ?></div>
            
            <h4>GÜNLÜK KALORİ HEDEFİN</h4>
            <h1 style="font-size: 3em; margin: 10px 0; color: #0275d8;"><?php echo $hedef_kalori; ?> kcal</h1>
            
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
                <button class="tab-btn active" onclick="openTab('antrenman')">Antrenman Programı</button>
                <button class="tab-btn" onclick="openTab('beslenme')">Beslenme & Supplement</button>
            </div>

            <div id="antrenman" class="tab-content active">
                
                <?php if ($cinsiyet == 'k'): ?>
                    <div class="egzersiz-kart">
                        <strong style="color:#e83e8c;"><i class="fas fa-venus"></i> Kadınlara Özel Program</strong>
                        <p>Bu program, alt vücut (Glute & Hamstring) gelişimini ve bel inceliğini ön planda tutar.</p>
                    </div>
                    <h4 class="gun-baslik">GÜN 1: KALÇA & BACAK (GLUTE FOCUS)</h4>
                    <table class="program-table">
                        <tr><th>Hareket</th><th>Set x Tekrar</th></tr>
                        <tr><td>Hip Thrust (En Önemli)</td><td><span class="set-rep-badge">4 x 12-15</span></td></tr>
                        <tr><td>Goblet Squat</td><td><span class="set-rep-badge">3 x 12</span></td></tr>
                        <tr><td>Romanian Deadlift (RDL)</td><td><span class="set-rep-badge">4 x 12</span></td></tr>
                        <tr><td>Cable Kickback</td><td><span class="set-rep-badge">3 x 15 (Her Bacak)</span></td></tr>
                        <tr><td>Plank</td><td><span class="set-rep-badge">3 x 1 Dakika</span></td></tr>
                    </table>
                    <h4 class="gun-baslik">GÜN 2: ÜST VÜCUT & SIKILAŞMA</h4>
                    <table class="program-table">
                        <tr><th>Hareket</th><th>Set x Tekrar</th></tr>
                        <tr><td>Dumbbell Shoulder Press</td><td><span class="set-rep-badge">3 x 12</span></td></tr>
                        <tr><td>Lat Pulldown (Sırt)</td><td><span class="set-rep-badge">3 x 15</span></td></tr>
                        <tr><td>Push Up (Diz Üstü)</td><td><span class="set-rep-badge">3 x 10</span></td></tr>
                        <tr><td>Lateral Raise</td><td><span class="set-rep-badge">3 x 15</span></td></tr>
                        <tr><td>Tricep Extension</td><td><span class="set-rep-badge">3 x 12</span></td></tr>
                    </table>
                    <h4 class="gun-baslik">GÜN 3: TÜM VÜCUT & KARDİYO</h4>
                    <table class="program-table">
                        <tr><th>Hareket</th><th>Set x Tekrar</th></tr>
                        <tr><td>Walking Lunge</td><td><span class="set-rep-badge">3 x 20 Adım</span></td></tr>
                        <tr><td>Sumo Squat (Dumbbell)</td><td><span class="set-rep-badge">3 x 15</span></td></tr>
                        <tr><td>Face Pull</td><td><span class="set-rep-badge">3 x 15</span></td></tr>
                        <tr><td>Mountain Climbers</td><td><span class="set-rep-badge">3 x 45sn</span></td></tr>
                        <tr><td>Eliptik / Yürüyüş</td><td><span class="set-rep-badge">20 Dakika</span></td></tr>
                    </table>

                <?php else: ?>
                    <?php if ($deneyim == 'yeni'): ?>
                        <div class="egzersiz-kart">
                            <strong style="color:#28a745;">FULL BODY (TÜM VÜCUT)</strong>
                            <p>Haftada 3 gün (Pzt-Çar-Cum) uygulanır.</p>
                        </div>
                        <h4 class="gun-baslik">ANTRENMAN A (Pazartesi - Cuma)</h4>
                        <table class="program-table">
                            <tr><th>Hareket</th><th>Set x Tekrar</th></tr>
                            <tr><td>Leg Press</td><td><span class="set-rep-badge">3 x 12</span></td></tr>
                            <tr><td>Chest Press Machine</td><td><span class="set-rep-badge">3 x 12</span></td></tr>
                            <tr><td>Lat Pulldown</td><td><span class="set-rep-badge">3 x 12</span></td></tr>
                            <tr><td>Shoulder Press Machine</td><td><span class="set-rep-badge">3 x 12</span></td></tr>
                            <tr><td>Dumbbell Curl</td><td><span class="set-rep-badge">3 x 15</span></td></tr>
                            <tr><td>Triceps Pushdown</td><td><span class="set-rep-badge">3 x 15</span></td></tr>
                        </table>
                        <h4 class="gun-baslik">ANTRENMAN B (Çarşamba)</h4>
                        <table class="program-table">
                            <tr><th>Hareket</th><th>Set x Tekrar</th></tr>
                            <tr><td>Goblet Squat</td><td><span class="set-rep-badge">3 x 12</span></td></tr>
                            <tr><td>Dumbbell Shoulder Press</td><td><span class="set-rep-badge">3 x 12</span></td></tr>
                            <tr><td>Seated Cable Row</td><td><span class="set-rep-badge">3 x 12</span></td></tr>
                            <tr><td>Push Up</td><td><span class="set-rep-badge">3 x Maks</span></td></tr>
                            <tr><td>Plank</td><td><span class="set-rep-badge">3 x 30sn</span></td></tr>
                        </table>
                    <?php elseif ($deneyim == 'orta'): ?>
                        <div class="egzersiz-kart"><strong style="color:#f0ad4e;">UPPER / LOWER SPLIT</strong><p>Haftada 4 gün (Pzt-Salı-Per-Cuma).</p></div>
                        <h4 class="gun-baslik">GÜN 1 & 3: ÜST VÜCUT</h4>
                        <table class="program-table">
                            <tr><th>Hareket</th><th>Set x Tekrar</th></tr>
                            <tr><td>Bench Press</td><td><span class="set-rep-badge">4 x 8-10</span></td></tr>
                            <tr><td>Barbell Row</td><td><span class="set-rep-badge">4 x 8-10</span></td></tr>
                            <tr><td>Overhead Press</td><td><span class="set-rep-badge">3 x 10-12</span></td></tr>
                            <tr><td>Lat Pulldown</td><td><span class="set-rep-badge">3 x 10-12</span></td></tr>
                            <tr><td>Barbell Curl</td><td><span class="set-rep-badge">3 x 10</span></td></tr>
                        </table>
                        <h4 class="gun-baslik">GÜN 2 & 4: ALT VÜCUT</h4>
                        <table class="program-table">
                            <tr><th>Hareket</th><th>Set x Tekrar</th></tr>
                            <tr><td>Squat</td><td><span class="set-rep-badge">4 x 8-10</span></td></tr>
                            <tr><td>Romanian Deadlift</td><td><span class="set-rep-badge">4 x 8-10</span></td></tr>
                            <tr><td>Leg Extension</td><td><span class="set-rep-badge">3 x 12-15</span></td></tr>
                            <tr><td>Calf Raise</td><td><span class="set-rep-badge">4 x 15</span></td></tr>
                        </table>
                    <?php else: ?>
                        <div class="egzersiz-kart"><strong style="color:#d9534f;">PUSH / PULL / LEGS</strong><p>Maksimum Hacim Döngüsü. 3 Gün Antrenman, 1 Gün Dinlenme.</p></div>
                        <h4 class="gun-baslik">GÜN 1: PUSH</h4>
                        <table class="program-table">
                            <tr><th>Hareket</th><th>Set x Tekrar</th></tr>
                            <tr><td>Incline Dumbbell Press</td><td><span class="set-rep-badge">4 x 8-10</span></td></tr>
                            <tr><td>Flat Bench Press</td><td><span class="set-rep-badge">3 x 10-12</span></td></tr>
                            <tr><td>Overhead Press</td><td><span class="set-rep-badge">4 x 8-12</span></td></tr>
                            <tr><td>Triceps Pushdown</td><td><span class="set-rep-badge">4 x 12</span></td></tr>
                        </table>
                        <h4 class="gun-baslik">GÜN 2: PULL</h4>
                        <table class="program-table">
                            <tr><th>Hareket</th><th>Set x Tekrar</th></tr>
                            <tr><td>Pull Up (Barfiks)</td><td><span class="set-rep-badge">4 x Maks</span></td></tr>
                            <tr><td>Barbell Row</td><td><span class="set-rep-badge">4 x 8-10</span></td></tr>
                            <tr><td>Face Pull</td><td><span class="set-rep-badge">4 x 15</span></td></tr>
                            <tr><td>Hammer Curl</td><td><span class="set-rep-badge">4 x 12</span></td></tr>
                        </table>
                        <h4 class="gun-baslik">GÜN 3: LEGS</h4>
                        <table class="program-table">
                            <tr><th>Hareket</th><th>Set x Tekrar</th></tr>
                            <tr><td>Squat</td><td><span class="set-rep-badge">4 x 6-8</span></td></tr>
                            <tr><td>Leg Press</td><td><span class="set-rep-badge">4 x 10-12</span></td></tr>
                            <tr><td>Romanian Deadlift</td><td><span class="set-rep-badge">4 x 8-10</span></td></tr>
                            <tr><td>Walking Lunge</td><td><span class="set-rep-badge">3 x 20 Adım</span></td></tr>
                        </table>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <div id="beslenme" class="tab-content">
                
                <?php if ($vucut_tipi == 'zayif'): ?>
                    <div class="egzersiz-kart" style="background: #e3f2fd; border-left: 5px solid #004085;">
                        <strong style="color:#004085;"><i class="fas fa-bolt"></i> Zayıflar İçin Kilo Alma Rehberi</strong>
                        <p>Amacımız mideyi tıka basa doldurmak değil, <strong>kalori yoğunluğu yüksek</strong> besinler tüketmek.</p>
                    </div>

                    <div class="ogun-karti">
                        <div class="ogun-baslik"><span><i class="fas fa-coffee"></i> Kahvaltı (08:00)</span> <span class="ogun-saat">850 kcal</span></div>
                        <div class="ogun-icerik">
                            <ul>
                                <li>3 Adet Yumurta (Haşlanmış veya Omlet)</li>
                                <li>100gr Yulaf Ezmesi + Tam Yağlı Süt</li>
                                <li>1 Avuç Ceviz veya Badem</li>
                                <li>1 Yemek Kaşığı Bal</li>
                            </ul>
                        </div>
                    </div>

                    <div class="ogun-karti">
                        <div class="ogun-baslik"><span><i class="fas fa-utensils"></i> Öğle Yemeği (13:00)</span> <span class="ogun-saat">900 kcal</span></div>
                        <div class="ogun-icerik">
                            <ul>
                                <li>200gr Tavuk Göğsü veya Hindi</li>
                                <li>1.5 Porsiyon Pirinç Pilavı veya Makarna</li>
                                <li>Zeytinyağlı Salata</li>
                                <li>Ayran</li>
                            </ul>
                        </div>
                    </div>

                    <div class="ogun-karti">
                        <div class="ogun-baslik"><span><i class="fas fa-cookie-bite"></i> Ara Öğün (Pre-Workout)</span> <span class="ogun-saat">400 kcal</span></div>
                        <div class="ogun-icerik">
                            <ul>
                                <li>2 Dilim Fıstık Ezmeli Ekmek</li>
                                <li>1 Adet Muz</li>
                                <li>Filtre Kahve (Sade)</li>
                            </ul>
                        </div>
                    </div>

                    <div class="ogun-karti">
                        <div class="ogun-baslik"><span><i class="fas fa-drumstick-bite"></i> Akşam (Antrenman Sonrası)</span> <span class="ogun-saat">950 kcal</span></div>
                        <div class="ogun-icerik">
                            <ul>
                                <li>200gr Kırmızı Et veya Somon (Yağlı balık iyidir)</li>
                                <li>Bol Patates Püresi veya Pirinç</li>
                                <li>Haşlanmış Sebzeler</li>
                            </ul>
                        </div>
                    </div>

                    <div class="ogun-karti">
                        <div class="ogun-baslik"><span><i class="fas fa-pills"></i> Önerilen Supplementler</span></div>
                        <div class="supp-box">
                            <span class="supp-item">Gainer (Karbonhidrat Tozu)</span>
                            <span class="supp-item">Kreatin Monohidrat</span>
                            <span class="supp-item">Multivitamin</span>
                        </div>
                    </div>

                <?php elseif ($vucut_tipi == 'yagli'): ?>
                    <div class="egzersiz-kart" style="background: #f8d7da; border-left: 5px solid #721c24;">
                        <strong style="color:#721c24;"><i class="fas fa-fire"></i> Yağ Yakarken Kas İnşası</strong>
                        <p>Tok kalmak için <strong>hacmi büyük, kalorisi düşük</strong> (sebze gibi) besinlere odaklanıyoruz.</p>
                    </div>

                    <div class="ogun-karti">
                        <div class="ogun-baslik"><span><i class="fas fa-coffee"></i> Kahvaltı (08:00)</span> <span class="ogun-saat">Proteine Odaklan</span></div>
                        <div class="ogun-icerik">
                            <ul>
                                <li>3 Yumurta Beyazı + 1 Tam Yumurta (Omlet)</li>
                                <li>Bol Maydanoz, Dereotu, Biber (Sınırsız)</li>
                                <li>5-6 Adet Zeytin</li>
                                <li>Yarım Dilim Tam Buğday Ekmeği</li>
                            </ul>
                        </div>
                    </div>

                    <div class="ogun-karti">
                        <div class="ogun-baslik"><span><i class="fas fa-utensils"></i> Öğle Yemeği (13:00)</span> <span class="ogun-saat">Düşük Karb</span></div>
                        <div class="ogun-icerik">
                            <ul>
                                <li>150gr Izgara Tavuk</li>
                                <li>Dev Kase Yeşil Salata (Az yağlı)</li>
                                <li>4-5 Kaşık Bulgur Pilavı</li>
                            </ul>
                        </div>
                    </div>

                    <div class="ogun-karti">
                        <div class="ogun-baslik"><span><i class="fas fa-dumbbell"></i> Antrenman Öncesi</span> <span class="ogun-saat">Enerji</span></div>
                        <div class="ogun-icerik">
                            <ul>
                                <li>1 Adet Yeşil Elma veya Yarım Muz</li>
                                <li>10 Adet Çiğ Badem</li>
                                <li>Sade Kahve</li>
                            </ul>
                        </div>
                    </div>

                    <div class="ogun-karti">
                        <div class="ogun-baslik"><span><i class="fas fa-moon"></i> Akşam Yemeği</span> <span class="ogun-saat">Sebze Ağırlıklı</span></div>
                        <div class="ogun-icerik">
                            <ul>
                                <li>Zeytinyağlı Sebze Yemeği (Fasulye, Kabak vb.)</li>
                                <li>Bir kase Yoğurt (Pul biberli - metabolizma için)</li>
                                <li>Karbonhidrat yok (Pirinç/Ekmek tüketme)</li>
                            </ul>
                        </div>
                    </div>

                    <div class="ogun-karti">
                        <div class="ogun-baslik"><span><i class="fas fa-pills"></i> Önerilen Supplementler</span></div>
                        <div class="supp-box">
                            <span class="supp-item">L-Carnitine (Kardiyo öncesi)</span>
                            <span class="supp-item">Whey Protein</span>
                            <span class="supp-item">BCAA</span>
                        </div>
                    </div>

                <?php else: ?>
                    <div class="egzersiz-kart" style="background: #d4edda; border-left: 5px solid #155724;">
                        <strong style="color:#155724;"><i class="fas fa-check-circle"></i> Clean Bulk Beslenmesi</strong>
                        <p>Vücudun ideal dengede. Bunu korumak için makroları eşit dağıtıyoruz.</p>
                    </div>

                    <div class="ogun-karti">
                        <div class="ogun-baslik"><span><i class="fas fa-coffee"></i> Kahvaltı</span> <span class="ogun-saat">Dengeli</span></div>
                        <div class="ogun-icerik">
                            <ul>
                                <li>2 Tam Yumurta</li>
                                <li>50gr Beyaz Peynir</li>
                                <li>2 Dilim Ekmek veya 60gr Yulaf</li>
                                <li>Domates, Salatalık</li>
                            </ul>
                        </div>
                    </div>

                    <div class="ogun-karti">
                        <div class="ogun-baslik"><span><i class="fas fa-utensils"></i> Öğle Yemeği</span> <span class="ogun-saat">Karbonhidrat Yüklemesi</span></div>
                        <div class="ogun-icerik">
                            <ul>
                                <li>150-200gr Köfte, Tavuk veya Balık</li>
                                <li>1 Porsiyon Pirinç veya Makarna</li>
                                <li>Mevsim Salatası</li>
                            </ul>
                        </div>
                    </div>

                    <div class="ogun-karti">
                        <div class="ogun-baslik"><span><i class="fas fa-cookie-bite"></i> Ara Öğün</span></div>
                        <div class="ogun-icerik">
                            <ul>
                                <li>Protein Bar veya Meyve + Kuruyemiş</li>
                            </ul>
                        </div>
                    </div>

                    <div class="ogun-karti">
                        <div class="ogun-baslik"><span><i class="fas fa-drumstick-bite"></i> Akşam Yemeği</span></div>
                        <div class="ogun-icerik">
                            <ul>
                                <li>Baklagil Yemeği (Nohut, Mercimek) veya Et Sote</li>
                                <li>Az miktar Pilav</li>
                                <li>Yoğurt</li>
                            </ul>
                        </div>
                    </div>

                    <div class="ogun-karti">
                        <div class="ogun-baslik"><span><i class="fas fa-pills"></i> Önerilen Supplementler</span></div>
                        <div class="supp-box">
                            <span class="supp-item">Kreatin (Günlük 5gr)</span>
                            <span class="supp-item">Whey Protein</span>
                            <span class="supp-item">Pre-Workout</span>
                        </div>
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
            for (i = 0; i < x.length; i++) { x[i].style.display = "none"; x[i].classList.remove('active'); }
            for (i = 0; i < btn.length; i++) { btn[i].classList.remove("active"); }
            document.getElementById(tabName).style.display = "block";
            event.currentTarget.classList.add("active");
        }
    </script>
</body>
</html>