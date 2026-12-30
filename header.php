<?php
// Şu an hangi sayfada olduğumuzu bulur (Örn: index.php, filmler.php)
$aktif_sayfa = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($sayfa_basligi) ? $sayfa_basligi : 'Puanix - Sinemanın Yeni Nabzı'; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <div style="display: flex; align-items: center;">
            <h1><a href="index.php" style="color: #F5C518; text-decoration: none; margin-right: 20px;">PUANIX</a></h1>
            
            <!-- AKILLI NAVİGASYON MENÜSÜ -->
            <nav style="display: flex; gap: 15px; font-weight: bold; font-size: 14px;">
                <!-- Eğer aktif sayfa index.php ise sarı yap, değilse beyaz yap -->
                <a href="index.php" style="color: <?php echo ($aktif_sayfa == 'index.php') ? '#F5C518' : '#F4F4F8'; ?>; text-decoration: none;">Ana Sayfa</a>
                
                <a href="filmler.php" style="color: <?php echo ($aktif_sayfa == 'filmler.php') ? '#F5C518' : '#F4F4F8'; ?>; text-decoration: none;">Filmler</a>
                
                <a href="hakkimizda.php" style="color: <?php echo ($aktif_sayfa == 'hakkimizda.php') ? '#F5C518' : '#F4F4F8'; ?>; text-decoration: none;">Hakkımızda</a>
                
                <!-- SADECE GİRİŞ YAPANLARA GÖRÜNEN "YORUMLARIM" LİNKİ -->
                <?php if(isset($_SESSION['kullanici_id'])) { ?>
                    <a href="profil.php" style="color: <?php echo ($aktif_sayfa == 'profil.php') ? '#F5C518' : '#F4F4F8'; ?>; text-decoration: none;">Yorumlarım</a>
                <?php } ?>
            </nav>
        </div>
        
        <div class="kullanici-menusu">
            <?php if(isset($_SESSION['kullanici_id'])) { ?>
                <?php if($_SESSION['rutbe'] == 'Admin') { ?>
                    <a href="admin.php" style="background-color: #F44336; color: white; padding: 5px 10px; border-radius: 5px; text-decoration: none; font-weight: bold; margin-right: 15px; font-size: 14px;">🛡️ Admin</a>
                <?php } ?>
                <span style="color: #F4F4F8; margin-right: 15px;">
                    <a href="profil.php" style="color: #F5C518; text-decoration: none; font-weight: bold;"><?php echo $_SESSION['kullanici_adi']; ?></a> 
                    <span style="background-color:#222; color:#F5C518; padding: 2px 6px; border-radius: 4px; font-size:12px; font-weight:bold; margin-left:5px; border: 1px solid #444;">
                        <?php echo rutbeIkon($_SESSION['rutbe']); ?>
                    </span>
                </span>
                <a href="cikis.php" style="color: #F44336; text-decoration: none; font-weight: bold;">Çıkış</a>
            <?php } else { ?>
                <a href="giris.php" style="color: #F4F4F8; text-decoration: none; margin-right: 15px;">Giriş Yap</a>
                <a href="kayit.php" style="color: #F5C518; text-decoration: none; font-weight: bold;">Kayıt Ol</a>
            <?php } ?>
        </div>
    </header>