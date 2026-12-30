<?php
session_start();
require_once 'baglan.php';

if (!isset($_GET['id'])) {
    header("Location: filmler.php");
    exit;
}

$film_id = $_GET['id'];

// RÜTBE GÜNCELLEME FONKSİYONU 
function rutbeGuncelle($db, $uye_id) {
    $sorgu = $db->prepare("SELECT puan FROM kullanicilar WHERE id = ?");
    $sorgu->execute([$uye_id]);
    $kullanici = $sorgu->fetch(PDO::FETCH_ASSOC);
    
    if ($kullanici) {
        $puan = $kullanici['puan'];
        $yeni_rutbe = 'İzleyici';
        if ($puan >= 1500) $yeni_rutbe = 'Puanix Duayeni';
        elseif ($puan >= 500) $yeni_rutbe = 'Eleştirmen';
        elseif ($puan >= 100) $yeni_rutbe = 'Yazar';

        $db->prepare("UPDATE kullanicilar SET rutbe = ? WHERE id = ? AND rutbe != 'Admin'")->execute([$yeni_rutbe, $uye_id]);
        
        if(isset($_SESSION['kullanici_id']) && $_SESSION['kullanici_id'] == $uye_id && $_SESSION['rutbe'] != 'Admin') {
            $_SESSION['rutbe'] = $yeni_rutbe;
        }
    }
}

//  YENİ YORUM YAPMA (+10 PUAN) 
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['yorum_yap'])) {
    if (isset($_SESSION['kullanici_id'])) {
        $yorum_metni = trim($_POST['yorum_metni']);
        $film_puani = $_POST['film_puani'];
        $spoiler_mi = isset($_POST['spoiler_mi']) ? 1 : 0;
        $kullanici_id = $_SESSION['kullanici_id'];
        
        $db->prepare("INSERT INTO yorumlar (film_id, kullanici_id, yorum_metni, film_puani, spoiler_mi) VALUES (?, ?, ?, ?, ?)")->execute([$film_id, $kullanici_id, $yorum_metni, $film_puani, $spoiler_mi]);
        
        $db->prepare("UPDATE kullanicilar SET puan = puan + 10 WHERE id = ?")->execute([$kullanici_id]);
        rutbeGuncelle($db, $kullanici_id);
        
        header("Location: film_detay.php?id=" . $film_id);
        exit;
    }
}

// YORUM BEĞEN / BEĞENİYİ KALDIR İŞLEMİ
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['begen_toggle'])) {
    if (isset($_SESSION['kullanici_id'])) {
        $yorum_id = $_POST['yorum_id'];
        $yorum_sahibi_id = $_POST['yorum_sahibi_id'];
        $kullanici_id = $_SESSION['kullanici_id'];
        
        // Bu kullanıcı bu yorumu daha önce beğenmiş mi kontrol et
        $kontrolSorgu = $db->prepare("SELECT id FROM yorum_begenileri WHERE kullanici_id = ? AND yorum_id = ?");
        $kontrolSorgu->execute([$kullanici_id, $yorum_id]);
        
        if ($kontrolSorgu->rowCount() > 0) {
            // BEĞENİYİ KALDIR (Geri al)
            $db->prepare("DELETE FROM yorum_begenileri WHERE kullanici_id = ? AND yorum_id = ?")->execute([$kullanici_id, $yorum_id]);
            $db->prepare("UPDATE yorumlar SET yorum_begeni_sayisi = GREATEST(yorum_begeni_sayisi - 1, 0) WHERE id = ?")->execute([$yorum_id]);
            $db->prepare("UPDATE kullanicilar SET puan = GREATEST(puan - 5, 0) WHERE id = ?")->execute([$yorum_sahibi_id]);
        } else {
            // BEĞEN (+5 Puan)
            $db->prepare("INSERT INTO yorum_begenileri (kullanici_id, yorum_id) VALUES (?, ?)")->execute([$kullanici_id, $yorum_id]);
            $db->prepare("UPDATE yorumlar SET yorum_begeni_sayisi = yorum_begeni_sayisi + 1 WHERE id = ?")->execute([$yorum_id]);
            $db->prepare("UPDATE kullanicilar SET puan = puan + 5 WHERE id = ?")->execute([$yorum_sahibi_id]);
        }
        
        rutbeGuncelle($db, $yorum_sahibi_id);
        header("Location: film_detay.php?id=" . $film_id);
        exit;
    }
}

