<?php
// Oturumu başlatıyoruz (Bu kod sayfanın EN ÜSTÜNDE olmalıdır)
session_start();
require_once 'baglan.php';

$mesaj = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $eposta = $_POST['eposta'];
    $sifre = $_POST['sifre'];

    // Veritabanından bu e-postaya sahip kullanıcıyı arıyoruz
    $sorgu = $db->prepare("SELECT * FROM kullanicilar WHERE eposta = ?");
    $sorgu->execute([$eposta]);
    $kullanici = $sorgu->fetch(PDO::FETCH_ASSOC);

    // Kullanıcı bulunduysa ve şifresi eşleşiyorsa
    // password_verify() fonksiyonu, girilen düz şifre ile veritabanındaki karmaşık (hash) şifreyi karşılaştırır
    if ($kullanici && password_verify($sifre, $kullanici['sifre'])) {
        
        // Giriş başarılı! Kullanıcı bilgilerini 'Hafızaya' (Session) kaydediyoruz
        $_SESSION['kullanici_id'] = $kullanici['id'];
        $_SESSION['kullanici_adi'] = $kullanici['kullanici_adi'];
        $_SESSION['rutbe'] = $kullanici['rutbe'];

        // Ana sayfaya yönlendiriyoruz
        header("Location: index.php");
        exit;
    } else {
        $mesaj = "<div style='background-color: #641e16; color: #F44336; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center;'>Hatalı e-posta veya şifre!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap - Puanix</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-kapsayici { max-width: 400px; margin: 60px auto; background-color: #222222; padding: 40px; border-radius: 12px; border-top: 5px solid #F5C518; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        .form-elemani { width: 100%; background-color: #1A1A1D; color: #F4F4F8; border: 1px solid #444; padding: 14px; border-radius: 6px; margin-bottom: 20px; box-sizing: border-box; font-size: 16px; }
        .form-elemani:focus { outline: none; border-color: #F5C518; }
    </style>
</head>
<body>

    <header>
        <h1><a href="index.php" style="color: #F5C518; text-decoration: none;">PUANIX</a></h1>
        <p><a href="kayit.php" style="color: #A0A0A0; text-decoration: none;">Hesabın yok mu? Kayıt Ol</a></p>
    </header>

    <div class="container">
        <div class="form-kapsayici">
            <h2 style="text-align: center; color: #F4F4F8; margin-top: 0;">Giriş Yap</h2>
            
            <?php echo $mesaj; ?>
            
            <form method="POST" action="">
                <input type="email" name="eposta" class="form-elemani" placeholder="E-Posta Adresi" required>
                <input type="password" name="sifre" class="form-elemani" placeholder="Şifre" required>
                
                <button type="submit" class="btn-sari" style="width: 100%; font-size: 16px; padding: 12px;">Giriş Yap</button>
            </form>
        </div>
    </div>

</body>
</html>