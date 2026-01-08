<?php
session_start();
include 'veritabani.php';

if (!isset($_SESSION['kullanici_adi'])) {
    header("Location: index.php");
    exit();
}

$kullanici_adi = $_SESSION['kullanici_adi'];
$mesaj = "";

// --- SAHTE ÖDEME İŞLEMİ ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['premium_ol'])) {
    $sql = "UPDATE kullanicilar SET uyelik_tipi=1 WHERE kullanici_adi=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $kullanici_adi);
    
    if ($stmt->execute()) {
        $_SESSION['uyelik_tipi'] = 1; 
        $mesaj = "Tebrikler! Artık PREMIUM üyesin.";
    }
}

// Mevcut durumu kontrol et
$sorgu = $conn->query("SELECT uyelik_tipi FROM kullanicilar WHERE kullanici_adi='$kullanici_adi'");
$uye = $sorgu->fetch_assoc();
$is_premium = ($uye['uyelik_tipi'] == 1);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Üyelik</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        /* --- ARKA PLAN DÜZELTMESİ --- */
        .glass-container {
            background: rgba(15, 15, 15, 0.95); /* Koyu Mat Siyah */
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 40px;
            width: 95%; max-width: 1000px;
            margin: 50px auto;
            position: relative; 
            z-index: 50; /* Tıklanabilir olması için öne aldık */
            box-shadow: 0 20px 50px rgba(0,0,0,0.8);
            color: white;
        }

        .pricing-container { display: flex; gap: 20px; justify-content: center; flex-wrap: wrap; margin-top: 30px; }
        
        .plan-card {
            background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px; padding: 30px; width: 300px; text-align: center;
            transition: 0.3s; position: relative; overflow: hidden;
        }
        .plan-card:hover { transform: translateY(-10px); background: rgba(255,255,255,0.08); }
        
        .plan-name { font-size: 1.5em; font-weight: bold; color: #fff; }
        .plan-price { font-size: 2.5em; font-weight: 700; color: #4facfe; margin: 10px 0; }
        .plan-features { list-style: none; padding: 0; text-align: left; margin: 20px 0; font-size: 0.9em; color: #ddd; }
        .plan-features li { margin-bottom: 10px; display: flex; align-items: center; gap: 10px; }
        .plan-features li i { color: #28a745; }
        .plan-features li.disabled { color: #666; text-decoration: line-through; }
        
        .best-value { border: 2px solid #ffd700; box-shadow: 0 0 20px rgba(255, 215, 0, 0.2); }
        .badge-best {
            position: absolute; top: 15px; right: -30px; background: #ffd700; color: #000;
            padding: 5px 30px; transform: rotate(45deg); font-weight: bold; font-size: 0.8em;
        }

        /* Sahte Ödeme Modalı */
        .payment-modal {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.9); z-index: 2000; justify-content: center; align-items: center;
        }
        .payment-box {
            background: #1e1e1e; padding: 30px; border-radius: 15px; width: 90%; max-width: 400px;
            text-align: center; border: 1px solid #333; box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        }
        .cc-input {
            width: 100%; padding: 12px; margin: 10px 0; background: #333; border: 1px solid #444;
            color: white; border-radius: 8px; outline: none; font-family: monospace;
        }
    </style>
</head>
<body class="login-background">

    <div style="position: absolute; top: 30px; left: 40px; z-index: 60;">
        <a href="anasayfa.php" style="color:white; text-decoration:none; font-weight:600; display:flex; align-items:center; gap:8px;">
            <i class="fas fa-arrow-left"></i> Anasayfa
        </a>
    </div>

    <div class="glass-container">
        <h2 style="color: #ffd700; text-align: center;">PREMIUM AYRICALIKLARI</h2>
        <p style="color: #aaa; text-align: center;">Sıradan bir üyeliğin ötesine geç, potansiyelini katla.</p>

        <?php if ($mesaj): ?>
            <div style="background: rgba(40,167,69,0.2); border:1px solid #28a745; color:#28a745; padding:15px; border-radius:10px; margin:20px 0; text-align:center;">
                <i class="fas fa-check-circle"></i> <?php echo $mesaj; ?>
            </div>
        <?php endif; ?>

        <div class="pricing-container">
            
            <div class="plan-card">
                <div class="plan-name">Başlangıç</div>
                <div class="plan-price">₺0</div>
                <ul class="plan-features">
                    <li><i class="fas fa-check"></i> Temel Vücut Analizi</li>
                    <li><i class="fas fa-check"></i> Standart Antrenman</li>
                    <li class="disabled"><i class="fas fa-times"></i> Gelişmiş Diyet Planı</li>
                    <li class="disabled"><i class="fas fa-times"></i> Koç ile İletişim</li>
                    <li class="disabled"><i class="fas fa-times"></i> İlerleme Grafiği</li>
                </ul>
                <button class="glass-btn" style="background: transparent; border: 1px solid #555; color: #555; cursor: default;">Mevcut Plan</button>
            </div>

            <div class="plan-card best-value">
                <div class="badge-best">EN İYİ</div>
                <div class="plan-name">PRO ATLET</div>
                <div class="plan-price">₺2000<span style="font-size:0.4em; font-weight:normal;">/Ay</span></div>
                <ul class="plan-features">
                    <li><i class="fas fa-check"></i> Tüm Analizler Açık</li>
                    <li><i class="fas fa-check"></i> Kişiye Özel Beslenme</li>
                    <li><i class="fas fa-check"></i> 7/24 WhatsApp Desteği</li>
                    <li><i class="fas fa-check"></i> Detaylı Supplement Rehberi</li>
                    <li><i class="fas fa-check"></i> İndirimli Market Fiyatları</li>
                </ul>
                
                <?php if ($is_premium): ?>
                    <button class="glass-btn" style="background: linear-gradient(135deg, #28a745, #218838);">
                        <i class="fas fa-check"></i> ZATEN ÜYESİN
                    </button>
                <?php else: ?>
                    <button onclick="openPayment()" class="glass-btn" style="background: linear-gradient(135deg, #ffd700, #ffa500); color: #000; font-weight: bold;">
                        HEMEN YÜKSELT
                    </button>
                <?php endif; ?>
            </div>

        </div>
    </div>

    <div id="paymentModal" class="payment-modal">
        <div class="payment-box">
            <h3 style="color:white; margin-bottom:10px;">Güvenli Ödeme (Demo)</h3>
            <p style="color:#aaa; font-size:0.8em; margin-bottom:20px;">Kart bilgilerini girmene gerek yok, bu bir simülasyondur.</p>
            
            <form method="POST">
                <div style="text-align:left; margin-bottom:10px;">
                    <label style="color:#888; font-size:0.8em;">Kart Sahibi</label>
                    <input type="text" class="cc-input" value="Demo Kullanıcı" readonly>
                </div>
                <div style="text-align:left; margin-bottom:20px;">
                    <label style="color:#888; font-size:0.8em;">Kart Numarası</label>
                    <input type="text" class="cc-input" value="**** **** **** 1234" readonly>
                </div>
                
                <button type="submit" name="premium_ol" class="glass-btn" style="background: #28a745;">
                    ÖDEMEYİ ONAYLA (2000₺)
                </button>
                <button type="button" onclick="closePayment()" style="background:transparent; border:none; color:#aaa; margin-top:15px; cursor:pointer;">İptal Et</button>
            </form>
        </div>
    </div>

    <script>
        function openPayment() { document.getElementById('paymentModal').style.display = 'flex'; }
        function closePayment() { document.getElementById('paymentModal').style.display = 'none'; }
    </script>
</body>
</html>