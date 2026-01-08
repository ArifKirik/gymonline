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
    <title>Sporcu Marketi</title>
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
            width: 95%; max-width: 1100px;
            margin: 80px auto; 
            position: relative; 
            z-index: 50; 
            box-shadow: 0 20px 50px rgba(0,0,0,0.8);
            color: white;
        }

        /* --- FİLTRE BUTONLARI --- */
        .filter-container {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        
        .filter-btn {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            color: #aaa;
            padding: 8px 20px;
            border-radius: 20px;
            cursor: pointer;
            transition: 0.3s;
            font-size: 0.9em;
        }
        
        .filter-btn:hover, .filter-btn.active {
            background: #4facfe;
            color: white;
            border-color: #4facfe;
            box-shadow: 0 0 10px rgba(79, 172, 254, 0.4);
        }

        /* --- MARKET GRID --- */
        .market-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }
        
        .product-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            padding: 20px;
            text-align: center;
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.2);
            box-shadow: 0 15px 30px rgba(0,0,0,0.4);
        }

        /* Ürün Rozeti (Badge) */
        .badge {
            position: absolute;
            top: 15px;
            left: 15px;
            padding: 4px 10px;
            border-radius: 5px;
            font-size: 0.7em;
            font-weight: bold;
            text-transform: uppercase;
            z-index: 10;
        }
        .badge.hot { background: #ff4757; color: white; }
        .badge.sale { background: #ffd32a; color: black; }
        .badge.new { background: #2ed573; color: white; }

        /* Ürün Görsel Alanı */
        .prod-img {
            height: 160px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(0,0,0,0) 70%);
            border-radius: 15px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4em;
            color: #ddd;
            transition: 0.3s;
        }
        
        .product-card:hover .prod-img {
            transform: scale(1.05);
            color: #fff;
        }

        .prod-info h3 { font-size: 1.1em; font-weight: 600; color: #fff; margin-bottom: 5px; }
        .prod-info p { font-size: 0.85em; color: #888; margin-bottom: 15px; min-height: 40px; }
        
        .price-tag {
            font-size: 1.5em;
            font-weight: 700;
            color: #4facfe;
            margin-bottom: 15px;
            display: block;
            text-shadow: 0 0 10px rgba(79, 172, 254, 0.3);
        }

        .btn-buy {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #0275d8, #00d2ff);
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-buy:hover { opacity: 0.9; box-shadow: 0 5px 15px rgba(2, 117, 216, 0.4); }
        
        /* Sepet İkonu */
        .cart-icon {
            position: fixed; top: 30px; right: 40px; 
            font-size: 1.5em; color: white; cursor: pointer; z-index: 100;
            background: rgba(0,0,0,0.6); padding: 12px; border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.2);
            transition: 0.3s;
        }
        .cart-icon:hover { transform: scale(1.1); background: #0275d8; }
        
        .cart-badge {
            position: absolute; top: -5px; right: -5px;
            background: #ff4757; color: white;
            font-size: 0.6em; padding: 4px 8px; border-radius: 50%;
            border: 2px solid #121212;
        }

        /* --- TOAST BİLDİRİM (Alert Yerine) --- */
        #toast {
            visibility: hidden;
            min-width: 250px;
            background-color: #28a745; /* Yeşil */
            color: #fff;
            text-align: center;
            border-radius: 8px;
            padding: 16px;
            position: fixed;
            z-index: 2000;
            left: 50%;
            bottom: 30px;
            transform: translateX(-50%);
            font-size: 1em;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            display: flex; align-items: center; justify-content: center; gap: 10px;
        }

        #toast.show {
            visibility: visible;
            animation: fadein 0.5s, fadeout 0.5s 2.5s;
        }

        @keyframes fadein { from {bottom: 0; opacity: 0;} to {bottom: 30px; opacity: 1;} }
        @keyframes fadeout { from {bottom: 30px; opacity: 1;} to {bottom: 0; opacity: 0;} }

    </style>
</head>
<body class="login-background">

    <div style="position: absolute; top: 30px; left: 40px; z-index: 60;">
        <a href="anasayfa.php" style="color:white; text-decoration:none; font-weight:600; display:flex; align-items:center; gap:8px;">
            <i class="fas fa-arrow-left"></i> Anasayfa
        </a>
    </div>

    <div class="cart-icon" onclick="showCart()">
        <i class="fas fa-shopping-cart"></i>
        <span class="cart-badge" id="cart-count">0</span>
    </div>

    <div class="glass-container">
        <h2 style="color: #4facfe; text-align: center; margin-bottom: 10px;">
            <i class="fas fa-store"></i> Sporcu Marketi
        </h2>
        <p style="color: #aaa; text-align: center; margin-bottom: 30px;">
            Hedefine ulaşman için profesyonel ekipman ve takviyeler.
        </p>

        <div class="filter-container">
            <button class="filter-btn active" onclick="filterSelection('all')">Tümü</button>
            <button class="filter-btn" onclick="filterSelection('supplement')">Supplement</button>
            <button class="filter-btn" onclick="filterSelection('ekipman')">Ekipman</button>
            <button class="filter-btn" onclick="filterSelection('giyim')">Giyim</button>
        </div>

        <div class="market-grid">
            
            <div class="product-card filter-item supplement">
                <div class="badge hot">Çok Satan</div>
                <div class="prod-img"><i class="fas fa-prescription-bottle" style="color:#ff6b6b;"></i></div>
                <div class="prod-info">
                    <h3>Whey Protein</h3>
                    <p>Hızlı emilim, kas onarımı için ideal. 24g Saf Protein.</p>
                    <span class="price-tag">899 ₺</span>
                </div>
                <button class="btn-buy" onclick="addToCart('Whey Protein')"><i class="fas fa-cart-plus"></i> Sepete Ekle</button>
            </div>

            <div class="product-card filter-item supplement">
                <div class="prod-img"><i class="fas fa-bolt" style="color:#feca57;"></i></div>
                <div class="prod-info">
                    <h3>Kreatin Monohidrat</h3>
                    <p>Saf güç artışı ve patlayıcılık. Günlük 5g kullanım.</p>
                    <span class="price-tag">450 ₺</span>
                </div>
                <button class="btn-buy" onclick="addToCart('Kreatin')"><i class="fas fa-cart-plus"></i> Sepete Ekle</button>
            </div>

            <div class="product-card filter-item ekipman">
                <div class="badge sale">İNDİRİM</div>
                <div class="prod-img"><i class="fas fa-dumbbell" style="color:#54a0ff;"></i></div>
                <div class="prod-info">
                    <h3>Ayarlanabilir Dambıl</h3>
                    <p>Ev antrenmanları için 2.5kg - 20kg arası ayarlanabilir set.</p>
                    <span class="price-tag">2.499 ₺</span>
                </div>
                <button class="btn-buy" onclick="addToCart('Dambıl Seti')"><i class="fas fa-cart-plus"></i> Sepete Ekle</button>
            </div>

            <div class="product-card filter-item supplement">
                <div class="prod-img"><i class="fas fa-capsules" style="color:#1dd1a1;"></i></div>
                <div class="prod-info">
                    <h3>BCAA + Glutamine</h3>
                    <p>Antrenman sırası yorgunluk önleyici ve toparlayıcı.</p>
                    <span class="price-tag">550 ₺</span>
                </div>
                <button class="btn-buy" onclick="addToCart('BCAA')"><i class="fas fa-cart-plus"></i> Sepete Ekle</button>
            </div>

            <div class="product-card filter-item giyim">
                <div class="badge new">YENİ</div>
                <div class="prod-img"><i class="fas fa-tshirt" style="color:#c8d6e5;"></i></div>
                <div class="prod-info">
                    <h3>Pro Athlete T-Shirt</h3>
                    <p>Ter tutmayan özel kumaş, esnek ve fit kesim yapı.</p>
                    <span class="price-tag">299 ₺</span>
                </div>
                <button class="btn-buy" onclick="addToCart('T-Shirt')"><i class="fas fa-cart-plus"></i> Sepete Ekle</button>
            </div>

            <div class="product-card filter-item supplement">
                <div class="prod-img"><i class="fas fa-fire" style="color:#ff9f43;"></i></div>
                <div class="prod-info">
                    <h3>L-Carnitine (Sıvı)</h3>
                    <p>Kardiyo öncesi termojenik yağ yakıcı destek.</p>
                    <span class="price-tag">399 ₺</span>
                </div>
                <button class="btn-buy" onclick="addToCart('L-Carnitine')"><i class="fas fa-cart-plus"></i> Sepete Ekle</button>
            </div>

        </div>
    </div>

    <div id="toast"><i class="fas fa-check-circle"></i> Ürün başarıyla sepete eklendi!</div>

    <script>
        let count = 0;
        let cartItems = [];

        function addToCart(productName) {
            // Sepet sayısını artır
            count++;
            cartItems.push(productName);
            document.getElementById('cart-count').innerText = count;
            
            // Toast Bildirimi Göster
            var x = document.getElementById("toast");
            x.className = "show";
            setTimeout(function(){ x.className = x.className.replace("show", ""); }, 3000);
        }

        function showCart() {
            if(count > 0) {
                alert('Sepet Özeti:\n' + cartItems.join('\n') + '\n\nÖdeme sayfasına yönlendiriliyorsunuz (Demo)...');
            } else {
                alert('Sepetiniz boş.');
            }
        }

        // Filtreleme Fonksiyonu
        function filterSelection(category) {
            var x, i;
            x = document.getElementsByClassName("filter-item");
            if (category == "all") category = "";
            for (i = 0; i < x.length; i++) {
                w3RemoveClass(x[i], "show");
                if (x[i].className.indexOf(category) > -1) w3AddClass(x[i], "show");
                
                // Basit gizleme/gösterme (Animation için)
                if (category == "" || x[i].classList.contains(category)) {
                    x[i].style.display = "flex";
                } else {
                    x[i].style.display = "none";
                }
            }
            
            // Buton aktiflik durumu
            var btnContainer = document.querySelector(".filter-container");
            var btns = btnContainer.getElementsByClassName("filter-btn");
            for (var i = 0; i < btns.length; i++) {
                btns[i].classList.remove("active");
            }
            // Tıklanan butona active ver (Basit yol: event target)
            event.currentTarget.classList.add("active");
        }

        // Helper Class Functions
        function w3AddClass(element, name) {
            var i, arr1, arr2;
            arr1 = element.className.split(" ");
            arr2 = name.split(" ");
            for (i = 0; i < arr2.length; i++) {
                if (arr1.indexOf(arr2[i]) == -1) {element.className += " " + arr2[i];}
            }
        }

        function w3RemoveClass(element, name) {
            var i, arr1, arr2;
            arr1 = element.className.split(" ");
            arr2 = name.split(" ");
            for (i = 0; i < arr2.length; i++) {
                while (arr1.indexOf(arr2[i]) > -1) {
                    arr1.splice(arr1.indexOf(arr2[i]), 1);     
                }
            }
            element.className = arr1.join(" ");
        }
    </script>
</body>
</html>