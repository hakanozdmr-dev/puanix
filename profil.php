<?php
session_start();
require_once 'baglan.php';

if (!isset($_SESSION['kullanici_id'])) {
    header("Location: index.php");
    exit;
}

$kullanici_id = $_SESSION['kullanici_id'];

// RÜTBE GÜNCELLEME FONKSİYONU
function rutbeGuncelleProfil($db, $uye_id) {
    $sorgu = $db->prepare("SELECT puan FROM kullanicilar WHERE id = ?");
    $sorgu->execute([$uye_id]);
    $k = $sorgu->fetch(PDO::FETCH_ASSOC);
    if ($k) {
        $yeni_rutbe = 'İzleyici';
        if ($k['puan'] >= 1500) $yeni_rutbe = 'Puanix Duayeni';
        elseif ($k['puan'] >= 500) $yeni_rutbe = 'Eleştirmen';
        elseif ($k['puan'] >= 100) $yeni_rutbe = 'Yazar';
        $db->prepare("UPDATE kullanicilar SET rutbe = ? WHERE id = ? AND rutbe != 'Admin'")->execute([$yeni_rutbe, $uye_id]);
        if($_SESSION['rutbe'] != 'Admin') { $_SESSION['rutbe'] = $yeni_rutbe; }
    }
}

// KENDİ YORUMUNU SİLME
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['yorum_sil'])) {
    $silinecek_yorum_id = $_POST['silinecek_yorum_id'];
    
    $sil = $db->prepare("DELETE FROM yorumlar WHERE id = ? AND kullanici_id = ?");
    if ($sil->execute([$silinecek_yorum_id, $kullanici_id])) {
        // Silinince kendisine ait olan ve diğerlerinin yaptığı beğenileri de temizle
        $db->prepare("DELETE FROM yorum_begenileri WHERE yorum_id = ?")->execute([$silinecek_yorum_id]);
        $db->prepare("UPDATE kullanicilar SET puan = GREATEST(puan - 10, 0) WHERE id = ?")->execute([$kullanici_id]);
        rutbeGuncelleProfil($db, $kullanici_id);
    }
    header("Location: profil.php"); exit;
}

// PROFİLDEN BEĞENİYİ KALDIRMA
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['begeniyi_kaldir'])) {
    $begenilen_yorum_id = $_POST['begenilen_yorum_id'];
    $yorum_sahibi_id = $_POST['yorum_sahibi_id'];
    
    // Yorum Beğenilerinden Sil
    $db->prepare("DELETE FROM yorum_begenileri WHERE kullanici_id = ? AND yorum_id = ?")->execute([$kullanici_id, $begenilen_yorum_id]);
    // Beğeni sayısını düşür
    $db->prepare("UPDATE yorumlar SET yorum_begeni_sayisi = GREATEST(yorum_begeni_sayisi - 1, 0) WHERE id = ?")->execute([$begenilen_yorum_id]);
    // Yorum sahibinden 5 puan düş
    $db->prepare("UPDATE kullanicilar SET puan = GREATEST(puan - 5, 0) WHERE id = ?")->execute([$yorum_sahibi_id]);
    rutbeGuncelleProfil($db, $yorum_sahibi_id);
    
    header("Location: profil.php"); exit;
}

$kullaniciSorgu = $db->prepare("SELECT puan, rutbe FROM kullanicilar WHERE id = ?");
$kullaniciSorgu->execute([$kullanici_id]);
$kullaniciBilgi = $kullaniciSorgu->fetch(PDO::FETCH_ASSOC);

// KENDİ YORUMLARI
$yorumlarSorgu = $db->prepare("SELECT yorumlar.*, filmler.film_adi, filmler.afis_gorsel FROM yorumlar INNER JOIN filmler ON yorumlar.film_id = filmler.id WHERE yorumlar.kullanici_id = ? ORDER BY yorumlar.tarih DESC");
$yorumlarSorgu->execute([$kullanici_id]);
$kendiYorumlari = $yorumlarSorgu->fetchAll(PDO::FETCH_ASSOC);

