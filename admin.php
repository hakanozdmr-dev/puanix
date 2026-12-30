<?php
session_start();
require_once 'baglan.php';

// GÜVENLİK KONTROLÜ: Giriş yapılmamışsa veya rütbe 'Admin' değilse ana sayfaya gönderme
if (!isset($_SESSION['kullanici_id']) || $_SESSION['rutbe'] != 'Admin') {
    header("Location: index.php");
    exit;
}

$mesaj = "";

// YENİ FİLM EKLEME İŞLEMİ
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['film_ekle'])) {
    $film_adi = $_POST['film_adi'];
    $tur = $_POST['tur'];
    $oyuncular = $_POST['oyuncular'];
    $afis_gorsel = $_POST['afis_gorsel'];
    $ozet = $_POST['ozet'];

    $ekle = $db->prepare("INSERT INTO filmler (film_adi, ozet, tur, oyuncular, afis_gorsel) VALUES (?, ?, ?, ?, ?)");
    if ($ekle->execute([$film_adi, $ozet, $tur, $oyuncular, $afis_gorsel])) {
        $mesaj = "<div style='background-color: #1b4332; color: #4CAF50; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center;'>Film başarıyla eklendi!</div>";
    }
}

// FİLM SİLME İŞLEMİ
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['film_sil'])) {
    $silinecek_film_id = $_POST['silinecek_film_id'];
    
    // Önce bu filme ait tüm yorumları siliyoruz (Veritabanında yetim veri kalmaması için)
    $db->prepare("DELETE FROM yorumlar WHERE film_id = ?")->execute([$silinecek_film_id]);
    
    // Sonra filmin kendisini siliyoruz
    if ($db->prepare("DELETE FROM filmler WHERE id = ?")->execute([$silinecek_film_id])) {
        $mesaj = "<div style='background-color: #1b4332; color: #4CAF50; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center;'>Film ve ona ait tüm yorumlar silindi!</div>";
    }
}

// YORUM SİLME İŞLEMİ (ADMİN YETKİSİYLE)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['yorum_sil'])) {
    $silinecek_yorum_id = $_POST['silinecek_yorum_id'];
    
    if ($db->prepare("DELETE FROM yorumlar WHERE id = ?")->execute([$silinecek_yorum_id])) {
        $mesaj = "<div style='background-color: #1b4332; color: #4CAF50; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center;'>Kullanıcı yorumu sistemden kaldırıldı!</div>";
    }
}
// İLETİŞİM MESAJI SİLME İŞLEMİ
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['mesaj_sil'])) {
    $silinecek_mesaj_id = $_POST['silinecek_mesaj_id'];
    if ($db->prepare("DELETE FROM iletisim_mesajlari WHERE id = ?")->execute([$silinecek_mesaj_id])) {
        $mesaj = "<div style='background-color: #1b4332; color: #4CAF50; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center;'>Gelen kutusundaki mesaj silindi!</div>";
    }
}

// MESAJLARI VERİTABANINDAN ÇEKME (Bunu diğer $tumFilmler çekme kodlarının yanına ekle)
$gelenMesajlar = $db->query("SELECT * FROM iletisim_mesajlari ORDER BY tarih DESC")->fetchAll(PDO::FETCH_ASSOC);

// SİSTEMDEKİ VERİLERİ ÇEKME (Listelemek için)
$tumFilmler = $db->query("SELECT id, film_adi, eklenme_tarihi FROM filmler ORDER BY eklenme_tarihi DESC")->fetchAll(PDO::FETCH_ASSOC);

