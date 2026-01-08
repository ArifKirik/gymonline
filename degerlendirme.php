<?php
session_start();
include 'veritabani.php';

if (!isset($_SESSION['kullanici_adi'])) {
    header("Location: index.php");
    exit();
}

$kullanici_adi = $_SESSION['kullanici_adi'];
// Mevcut verileri çek
$sql = "SELECT * FROM kullanicilar WHERE kullanici_adi = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $kullanici_adi);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Veri Alımı ve Güvenlik Kontrolleri (Boş gelirse varsayılan değer ata)
    $yas = intval($_POST['yas']);
    if ($yas < 10) $yas = 20; // Hata önleyici

    $boy = intval($_POST['boy']);
    if ($boy < 100) $boy = 170; // Hata önleyici

    $kilo = floatval($_POST['kilo']);
    if ($kilo < 30) $kilo = 60; // Hata önleyici

    $cinsiyet = $_POST['cinsiyet'];
    $aktivite = floatval($_POST['aktivite']);
    if ($aktivite < 1.2) $aktivite = 1.2; // Hata önleyici

    $vucut_tipi = $_POST['vucut_tipi']; 
    $deneyim = $_POST['deneyim']; 
    $antrenman_yeri = isset($_POST['antrenman_yeri']) ? $_POST['antrenman_yeri'] : 'salon';
    
    $hedef = '';
    $powerlifting_tur = '';
    $pilates_hedef = '';

    if ($antrenman_yeri == 'ev_pilates') {
        $pilates_hedef = $_POST['pilates_hedef'];
        $hedef = 'pilates';
    } else {
        $hedef = $_POST['hedef'];
        $powerlifting_tur = isset($_POST['powerlifting_tur']) ? $_POST['powerlifting_tur'] : '';
    }

    // BMI HESABI
    $boy_m = $boy / 100;
    $bmi = ($boy_m > 0) ? $kilo / ($boy_m * $boy_m) : 0;

    // BMR (KALORİ) HESABI - Mifflin-St Jeor Formülü
    if ($cinsiyet == 'e') {
        $bmr = (10 * $kilo) + (6.25 * $boy) - (5 * $yas) + 5;
    } else {
        $bmr = (10 * $kilo) + (6.25 * $boy) - (5 * $yas) - 161;
    }

    $gunluk_kalori = $bmr * $aktivite;

    // --- KRİTİK DÜZELTME: GÜVENLİK SINIRI ---
    // Eğer hesaplama hatası olur veya çok düşük çıkarsa en az 1400 yap.
    // Bu, sonraki sayfalarda -500 yapıldığında eksiye düşmeyi engeller.
    if ($gunluk_kalori < 1400) {
        $gunluk_kalori = 1400; 
    }

    $_SESSION['hesap_bmi'] = number_format($bmi, 1);
    $_SESSION['hesap_kalori'] = round($gunluk_kalori);
    $_SESSION['user_kilo'] = $kilo;
    $_SESSION['vucut_tipi'] = $vucut_tipi;      
    $_SESSION['aktivite_duzeyi'] = $aktivite;   
    $_SESSION['kullanici_hedefi'] = $hedef;     
    $_SESSION['powerlifting_tur'] = $powerlifting_tur;
    $_SESSION['deneyim'] = $deneyim;
    $_SESSION['antrenman_yeri'] = $antrenman_yeri;
    $_SESSION['pilates_hedef'] = $pilates_hedef;
    $_SESSION['cinsiyet'] = $cinsiyet;

    // Veritabanı Güncelleme
    $update_sql = "UPDATE kullanicilar SET yas=?, boy=?, kilo=?, cinsiyet=?, hedef=?, antrenman_yeri=?, pilates_hedef=? WHERE kullanici_adi=?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("iddsssss", $yas, $boy, $kilo, $cinsiyet, $hedef, $antrenman_yeri, $pilates_hedef, $kullanici_adi);
    $stmt->execute();

    // Yönlendirme
    if ($antrenman_yeri == 'ev_pilates') {
        header("Location: program_pilates.php");
    } elseif ($hedef == 'powerlifting') {
        header("Location: program_powerlifting.php");
    } elseif ($hedef == 'yag_yakimi') {
        header("Location: program_yag_yakimi.php");
    } elseif ($hedef == 'kas_kutlesi') {
        header("Location: program_kas_kutlesi.php");
    } else {
        header("Location: program_kas_kutlesi.php");
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profesyonel Analiz</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* CSS AYARLARI */
        
        body.login-background { 
            background: linear-gradient(135deg, #1c92d2 0%, #0f2027 100%) !important;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px 0;
        }

        .overlay { display: none !important; }

        .prof-card {
            background: #ffffff;
            padding: 45px;
            border-radius: 25px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3); 
            width: 100%;
            max-width: 480px;
            position: relative;
            z-index: 2;
            margin: 20px 0;
        }

        .icon-header {
            text-align: center;
            margin-bottom: 25px;
        }
        .icon-header i {
            font-size: 3.5rem;
            background: linear-gradient(to right, #1c92d2, #0f2027);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .prof-card h2 {
            color: #1a2a3a;
            font-weight: 700;
            text-align: center;
            margin-bottom: 8px;
            font-size: 1.8rem;
        }
        .prof-card p {
            color: #7a8b9a;
            text-align: center;
            font-size: 0.9rem;
            margin-bottom: 35px;
        }

        .input-wrapper {
            margin-bottom: 20px;
        }
        .input-wrapper label {
            color: #4a5b6c;
            font-weight: 600;
            font-size: 0.85rem;
            margin-bottom: 8px;
            display: block;
            margin-left: 5px;
        }

        .input-with-icon {
            position: relative;
            background: #ffffff;
            border: 2px solid #eef2f7;
            border-radius: 15px;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .input-with-icon:focus-within {
            border-color: #1c92d2;
            box-shadow: 0 5px 15px rgba(28, 146, 210, 0.15);
            transform: translateY(-2px);
        }

        .input-with-icon i {
            color: #b0b8c1;
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            transition: 0.3s;
            font-size: 1.1rem;
        }
        
        .input-with-icon:focus-within i {
            color: #1c92d2;
        }

        .input-with-icon input, 
        .input-with-icon select {
            width: 100%;
            border: none;
            background: transparent;
            padding: 16px 16px 16px 50px; /* İkon payı */
            font-size: 0.95rem;
            color: #333;
            outline: none;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            /* Browser varsayılan stillerini sıfırla */
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
        }

        /* Sayı inputlarındaki okları gizle (Chrome, Safari, Edge, Opera) */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        /* Sayı inputlarındaki okları gizle (Firefox) */
        input[type=number] {
            -moz-appearance: textfield;
        }

        ::placeholder { color: #ccc; }

        .btn-premium {
            background: linear-gradient(135deg, #1c92d2 0%, #2980b9 100%);
            border: none;
            border-radius: 15px;
            padding: 18px;
            color: white;
            font-weight: 600;
            font-size: 1rem;
            letter-spacing: 0.5px;
            box-shadow: 0 10px 20px rgba(28, 146, 210, 0.3);
            transition: all 0.3s ease;
            width: 100%;
            cursor: pointer;
            margin-top: 15px;
        }
        .btn-premium:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(28, 146, 210, 0.4);
            background: linear-gradient(135deg, #2980b9 0%, #1c92d2 100%);
        }

        #canli-sonuc {
            background: linear-gradient(to right, #f8fbff, #f1f7fc);
            padding: 20px;
            border-radius: 15px;
            border: 1px solid #e1eaf5;
            display: none; 
            margin-bottom: 20px;
            animation: fadeIn 0.5s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .home-btn {
            position: absolute;
            top: 20px;
            left: 20px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            text-decoration: none;
            backdrop-filter: blur(5px);
            transition: 0.3s;
            border: 1px solid rgba(255,255,255,0.2);
        }
        .home-btn:hover {
            background: white;
            color: #1c92d2;
        }

        @media (max-width: 600px) {
            .prof-card { padding: 30px 20px; margin: 10px; }
        }

    </style>
</head>
<body class="login-background">

    <a href="anasayfa.php" class="home-btn"><i class="fas fa-home"></i></a>

    <div class="analiz-wrapper">
        <div class="prof-card">
            
            <div class="icon-header">
                <i class="fas fa-dumbbell"></i>
            </div>

            <h2>Vücut Analizi</h2>
            <p>Sana özel programı oluşturmak için analiz edelim.</p>

            <form method="POST">
                <div class="form-grid">
                    
                    <div class="input-wrapper">
                        <label>Cinsiyet</label>
                        <div class="input-with-icon">
                            <i class="fas fa-venus-mars"></i>
                            <select name="cinsiyet" id="cinsiyet" required onchange="mantikKontrolu()">
                                <option value="" disabled selected>Seçiniz</option>
                                <option value="e">Erkek</option>
                                <option value="k">Kadın</option>
                            </select>
                        </div>
                    </div>

                    <div class="input-wrapper">
                        <label>Yaş</label>
                        <div class="input-with-icon">
                            <i class="fas fa-birthday-cake"></i>
                            <input type="number" name="yas" required placeholder="Örn: 24">
                        </div>
                    </div>

                    <div class="input-wrapper">
                        <label>Boy (cm)</label>
                        <div class="input-with-icon">
                            <i class="fas fa-ruler-vertical"></i>
                            <input type="number" name="boy" value="<?php echo $user['boy']; ?>" required placeholder="180">
                        </div>
                    </div>

                    <div class="input-wrapper">
                        <label>Kilo (kg)</label>
                        <div class="input-with-icon">
                            <i class="fas fa-weight"></i>
                            <input type="number" step="0.1" name="kilo" value="<?php echo $user['kilo']; ?>" required placeholder="75.5">
                        </div>
                    </div>

                    <div class="input-wrapper form-full" id="antrenman-yeri-soru" style="display: none;">
                        <label style="color:#d63384;">Nerede Spor Yapacaksın?</label>
                        <div class="input-with-icon">
                            <i class="fas fa-home"></i>
                            <select name="antrenman_yeri" id="antrenman_yeri" onchange="mantikKontrolu()">
                                <option value="salon">Spor Salonu (Fitness / Ağırlık)</option>
                                <option value="ev_pilates">Evde / Pilates & Yoga</option>
                            </select>
                        </div>
                    </div>

                    <div class="input-wrapper form-full">
                        <label>Aynadaki Görüntün</label>
                        <div class="input-with-icon">
                            <i class="fas fa-user-check"></i>
                            <select name="vucut_tipi" id="vucut_tipi" required onchange="mantikKontrolu()">
                                <option value="" disabled selected>Seçiniz...</option>
                                <option value="normal">Normalim (Orta Karar)</option>
                                <option value="yagli">Yağ oranım yüksek / Balık etliyim</option>
                                <option value="zayif">Zayıfım / İnceyim</option>
                                <option value="kasli">Spor geçmişim var / Sıkıyım</option>
                            </select>
                        </div>
                    </div>

                    <div class="input-wrapper form-full" id="salon-hedef-soru">
                        <label>Spor Salonundaki Hedefin</label>
                        <div class="input-with-icon">
                            <i class="fas fa-bullseye"></i>
                            <select name="hedef" id="hedef" onchange="mantikKontrolu()">
                                <option value="yag_yakimi">Yağ Yakmak & Sıkılaşmak</option>
                                <option value="kas_kutlesi">Estetik Vücut & Kas Yapmak</option>
                                <option value="powerlifting">Güç Odaklı (Powerlifting)</option>
                            </select>
                        </div>
                    </div>

                    <div class="input-wrapper form-full" id="pilates-hedef-soru" style="display: none;">
                        <label style="color:#d63384;">Pilates/Ev Odak Noktan?</label>
                        <div class="input-with-icon">
                            <i class="fas fa-spa"></i>
                            <select name="pilates_hedef" id="pilates_hedef">
                                <option value="sikilasma">Tüm Vücut Sıkılaşma & İncelme</option>
                                <option value="karin_bel">İnce Bel & Dümdüz Karın</option>
                                <option value="esneklik">Esneklik & Postür Düzeltme</option>
                            </select>
                        </div>
                    </div>

                    <div class="input-wrapper form-full" id="powerlifting-soru" style="display: none;">
                        <label style="color:#0275d8;">Powerlifting Tarzın?</label>
                        <div class="input-with-icon">
                            <i class="fas fa-fist-raised"></i>
                            <select name="powerlifting_tur" id="powerlifting_tur">
                                <option value="siklet">Siklet (Kilo almadan güçlen)</option>
                                <option value="unlimited">Ağır Siklet (Maksimum Kütle)</option>
                            </select>
                        </div>
                    </div>

                    <div class="input-wrapper form-full">
                        <label>Deneyim Seviyen</label>
                        <div class="input-with-icon">
                            <i class="fas fa-medal"></i>
                            <select name="deneyim" id="deneyim" required>
                                <option value="yeni">Yeni Başlıyorum</option>
                                <option value="orta">Orta Seviye</option>
                                <option value="ileri">İleri Seviye</option>
                            </select>
                        </div>
                    </div>

                    <div class="input-wrapper form-full">
                        <label>Günlük Hareket Seviyen</label>
                        <div class="input-with-icon">
                            <i class="fas fa-running"></i>
                            <select name="aktivite" id="aktivite">
                                <option value="1.2">Masa başı / Hareketsiz</option>
                                <option value="1.375">Az Hareketli</option>
                                <option value="1.55">Orta Hareketli</option>
                                <option value="1.725">Çok Hareketli</option>
                            </select>
                        </div>
                        <div id="mantik-uyari" style="display: none; margin-top: 10px; padding: 12px; background: #fff0f0; border-left: 4px solid #d9534f; color: #d9534f; font-size: 0.85em; border-radius: 4px;"></div>
                    </div>

                    <div id="canli-sonuc">
                        <div style="display: flex; align-items: center; justify-content: space-between;">
                            <div>
                                <h4 style="margin:0; color:#1c92d2; font-size:0.95rem;">Anlık Analiz</h4>
                                <p style="margin:3px 0 0; color:#666; font-size:0.85rem;">
                                    BMI İndeksi: <strong id="bmi-deger" style="color:#333; font-size:1.1em;">--</strong>
                                </p>
                            </div>
                            <div id="bmi-durum-kutu" style="background: #eee; padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; color:#555;">
                                Veri bekleniyor
                            </div>
                        </div>
                    </div>

                </div>

                <button type="submit" class="btn-premium">
                    PROGRAMI OLUŞTUR <i class="fas fa-arrow-right" style="margin-left: 8px;"></i>
                </button>

            </form>
        </div>
    </div>

    <script>
        function mantikKontrolu() {
            var cinsiyet = document.getElementById("cinsiyet").value;
            var antrenmanYeriDiv = document.getElementById("antrenman-yeri-soru");
            var antrenmanYeriVal = document.getElementById("antrenman_yeri").value;
            
            var salonHedefDiv = document.getElementById("salon-hedef-soru");
            var pilatesHedefDiv = document.getElementById("pilates-hedef-soru");
            var powerDiv = document.getElementById("powerlifting-soru");
            var hedefVal = document.getElementById("hedef").value;
            var vucutTipi = document.getElementById("vucut_tipi").value;
            var uyari = document.getElementById("mantik-uyari");

            uyari.style.display = "none";
            uyari.innerHTML = "";

            if (cinsiyet === "k") {
                antrenmanYeriDiv.style.display = "block";
            } else {
                antrenmanYeriDiv.style.display = "none";
                document.getElementById("antrenman_yeri").value = "salon";
                antrenmanYeriVal = "salon";
            }

            if (antrenmanYeriVal === "ev_pilates" && cinsiyet === "k") {
                salonHedefDiv.style.display = "none";   
                powerDiv.style.display = "none";        
                pilatesHedefDiv.style.display = "block";
            } else {
                salonHedefDiv.style.display = "block";  
                pilatesHedefDiv.style.display = "none"; 
                
                if (hedefVal === "powerlifting") {
                    powerDiv.style.display = "block";
                } else {
                    powerDiv.style.display = "none";
                }
            }

            var aktiviteSelect = document.getElementById("aktivite");
            var deneyimSelect = document.getElementById("deneyim");
            
            deneyimSelect.options[0].disabled = false;
            aktiviteSelect.options[0].disabled = false;

            if (vucutTipi === "kasli") {
                if (deneyimSelect.value === "yeni") deneyimSelect.value = "orta";
                deneyimSelect.options[0].disabled = true;
                aktiviteSelect.options[0].disabled = true;
            }
            if (vucutTipi === "zayif" && hedefVal == "yag_yakimi" && antrenmanYeriVal == "salon") {
                gosterUyari("Zayıfsın, yağ yakımı yerine kas kütlesi seçmelisin.");
            }
        }

        function gosterUyari(mesaj) {
            var uyariDiv = document.getElementById("mantik-uyari");
            uyariDiv.style.display = "block";
            uyariDiv.innerHTML = "⚠️ " + mesaj;
        }

        function canliHesapla() {
            let boyInput = document.querySelector('input[name="boy"]');
            let kiloInput = document.querySelector('input[name="kilo"]');
            
            if (!boyInput || !kiloInput) return;

            let boy = parseFloat(boyInput.value);
            let kilo = parseFloat(kiloInput.value);
            let sonucDiv = document.getElementById('canli-sonuc');
            let durumKutu = document.getElementById('bmi-durum-kutu');
            
            if (boy > 0 && kilo > 0) {
                let boyMetre = boy / 100;
                let bmi = (kilo / (boyMetre * boyMetre)).toFixed(1);
                
                document.getElementById('bmi-deger').innerText = bmi;
                
                let durum = "";
                let renk = "";
                let yaziRengi = "#fff";
                
                if(bmi < 18.5) { durum = "Zayıf"; renk = "#f1c40f"; yaziRengi="#333"; }
                else if(bmi < 25) { durum = "İdeal"; renk = "#2ecc71"; }
                else if(bmi < 30) { durum = "Fazla Kilolu"; renk = "#e67e22"; }
                else { durum = "Obez"; renk = "#e74c3c"; }

                durumKutu.innerText = durum;
                durumKutu.style.backgroundColor = renk;
                durumKutu.style.color = yaziRengi;
                
                sonucDiv.style.display = 'block';
            } else {
                sonucDiv.style.display = 'none';
            }
        }
        
        window.onload = function() {
            mantikKontrolu();
            canliHesapla();
            
            let boyInput = document.querySelector('input[name="boy"]');
            let kiloInput = document.querySelector('input[name="kilo"]');
            
            if(boyInput) boyInput.addEventListener('input', canliHesapla);
            if(kiloInput) kiloInput.addEventListener('input', canliHesapla);
        };
    </script>
</body>
</html>