// BEĞENDİĞİ YORUMLARI ÇEKME
$begendikleriSorgu = $db->prepare("
    SELECT yorum_begenileri.tarih as begenme_tarihi, yorumlar.*, filmler.film_adi, filmler.afis_gorsel, kullanicilar.kullanici_adi 
    FROM yorum_begenileri 
    INNER JOIN yorumlar ON yorum_begenileri.yorum_id = yorumlar.id 
    INNER JOIN filmler ON yorumlar.film_id = filmler.id 
    INNER JOIN kullanicilar ON yorumlar.kullanici_id = kullanicilar.id 
    WHERE yorum_begenileri.kullanici_id = ? 
    ORDER BY yorum_begenileri.tarih DESC
");
$begendikleriSorgu->execute([$kullanici_id]);
$begendigiYorumlar = $begendikleriSorgu->fetchAll(PDO::FETCH_ASSOC);

$sayfa_basligi = "Profilim ve Yorumlarım - Puanix";
include 'header.php'; 
?>

    <style>
        .profil-ust { background-color: #222; padding: 30px; border-radius: 12px; text-align: center; border-top: 5px solid #F5C518; margin-bottom: 30px; }
        .profil-ust h2 { color: #F4F4F8; margin: 0 0 10px 0; font-size: 32px; }
        .profil-ust .puan-bilgi { color: #F5C518; font-size: 20px; font-weight: bold; }
        
        .profil-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; align-items: start;}
        
        
        .profil-yorum-kart { background-color: #1A1A1D; border-radius: 8px; padding: 20px; margin-bottom: 20px; display: flex; gap: 20px; border-left: 4px solid #F5C518; }
        .profil-yorum-kart img { width: 80px; height: 120px; object-fit: cover; border-radius: 6px; border: 1px solid #333; }
        .profil-yorum-icerik { flex: 1; display: flex; flex-direction: column; }
        .profil-yorum-icerik h4 { margin: 0 0 5px 0; font-size: 16px; }
        .profil-yorum-icerik h4 a { color: #F5C518; text-decoration: none; transition: color 0.2s; }
        .profil-yorum-icerik h4 a:hover { color: #D4AA10; text-decoration: underline; }
        .profil-yorum-icerik .tarih { color: #A0A0A0; font-size: 12px; margin-bottom: 10px; }
        .profil-yorum-icerik p { color: #ccc; margin: 0 0 10px 0; line-height: 1.5; flex-grow: 1; font-size: 14px;}
        .istatistik { display: inline-block; background-color: rgba(76, 175, 80, 0.1); padding: 5px 10px; border-radius: 4px; font-size: 13px; color: #4CAF50; font-weight: bold; margin-right: 10px; }
        
        .btn-kucuk { padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; font-size: 12px; font-weight: bold; transition: all 0.2s; }
        .btn-kendi-sil { background-color: transparent; color: #F44336; border: 1px solid #F44336; }
        .btn-kendi-sil:hover { background-color: rgba(244, 67, 54, 0.1); transform: translateY(-2px); }
        .kart-alt-kisim { margin-top: 10px; display: flex; align-items: center; border-top: 1px dashed rgba(245, 197, 24, 0.2); padding-top: 10px; }
        .bolum-baslik { color: #F4F4F8; border-bottom: 2px solid #F5C518; padding-bottom: 10px; margin-bottom: 20px; }
    </style>

    <div class="container" style="display: block;">
        <div class="profil-ust">
            <h2><?php echo htmlspecialchars($_SESSION['kullanici_adi']); ?></h2>
            <div class="puan-bilgi">Rütbe: <?php echo rutbeIkon($kullaniciBilgi['rutbe']); ?> | Toplam Puan: <?php echo $kullaniciBilgi['puan']; ?></div>
            <p style="color: #A0A0A0; margin-top: 10px;">Platformdaki tüm yorum ve beğeni hareketlerinizi bu sayfadan yönetebilirsiniz.</p>
        </div>

        <div class="profil-grid">
            
            <!-- SOL KOLON: Kendi Yorumları -->
            <div>
                <h3 class="bolum-baslik">Yorum Geçmişim</h3>
                <?php if (count($kendiYorumlari) > 0) { 
                    foreach ($kendiYorumlari as $yorum) { ?>
                        <div class="profil-yorum-kart">
                            <img src="img/<?php echo htmlspecialchars($yorum['afis_gorsel']); ?>" alt="Afiş">
                            <div class="profil-yorum-icerik">
                                <h4><a href="film_detay.php?id=<?php echo $yorum['film_id']; ?>"><?php echo htmlspecialchars($yorum['film_adi']); ?></a></h4>
                                <div class="tarih">⭐ <?php echo $yorum['film_puani']; ?> Puan verdin • <?php echo date('d.m.Y', strtotime($yorum['tarih'])); ?></div>
                                <p><?php echo $yorum['spoiler_mi'] ? '<span style="color:#F44336;">(Spoiler)</span> ' : ''; ?><?php echo mb_strimwidth(htmlspecialchars($yorum['yorum_metni']), 0, 100, "..."); ?></p>
                                
                                <div class="kart-alt-kisim" style="justify-content: space-between;">
                                    <span class="istatistik">👍 <?php echo $yorum['yorum_begeni_sayisi']; ?> Beğeni</span>
                                    <form method="POST" action="" style="margin:0;">
                                        <input type="hidden" name="silinecek_yorum_id" value="<?php echo $yorum['id']; ?>">
                                        <button type="submit" name="yorum_sil" class="btn-kucuk btn-kendi-sil" onclick="return confirm('Bu değerlendirmeyi kalıcı olarak silmek sizden 10 puan düşürür. Emin misiniz?');">🗑️ Sil</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                <?php } } else { echo "<p style='color: #A0A0A0; background-color: #1A1A1D; padding: 20px; border-radius: 8px;'>Henüz hiçbir filme yorum yapmadın.</p>"; } ?>
            </div>

            <!-- SAĞ KOLON: Beğendiği Yorumlar -->
            <div>
                <h3 class="bolum-baslik" style="border-bottom-color: #4CAF50;">Beğendiğim Yorumlar</h3>
                <?php if (count($begendigiYorumlar) > 0) { 
                    foreach ($begendigiYorumlar as $begenilen) { ?>
                        <div class="profil-yorum-kart" style="border-left-color: #4CAF50;">
                            <img src="img/<?php echo htmlspecialchars($begenilen['afis_gorsel']); ?>" alt="Afiş">
                            <div class="profil-yorum-icerik">
                                <h4><a href="film_detay.php?id=<?php echo $begenilen['film_id']; ?>"><?php echo htmlspecialchars($begenilen['film_adi']); ?></a></h4>
                                <div class="tarih" style="color: #4CAF50;">✍️ Yazan: <?php echo htmlspecialchars($begenilen['kullanici_adi']); ?></div>
                                <p><?php echo mb_strimwidth(htmlspecialchars($begenilen['yorum_metni']), 0, 100, "..."); ?></p>
                                
                                <div class="kart-alt-kisim" style="justify-content: flex-end;">
                                    <form method="POST" action="" style="margin:0;">
                                        <input type="hidden" name="begenilen_yorum_id" value="<?php echo $begenilen['id']; ?>">
                                        <input type="hidden" name="yorum_sahibi_id" value="<?php echo $begenilen['kullanici_id']; ?>">
                                        <button type="submit" name="begeniyi_kaldir" class="btn-kucuk btn-kendi-sil" onclick="return confirm('Bu yorumdan beğeniyi kaldırmak istiyor musunuz?');">👎 Beğeniyi Kaldır</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                <?php } } else { echo "<p style='color: #A0A0A0; background-color: #1A1A1D; padding: 20px; border-radius: 8px;'>Henüz hiçbir yorumu beğenmedin.</p>"; } ?>
            </div>

        </div>
    </div>

<?php include 'footer.php'; ?>