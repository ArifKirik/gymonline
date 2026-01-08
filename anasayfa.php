<?php
session_start();
if (!isset($_SESSION['kullanici_adi'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spor Koçluğu - Anasayfa</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* --- MODERN RESET & TEMEL AYARLAR --- */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #121212 0%, #1e2a38 100%);
            color: #ffffff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: url('https://www.transparenttextures.com/patterns/carbon-fibre.png');
            opacity: 0.1;
            z-index: -1;
        }

        /* --- SAĞ ÜST İKON GRUBU --- */
        #top-bar {
            position: absolute;
            top: 30px;
            right: 40px;
            display: flex;
            gap: 15px;
            z-index: 10;
        }

        .icon-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5em;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.5);
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255,255,255,0.1);
        }

        .whatsapp { background: rgba(37, 211, 102, 0.2); color: #25D366; }
        .instagram { background: rgba(225, 48, 108, 0.2); color: #E1306C; }
        .profile { background: rgba(240, 173, 78, 0.2); color: #f0ad4e; }

        .icon-btn:hover {
            transform: translateY(-3px) scale(1.1);
            background: rgba(255,255,255,0.1);
        }

        /* --- ANA İÇERİK KARTI (GLASSMORPHISM) --- */
        .glass-container {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 50px 40px;
            text-align: center;
            max-width: 600px;
            width: 90%;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
            animation: fadeIn 1s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h1 {
            font-size: 2.2em;
            font-weight: 700;
            margin-bottom: 10px;
            background: linear-gradient(to right, #ffffff, #a5b4fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        p.welcome-text {
            color: #b0b3b8;
            font-size: 1.1em;
            margin-bottom: 40px;
            line-height: 1.6;
        }

        /* --- BÜYÜK AKSİYON KARTI (CTA) --- */
        .action-card {
            display: block;
            text-decoration: none;
            background: linear-gradient(135deg, #0275d8 0%, #00d2ff 100%);
            border-radius: 15px;
            padding: 30px 20px;
            color: white;
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 10px 30px rgba(2, 117, 216, 0.4);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .action-card:hover {
            transform: scale(1.03) translateY(-5px);
            box-shadow: 0 20px 40px rgba(2, 117, 216, 0.6);
        }

        .action-card::after {
            content: '';
            position: absolute;
            top: -50%; left: -50%; width: 200%; height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 60%);
            opacity: 0; transform: scale(0.5);
            transition: opacity 0.5s, transform 0.5s;
        }
        .action-card:hover::after { opacity: 1; transform: scale(1); }

        .card-icon { font-size: 3em; margin-bottom: 15px; animation: pulse 2s infinite; }
        @keyframes pulse { 0% { transform: scale(1); opacity: 1; } 50% { transform: scale(1.1); opacity: 0.8; } 100% { transform: scale(1); opacity: 1; } }

        .action-card h3 { font-size: 1.5em; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; }
        .action-card p { font-size: 0.95em; opacity: 0.9; }

        .card-arrow {
            margin-top: 20px;
            font-weight: 600;
            display: inline-block;
            background: rgba(255,255,255,0.2);
            padding: 8px 20px;
            border-radius: 20px;
            transition: 0.3s;
        }
        .action-card:hover .card-arrow { background: white; color: #0275d8; padding-right: 30px; }

        /* --- YENİ EKLENEN BUTONLAR (MARKET & PREMIUM) --- */
        .grid-buttons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .mini-card {
            flex: 1;
            padding: 20px;
            border-radius: 15px;
            text-decoration: none;
            color: white;
            text-align: center;
            transition: 0.3s;
            border: 1px solid rgba(255,255,255,0.1);
            background: rgba(255,255,255,0.05);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .mini-card:hover {
            transform: translateY(-3px);
            background: rgba(255,255,255,0.1);
            border-color: rgba(255,255,255,0.3);
        }

        .mini-icon {
            font-size: 1.8em;
            margin-bottom: 5px;
            display: block;
        }
        
        /* Premium Butonu Özel Stili */
        .premium-bg {
            background: linear-gradient(135deg, #ffd700 0%, #ff8c00 100%) !important;
            color: #000 !important;
            border: none !important;
        }
        .premium-bg:hover {
            box-shadow: 0 10px 20px rgba(255, 215, 0, 0.3);
        }

        /* --- ALT BİLGİ VE ÇIKIŞ --- */
        .footer-info {
            margin-top: 30px;
            font-size: 0.85em;
            color: #6c757d;
        }

        .logout-btn {
            margin-top: 30px;
            display: inline-block;
            color: #ff6b6b;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9em;
            transition: 0.3s;
            border: 1px solid rgba(255, 107, 107, 0.3);
            padding: 8px 20px;
            border-radius: 5px;
        }
        .logout-btn:hover { background: rgba(255, 107, 107, 0.1); color: #ff4757; }

    </style>
</head>
<body>

   <div id="top-bar">
        <a href="profil.php" class="icon-btn profile" title="Profil Ayarları">
            <i class="fas fa-user-cog"></i>
        </a>
    </div>

    <div class="glass-container">
        <h1>Hoş geldin, <?php echo htmlspecialchars($_SESSION['kullanici_adi']); ?></h1>
        <p class="welcome-text">
            Sıradan bir antrenman programı değil, <b>senin genetiğine ve hedeflerine</b> 
            özel tasarlanmış bir yol haritası oluşturacağız. Hazır mısın?
        </p>

        <a href="degerlendirme.php" class="action-card">
            <div class="card-icon"><i class="fas fa-dna"></i></div>
            <h3>Profesyonel Vücut Analizi</h3>
            <p>Yapay zeka destekli sistem ile seviyeni belirle ve programını oluştur.</p>
            <div class="card-arrow">TESTİ BAŞLAT <i class="fas fa-arrow-right"></i></div>
        </a>

        <div class="grid-buttons">
            <a href="market.php" class="mini-card">
                <span class="mini-icon"><i class="fas fa-shopping-bag"></i></span>
                <span style="font-weight:600;">Mağaza</span>
            </a>
            <a href="premium.php" class="mini-card premium-bg">
                <span class="mini-icon"><i class="fas fa-crown"></i></span>
                <span style="font-weight:800;">Premium</span>
            </a>
        </div>

        <div class="footer-info">
            <i class="fas fa-lock"></i> Programlar analiz sonucuna göre otomatik olarak kilitli kasaya eklenir.
        </div>

        <a href="cikis.php" class="logout-btn">Güvenli Çıkış Yap</a>
    </div>

</body>
</html>