//  YORUM SİLME İŞLEMİ 
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['yorum_sil'])) {
    if (isset($_SESSION['kullanici_id'])) {
        $silinecek_yorum_id = $_POST['silinecek_yorum_id'];
        $yorumun_sahibi = $_POST['silinecek_yorum_sahibi']; 
        
        if ($_SESSION['rutbe'] == 'Admin') {
            $db->prepare("DELETE FROM yorumlar WHERE id = ?")->execute([$silinecek_yorum_id]);
            // Yorum silinince ona ait beğenileri de temizle
            $db->prepare("DELETE FROM yorum_begenileri WHERE yorum_id = ?")->execute([$silinecek_yorum_id]);
            $db->prepare("UPDATE kullanicilar SET puan = GREATEST(puan - 10, 0) WHERE id = ?")->execute([$yorumun_sahibi]); 
            rutbeGuncelle($db, $yorumun_sahibi);
        } else {
            $sil = $db->prepare("DELETE FROM yorumlar WHERE id = ? AND kullanici_id = ?");
            if ($sil->execute([$silinecek_yorum_id, $_SESSION['kullanici_id']])) {
                $db->prepare("DELETE FROM yorum_begenileri WHERE yorum_id = ?")->execute([$silinecek_yorum_id]);
                $db->prepare("UPDATE kullanicilar SET puan = GREATEST(puan - 10, 0) WHERE id = ?")->execute([$_SESSION['kullanici_id']]);
                rutbeGuncelle($db, $_SESSION['kullanici_id']);
            }
        }
        
        header("Location: film_detay.php?id=" . $film_id);
        exit;
    }
}

//  FİLM DETAYLARI ÇEKME 
$filmSorgu = $db->prepare("SELECT filmler.*, COALESCE(AVG(yorumlar.film_puani), 0) as ortalama_puan, COUNT(yorumlar.id) as yorum_sayisi FROM filmler LEFT JOIN yorumlar ON filmler.id = yorumlar.film_id WHERE filmler.id = ? GROUP BY filmler.id");
$filmSorgu->execute([$film_id]);
$film = $filmSorgu->fetch(PDO::FETCH_ASSOC);

if (!$film) { header("Location: filmler.php"); exit; }

//  YORUMLARI ÇEKME 
$yorumlarSorgu = $db->prepare("SELECT yorumlar.*, kullanicilar.kullanici_adi, kullanicilar.rutbe FROM yorumlar INNER JOIN kullanicilar ON yorumlar.kullanici_id = kullanicilar.id WHERE yorumlar.film_id = ? ORDER BY yorumlar.tarih DESC");
$yorumlarSorgu->execute([$film_id]);
$yorumlar = $yorumlarSorgu->fetchAll(PDO::FETCH_ASSOC);

// O anki kullanıcının BEĞENDİĞİ yorumların ID'lerini diziye al (Buton rengini belirlemek için)
$kullanici_begenileri = [];
if (isset($_SESSION['kullanici_id'])) {
    $begenilerSorgu = $db->prepare("SELECT yorum_id FROM yorum_begenileri WHERE kullanici_id = ?");
    $begenilerSorgu->execute([$_SESSION['kullanici_id']]);
    $kullanici_begenileri = $begenilerSorgu->fetchAll(PDO::FETCH_COLUMN);
}