// Yorumları çekerken kimin, hangi filme yaptığını da "INNER JOIN" ile alıyoruz
$tumYorumlar = $db->query("
    SELECT yorumlar.id, yorumlar.yorum_metni, yorumlar.tarih, kullanicilar.kullanici_adi, filmler.film_adi 
    FROM yorumlar 
    INNER JOIN kullanicilar ON yorumlar.kullanici_id = kullanicilar.id 
    INNER JOIN filmler ON yorumlar.film_id = filmler.id 
    ORDER BY yorumlar.tarih DESC 
    LIMIT 50
")->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Paneli - Puanix</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-top: 30px; }
        .admin-kutu { background-color: #222; padding: 25px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        .kutu-kirmizi { border-top: 5px solid #F44336; }
        .kutu-sari { border-top: 5px solid #F5C518; }
        .kutu-mavi { border-top: 5px solid #2196F3; }
        
        /* Form Elemanları */
        .form-elemani { width: 100%; background-color: #1A1A1D; color: #F4F4F8; border: 1px solid #444; padding: 12px; border-radius: 6px; margin-bottom: 15px; box-sizing: border-box; font-family: inherit; }
        .form-elemani:focus { outline: none; border-color: #F44336; }
        .btn-kirmizi-buyuk { background-color: #F44336; color: white; border: none; padding: 12px 20px; font-weight: bold; border-radius: 8px; cursor: pointer; width: 100%; transition: all 0.3s; font-size: 16px; }
        .btn-kirmizi-buyuk:hover { background-color: #D32F2F; transform: translateY(-2px); }
        
        /* Liste Elemanları */
        .liste-satir { display: flex; justify-content: space-between; align-items: center; background-color: #1A1A1D; padding: 12px 15px; margin-bottom: 10px; border-radius: 6px; border-left: 3px solid #444; }
        .liste-satir:hover { border-left-color: #F44336; }
        .liste-icerik { flex: 1; padding-right: 15px; }
        .liste-baslik { font-weight: bold; color: #F4F4F8; margin-bottom: 5px; font-size: 15px; }
        .liste-detay { font-size: 12px; color: #A0A0A0; }
        .btn-sil { background-color: #F44336; color: white; border: none; padding: 6px 10px; border-radius: 4px; cursor: pointer; font-weight: bold; font-size: 12px; }
        .btn-sil:hover { background-color: #D32F2F; }
        
        
    </style>
</head>
<body>

    <header>
        <h1><a href="index.php" style="color: #F5C518; text-decoration: none;">PUANIX</a></h1>
        <div class="kullanici-menusu">
            <span style="color: #F4F4F8; margin-right: 15px;">
                Yetkili: <a href="profil.php" style="color: #F44336; text-decoration: none; font-weight: bold;"><?php echo $_SESSION['kullanici_adi']; ?></a>
            </span>
            <a href="cikis.php" style="color: #A0A0A0; text-decoration: none;">Çıkış Yap</a>
        </div>
    </header>

    <div class="container">
        <h2 style="text-align: center; color: #F4F4F8; margin-bottom: 5px;">🛡️ Yönetim Merkezi</h2>
        <p style="text-align: center; color: #A0A0A0;">Tüm sistem buradan kontrol edilmektedir.</p>
        
        <?php echo $mesaj; ?>

        <!-- Üst Kısım: Tam Genişlikte Film Ekleme Formu -->
        <div class="admin-kutu kutu-kirmizi" style="margin-top: 20px;">
            <h3 style="color: #F44336; margin-top: 0;">Yeni Film Ekle</h3>
            <form method="POST" action="" style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div style="grid-column: 1 / -1;">
                    <input type="text" name="film_adi" class="form-elemani" placeholder="Film Adı" required style="margin-bottom: 0;">
                </div>
                <input type="text" name="tur" class="form-elemani" placeholder="Kategori / Tür" required style="margin-bottom: 0;">
                <input type="text" name="oyuncular" class="form-elemani" placeholder="Oyuncular" required style="margin-bottom: 0;">
                <div style="grid-column: 1 / -1;">
                    <input type="text" name="afis_gorsel" class="form-elemani" placeholder="Afiş Görseli (örn: afis.jpg)" required style="margin-bottom: 0;">
                </div>
                <div style="grid-column: 1 / -1;">
                    <textarea name="ozet" class="form-elemani" rows="3" placeholder="Filmin Özeti..." required style="margin-bottom: 0;"></textarea>
                </div>
                <div style="grid-column: 1 / -1;">
                    <button type="submit" name="film_ekle" class="btn-kirmizi-buyuk">Sisteme Ekle</button>
                </div>
            </form>
        </div>

        <!-- Alt Kısım: Filmleri ve Yorumları Yönetme Izgarası -->
        <div class="admin-grid">
            
            <!-- Sol Sütun: Filmleri Yönet -->
            <div class="admin-kutu kutu-sari">
                <h3 style="color: #F5C518; margin-top: 0;">Sistemdeki Filmler</h3>
                
                <div style="max-height: 400px; overflow-y: auto; padding-right: 5px;">
                    <?php foreach ($tumFilmler as $film) { ?>
                        <div class="liste-satir">
                            <div class="liste-icerik">
                                <div class="liste-baslik"><?php echo htmlspecialchars($film['film_adi']); ?></div>
                                <div class="liste-detay">Eklendi: <?php echo date('d.m.Y', strtotime($film['eklenme_tarihi'])); ?></div>
                            </div>
                            <form method="POST" action="">
                                <input type="hidden" name="silinecek_film_id" value="<?php echo $film['id']; ?>">
                                <button type="submit" name="film_sil" class="btn-sil" onclick="return confirm('DİKKAT! Bu filmi sildiğinizde, ona ait tüm yorumlar da silinecektir. Emin misiniz?');">Sil</button>
                            </form>
                        </div>
                    <?php } ?>
                </div>
            </div>

            <!-- Sağ Sütun: Yorumları Yönet -->
            <div class="admin-kutu kutu-mavi">
                <h3 style="color: #2196F3; margin-top: 0;">Son Kullanıcı Yorumları</h3>
                
                <div style="max-height: 400px; overflow-y: auto; padding-right: 5px;">
                    <?php 
                    if(count($tumYorumlar) > 0) {
                        foreach ($tumYorumlar as $yorum) { 
                    ?>
                            <div class="liste-satir">
                                <div class="liste-icerik">
                                    <div class="liste-baslik" style="color: #2196F3;">@<?php echo htmlspecialchars($yorum['kullanici_adi']); ?> <span style="color: #A0A0A0; font-size: 12px; font-weight: normal;">(<?php echo htmlspecialchars($yorum['film_adi']); ?>)</span></div>
                                    <div style="font-size: 13px; color: #ccc; margin-bottom: 5px;"><?php echo mb_strimwidth(htmlspecialchars($yorum['yorum_metni']), 0, 60, "..."); ?></div>
                                    <div class="liste-detay"><?php echo date('d.m.Y H:i', strtotime($yorum['tarih'])); ?></div>
                                </div>
                                <form method="POST" action="">
                                    <input type="hidden" name="silinecek_yorum_id" value="<?php echo $yorum['id']; ?>">
                                    <button type="submit" name="yorum_sil" class="btn-sil" onclick="return confirm('Bu yorumu sistemden kalıcı olarak silmek istediğinize emin misiniz?');">Sil</button>
                                </form>
                            </div>
                    <?php 
                        } 
                    } else {
                        echo "<p style='color: #A0A0A0; font-size: 14px;'>Sistemde henüz yorum bulunmuyor.</p>";
                    }
                    ?>
                </div>
            </div>

            <!-- Üçüncü Sütun: Gelen Mesajlar (İletişim) -->
            <div class="admin-kutu" style="border-top: 5px solid #9C27B0; margin-top: 30px; grid-column: 1 / -1;">
                <h3 style="color: #9C27B0; margin-top: 0;">Gelen Kutusu (İletişim Formu)</h3>
                
                <div style="max-height: 300px; overflow-y: auto; padding-right: 5px;">
                    <?php 
                    if(count($gelenMesajlar) > 0) {
                        foreach ($gelenMesajlar as $iletisim) { 
                    ?>
                            <div class="liste-satir" style="flex-direction: column; align-items: flex-start; border-left-color: #9C27B0;">
                                <div style="display: flex; justify-content: space-between; width: 100%; margin-bottom: 10px;">
                                    <div>
                                        <div class="liste-baslik" style="color: #9C27B0;"><?php echo htmlspecialchars($iletisim['gonderen_ad']); ?> <span style="font-size: 12px; color: #A0A0A0; font-weight: normal;">(<?php echo htmlspecialchars($iletisim['gonderen_eposta']); ?>)</span></div>
                                        <div class="liste-detay"><?php echo date('d.m.Y H:i', strtotime($iletisim['tarih'])); ?></div>
                                    </div>
                                    <form method="POST" action="">
                                        <input type="hidden" name="silinecek_mesaj_id" value="<?php echo $iletisim['id']; ?>">
                                        <button type="submit" name="mesaj_sil" class="btn-sil" style="background-color: #9C27B0;" onclick="return confirm('Bu mesajı silmek istediğinize emin misiniz?');">Sil</button>
                                    </form>
                                </div>
                                <div style="font-size: 14px; color: #ccc; background-color: #111; padding: 10px; border-radius: 6px; width: 100%; border: 1px solid #333;">
                                    <?php echo nl2br(htmlspecialchars($iletisim['mesaj'])); ?>
                                </div>
                            </div>
                    <?php 
                        } 
                    } else {
                        echo "<p style='color: #A0A0A0; font-size: 14px;'>Gelen kutunuz şu an boş.</p>";
                    }
                    ?>
                </div>
            </div>

        </div> <!-- Grid Sonu -->
    </div>

</body>
</html>