<?php
require_once 'baglan.php';

$mesaj = ""; // Ekranda göstereceğimiz uyarı mesajlarını tutacak değişken

// Form gönderildiğinde çalışacak kısım
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kullanici_adi = $_POST['kullanici_adi'];
    $eposta = $_POST['eposta'];
    $sifre = $_POST['sifre'];

    // GÜVENLİK: Şifreyi asla düz metin (123456 vb.) olarak veritabanına kaydetmeyiz.
    // password_hash() fonksiyonu şifreyi geri döndürülemez karmaşık bir metne dönüştürür.
    $sifre_hash = password_hash($sifre, PASSWORD_DEFAULT);

    // Kullanıcıyı veritabanına ekleme sorgusu
    $ekle = $db->prepare("INSERT INTO kullanicilar (kullanici_adi, eposta, sifre) VALUES (?, ?, ?)");
    $basari = $ekle->execute([$kullanici_adi, $eposta, $sifre_hash]);

    if ($basari) {
        $mesaj = "<div style='background-color: #1b4332; color: #4CAF50; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center;'>Kayıt Başarılı! Artık giriş yapabilirsiniz.</div>";
    } else {
        $mesaj = "<div style='background-color: #641e16; color: #F44336; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center;'>Kayıt sırasında bir hata oluştu!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kayıt Ol - Puanix</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Sadece kayıt formuna özel kutu tasarımı */
        .form-kapsayici {
            max-width: 400px;
            margin: 60px auto;
            background-color: #222222;
            padding: 40px;
            border-radius: 12px;
            border-top: 5px solid #F5C518;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        .form-elemani {
            width: 100%;
            background-color: #1A1A1D;
            color: #F4F4F8;
            border: 1px solid #444;
            padding: 14px;
            border-radius: 6px;
            margin-bottom: 20px;
            box-sizing: border-box;
            font-size: 16px;
        }
        .form-elemani:focus {
            outline: none;
            border-color: #F5C518;
        }
    </style>
</head>
<body>

    <header>
        <h1><a href="index.php" style="color: #F5C518; text-decoration: none;">PUANIX</a></h1>
        <p><a href="index.php" style="color: #A0A0A0; text-decoration: none;">Ana Sayfa</a></p>
    </header>

    <div class="container">
        <div class="form-kapsayici">
            <h2 style="text-align: center; color: #F4F4F8; margin-top: 0;">Aramıza Katıl</h2>
            <p style="text-align: center; color: #A0A0A0; margin-bottom: 30px;">Eleştirmen rütbesine giden yolculuğun burada başlıyor.</p>
            
            <!-- Başarı veya hata mesajı burada görünecek -->
            <?php echo $mesaj; ?>
            
            <form method="POST" action="">
                <input type="text" name="kullanici_adi" class="form-elemani" placeholder="Kullanıcı Adı" required>
                <input type="email" name="eposta" class="form-elemani" placeholder="E-Posta Adresi" required>
                <input type="password" name="sifre" class="form-elemani" placeholder="Şifre Oluştur" required>
                
                <button type="submit" class="btn-sari" style="width: 100%; font-size: 16px; padding: 12px;">Kayıt Ol</button>
            </form>
        </div>
    </div>

</body>
</html>