$sayfa_basligi = htmlspecialchars($film['film_adi']) . " - Puanix";
include 'header.php';
?>

    <style>
        .detay-kapsayici { display: flex; gap: 30px; background-color: #1A1A1D; padding: 30px; border-radius: 12px; margin-bottom: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); margin-top: 30px; }
        .detay-afis { width: 300px; flex-shrink: 0; }
        .detay-afis img { width: 100%; border-radius: 8px; border: 2px solid #F5C518; }
        .detay-icerik { flex: 1; }
        .detay-icerik h2 { font-size: 36px; color: #F5C518; margin-top: 0; margin-bottom: 10px; }
        .detay-ozet { font-size: 16px; line-height: 1.6; color: #ccc; margin-bottom: 20px; }
        .puan-dev { display: inline-block; background-color: #222; padding: 15px 25px; border-radius: 8px; border: 1px solid #444; text-align: center; margin-bottom: 20px;}
        
        .yorum-kutusu { background-color: #1A1A1D; padding: 25px; border-radius: 8px; margin-bottom: 20px; border-left: 5px solid #F5C518; box-shadow: 0 4px 10px rgba(0,0,0,0.3); }
        .yorum-ust { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; border-bottom: 1px solid rgba(245, 197, 24, 0.15); padding-bottom: 15px; }
        .yorum-yapan { font-weight: bold; color: #F5C518; font-size: 18px; letter-spacing: 0.5px; }
        .yorum-metni { color: #E0E0E0; line-height: 1.7; font-size: 15px; }
        
        .spoiler-kutu { border: 1px solid #F44336; padding: 15px; border-radius: 5px; background-color: rgba(244, 67, 54, 0.05); cursor: pointer; text-align: center; }
        .spoiler-icerik { display: none; margin-top: 15px; color: #ccc; text-align: left; border-top: 1px dashed #F44336; padding-top: 15px; }
        
        .yorum-form { background-color: #1A1A1D; padding: 25px; border-radius: 12px; margin-bottom: 40px; border-top: 4px solid #F5C518; }
        .form-kontrol { width: 100%; background-color: #111; color: #F4F4F8; border: 1px solid #444; padding: 12px; border-radius: 6px; margin-bottom: 15px; font-family: inherit; }
        .form-kontrol:focus { outline: none; border-color: #F5C518; }
        
        .btn-kucuk { padding: 8px 15px; border: none; border-radius: 6px; cursor: pointer; font-size: 13px; font-weight: bold; transition: all 0.2s; }
        .btn-kirmizi { background-color: #F44336; color: white; }
        .btn-kirmizi:hover { background-color: #D32F2F; transform: translateY(-2px); }
        .btn-kendi-sil { background-color: transparent; color: #F44336; border: 1px solid #F44336; }
        .btn-kendi-sil:hover { background-color: rgba(244, 67, 54, 0.1); transform: translateY(-2px); }
        .btn-begen { background-color: transparent; border: 1px solid #4CAF50; color: #4CAF50; display: flex; align-items: center; gap: 5px;}
        .btn-begen:hover { background-color: rgba(76, 175, 80, 0.1); }
        .btn-begen-kaldir { border-color: #F44336; color: #F44336; }
        .btn-begen-kaldir:hover { background-color: rgba(244, 67, 54, 0.1); }

       
    </style>

    <div class="container sayfa-duzeni" style="display: block;">
        
        <div class="detay-kapsayici">
            <div class="detay-afis"><img src="img/<?php echo htmlspecialchars($film['afis_gorsel']); ?>" alt="Afiş"></div>
            <div class="detay-icerik">
                <h2><?php echo htmlspecialchars($film['film_adi']); ?></h2>
                <div style="color: #A0A0A0; margin-bottom: 20px; font-size: 15px;">
                    <strong>Tür:</strong> <?php echo htmlspecialchars($film['tur']); ?> <br>
                    <strong style="margin-top: 5px; display: inline-block;">Oyuncular:</strong> <?php echo htmlspecialchars($film['oyuncular']); ?>
                </div>
                <div class="puan-dev">
                    <div style="font-size: 14px; color: #A0A0A0; margin-bottom: 5px;">Puanix Ortalaması</div>
                    <div style="font-size: 32px; color: #F5C518; font-weight: bold;">⭐ <?php echo number_format($film['ortalama_puan'], 1); ?> <span style="font-size: 18px; color: #666;">/ 10</span></div>
                    <div style="font-size: 13px; color: #666; margin-top: 5px;">(<?php echo $film['yorum_sayisi']; ?> Değerlendirme)</div>
                </div>
                <div class="detay-ozet"><h3 style="color: #F4F4F8; margin-top: 0;">Özet</h3><?php echo nl2br(htmlspecialchars($film['ozet'])); ?></div>
            </div>
        </div>

        <?php if(isset($_SESSION['kullanici_id'])) { ?>
            <div class="yorum-form">
                <h3 style="margin-top: 0; color: #F5C518; border-bottom: 1px solid rgba(245, 197, 24, 0.2); padding-bottom: 10px; margin-bottom: 20px;">Kendi Değerlendirmeni Ekle (+10 Puan)</h3>
                <form method="POST" action="">
                    <div style="display: flex; gap: 15px; margin-bottom: 15px; flex-wrap: wrap;">
                        <div style="flex: 1; min-width: 200px;">
                            <label style="display: block; margin-bottom: 5px; color: #A0A0A0; font-weight: bold;">Puanınız (1-10)</label>
                            <input type="number" name="film_puani" class="form-kontrol" min="1" max="10" required style="margin-bottom: 0;">
                        </div>
                        <div style="display: flex; align-items: center; padding-top: 20px;">
                            <label style="color: #F44336; font-weight: bold; cursor: pointer; background-color: rgba(244, 67, 54, 0.1); padding: 10px 15px; border-radius: 6px; border: 1px solid #F44336;">
                                <input type="checkbox" name="spoiler_mi" value="1" style="margin-right: 5px;"> 🚨 Yorumum Spoiler İçeriyor
                            </label>
                        </div>
                    </div>
                    <textarea name="yorum_metni" class="form-kontrol" rows="4" placeholder="Film hakkında ne düşünüyorsunuz?" required></textarea>
                    <button type="submit" name="yorum_yap" class="btn-sari" style="width: 200px;">Yorumu Gönder</button>
                </form>
            </div>
        <?php } else { ?>
            <div style="background-color: #1A1A1D; padding: 30px; text-align: center; border-radius: 8px; margin-bottom: 40px; border-left: 4px solid #F5C518;">
                <p style="color: #A0A0A0; margin: 0 0 15px 0; font-size: 16px;">Bu filme yorum yapmak ve puan kazanmak için Puanix topluluğuna katılın.</p>
                <a href="giris.php" class="btn-sari" style="display: inline-block; width: auto;">Giriş Yap</a>
            </div>
        <?php } ?>

        <h3 style="color: #F4F4F8; border-bottom: 2px solid #F5C518; padding-bottom: 10px; margin-bottom: 20px; display: inline-block;">İzleyici Yorumları (<?php echo count($yorumlar); ?>)</h3>
        
        <?php 
        if(count($yorumlar) > 0) {
            foreach($yorumlar as $yorum) {
        ?>
            <div class="yorum-kutusu">
                <div class="yorum-ust">
                    <div>
                        <span class="yorum-yapan"><?php echo htmlspecialchars($yorum['kullanici_adi']); ?></span>
                        <span style="background-color: #222; padding: 3px 8px; border-radius: 4px; border: 1px solid #444; margin-left: 8px; font-size: 12px; color: #F5C518;">
                            <?php echo rutbeIkon($yorum['rutbe']); ?>
                        </span>
                    </div>
                    <div style="color: #A0A0A0; font-size: 13px;">
                        <span style="background-color: #F5C518; color: #14181C; padding: 2px 6px; border-radius: 4px; font-weight: bold; margin-right: 5px;">⭐ <?php echo $yorum['film_puani']; ?>/10</span> 
                        • <?php echo date('d.m.Y H:i', strtotime($yorum['tarih'])); ?>
                    </div>
                </div>
                
                <?php if($yorum['spoiler_mi'] == 1) { ?>
                    <div class="spoiler-kutu" onclick="this.querySelector('.spoiler-icerik').style.display = 'block'; this.querySelector('.spoiler-uyari').style.display = 'none';">
                        <div class="spoiler-uyari"><strong style="color: #F44336; font-size: 15px;">🚨 BU YORUM SÜRPRİZBOZAN (SPOILER) İÇERİR!</strong><br><span style="font-size: 13px; color: #A0A0A0;">Okumak için tıklayın</span></div>
                        <div class="spoiler-icerik"><?php echo nl2br(htmlspecialchars($yorum['yorum_metni'])); ?></div>
                    </div>
                <?php } else { ?>
                    <div class="yorum-metni"><?php echo nl2br(htmlspecialchars($yorum['yorum_metni'])); ?></div>
                <?php } ?>

                <div style="margin-top: 20px; border-top: 1px dashed rgba(245, 197, 24, 0.2); padding-top: 15px; display: flex; justify-content: space-between; align-items: center;">
                    
                    <!-- BEĞEN / BEĞENİYİ KALDIR KISMI -->
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <span style="color: #4CAF50; font-weight: bold; font-size: 14px; background-color: rgba(76, 175, 80, 0.1); padding: 6px 12px; border-radius: 6px;">👍 <?php echo $yorum['yorum_begeni_sayisi']; ?></span>
                        
                        <?php 
                        if(isset($_SESSION['kullanici_id']) && $_SESSION['kullanici_id'] != $yorum['kullanici_id']) { 
                            $begenildi_mi = in_array($yorum['id'], $kullanici_begenileri);
                        ?>
                            <form method="POST" action="" style="margin: 0;">
                                <input type="hidden" name="yorum_id" value="<?php echo $yorum['id']; ?>">
                                <input type="hidden" name="yorum_sahibi_id" value="<?php echo $yorum['kullanici_id']; ?>">
                                <button type="submit" name="begen_toggle" class="btn-kucuk btn-begen <?php echo $begenildi_mi ? 'btn-begen-kaldir' : ''; ?>">
                                    <?php echo $begenildi_mi ? '👎 Beğeniyi Kaldır' : '👍 Beğen (+5 Puan)'; ?>
                                </button>
                            </form>
                        <?php } ?>
                    </div>

                    <div>
                        <?php if(isset($_SESSION['kullanici_id'])) { 
                            if($_SESSION['rutbe'] == 'Admin') { ?>
                                <form method="POST" action="" style="margin: 0;">
                                    <input type="hidden" name="silinecek_yorum_id" value="<?php echo $yorum['id']; ?>">
                                    <input type="hidden" name="silinecek_yorum_sahibi" value="<?php echo $yorum['kullanici_id']; ?>">
                                    <button type="submit" name="yorum_sil" class="btn-kucuk btn-kirmizi" onclick="return confirm('Yetkili İşlemi: Yorumu silmek kişinin 10 puanının düşmesine sebep olur. Emin misiniz?');">🛡️ Admin: Sil</button>
                                </form>
                        <?php } elseif ($_SESSION['kullanici_id'] == $yorum['kullanici_id']) { ?>
                                <form method="POST" action="" style="margin: 0;">
                                    <input type="hidden" name="silinecek_yorum_id" value="<?php echo $yorum['id']; ?>">
                                    <input type="hidden" name="silinecek_yorum_sahibi" value="<?php echo $yorum['kullanici_id']; ?>">
                                    <button type="submit" name="yorum_sil" class="btn-kucuk btn-kendi-sil" onclick="return confirm('Yorumunuzu silmek sizden 10 puan düşürür. Emin misiniz?');">🗑️ Yorumumu Sil</button>
                                </form>
                        <?php } } ?>
                    </div>

                </div>

            </div>
        <?php } } else { echo "<div style='background-color: #1A1A1D; padding: 30px; text-align: center; border-radius: 8px; color: #A0A0A0; border-left: 4px solid #F5C518;'>Bu filme henüz yorum yapılmamış. İlk değerlendirmeyi sen yap!</div>"; } ?>

    </div>

<?php include 'footer.php'; ?>