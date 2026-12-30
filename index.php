<?php
session_start();
require_once 'baglan.php';

// KAYAN BANNER İÇİN RASTGELE 3 FİLM (Vitrin)
$bannerSorgu = $db->query("SELECT filmler.*, COALESCE(AVG(yorumlar.film_puani), 0) as ortalama_puan FROM filmler LEFT JOIN yorumlar ON filmler.id = yorumlar.film_id GROUP BY filmler.id ORDER BY RAND() LIMIT 3");
$bannerFilmleri = $bannerSorgu->fetchAll(PDO::FETCH_ASSOC);

// EN YÜKSEK PUANLILAR (Slider)
$enYuksekSorgu = $db->query("SELECT filmler.*, COALESCE(AVG(yorumlar.film_puani), 0) as ortalama_puan FROM filmler LEFT JOIN yorumlar ON filmler.id = yorumlar.film_id GROUP BY filmler.id ORDER BY ortalama_puan DESC LIMIT 10");
$enYuksekler = $enYuksekSorgu->fetchAll(PDO::FETCH_ASSOC);

// EN ÇOK YORUMLANANLAR (Slider)
$enCokYorumSorgu = $db->query("SELECT filmler.*, COUNT(yorumlar.id) as yorum_sayisi FROM filmler LEFT JOIN yorumlar ON filmler.id = yorumlar.film_id GROUP BY filmler.id ORDER BY yorum_sayisi DESC LIMIT 10");
$enCokYorumlananlar = $enCokYorumSorgu->fetchAll(PDO::FETCH_ASSOC);

// LİDERLİK TABLOSU VERİLERİ
$liderlerSorgu = $db->query("SELECT kullanici_adi, puan, rutbe FROM kullanicilar ORDER BY puan DESC LIMIT 5");
$liderler = $liderlerSorgu->fetchAll(PDO::FETCH_ASSOC);

// YENİ: EN ÇOK BEĞENİLEN YORUMLAR
$populerYorumlarSorgu = $db->query("
    SELECT yorumlar.yorum_metni, yorumlar.yorum_begeni_sayisi, kullanicilar.kullanici_adi, filmler.film_adi, filmler.id as film_id 
    FROM yorumlar 
    INNER JOIN kullanicilar ON yorumlar.kullanici_id = kullanicilar.id 
    INNER JOIN filmler ON yorumlar.film_id = filmler.id 
    WHERE yorumlar.yorum_begeni_sayisi > 0 
    ORDER BY yorumlar.yorum_begeni_sayisi DESC 
    LIMIT 5
");
$populerYorumlar = $populerYorumlarSorgu->fetchAll(PDO::FETCH_ASSOC);

// --- MODÜLER YAPI BAŞLANGICI ---
$sayfa_basligi = "Puanix - Sinemanın Yeni Nabzı"; // Sayfa sekmesinde yazacak isim
include 'header.php'; // HTML etiketleri, CSS bağlantısı ve Üst Menü buradan otomatik gelecek!
?>

    <style>
        /* Arama Çubuğu Tasarımı */
        .arama-kapsayici { background-color: #1A1A1D; padding: 20px; border-radius: 12px; margin-bottom: 30px; border-left: 4px solid #F5C518; box-shadow: 0 5px 15px rgba(0,0,0,0.3); }
        .arama-formu-sayfa { display: flex; width: 100%; }
        .arama-input { flex: 1; padding: 15px 20px; border: none; border-radius: 8px 0 0 8px; outline: none; background-color: #222; color: #F4F4F8; font-family: inherit; font-size: 16px; }
        .arama-btn { padding: 15px 30px; border: none; border-radius: 0 8px 8px 0; background-color: #F5C518; color: #14181C; font-weight: bold; cursor: pointer; font-size: 16px; transition: background 0.2s; }
        .arama-btn:hover { background-color: #D4AA10; }
        
        /* Popüler Yorumlar Kutu Animasyonu */
        .populer-yorum-kutu { background-color: #1A1A1D; padding: 15px; border-radius: 8px; margin-bottom: 15px; border-left: 3px solid #4CAF50; transition: transform 0.2s; display: flex; flex-direction: column; }
        .populer-yorum-kutu:hover { transform: translateX(5px); }
    </style>

    <div class="container sayfa-duzeni">
        
        <div class="sol-kolon">
            
            <div class="arama-kapsayici">
                <form action="filmler.php" method="GET" class="arama-formu-sayfa">
                    <input type="text" name="ara" class="arama-input" placeholder="Hangi filmi arıyorsunuz? (Örn: Matrix, Aksiyon...)">
                    <button type="submit" class="arama-btn">Film Bul 🔍</button>
                </form>
            </div>

            <div class="hero-slider-kapsayici" id="heroSlider">
                <?php 
                $sayac = 0;
                foreach($bannerFilmleri as $banner) { 
                    $aktifSinif = ($sayac == 0) ? 'aktif' : ''; // İlk slaytı görünür yap
                ?>
                    <div class="hero-slide <?php echo $aktifSinif; ?>">
                        <div class="hero-icerik">
                            <span style="background-color: #F5C518; color: #14181C; font-weight: bold; padding: 2px 8px; border-radius: 4px; font-size: 12px; margin-bottom: 10px; display: inline-block;">GÜNÜN FİLMİ</span>
                            <h2><?php echo mb_strtoupper(htmlspecialchars($banner['film_adi'])); ?></h2>
                            <p><?php echo mb_strimwidth(htmlspecialchars($banner['ozet']), 0, 150, "..."); ?></p>
                            <div style="font-size: 24px; color: #F5C518; font-weight: bold; margin-bottom: 20px;">⭐ <?php echo number_format($banner['ortalama_puan'], 1); ?>/10</div>
                            <a href="film_detay.php?id=<?php echo $banner['id']; ?>" class="hero-buton">Hemen İncele</a>
                        </div>
                        <img src="img/<?php echo htmlspecialchars($banner['afis_gorsel']); ?>" class="hero-afis" alt="Afiş">
                    </div>
                <?php 
                    $sayac++;
                } 
                ?>
            </div>

            <div class="slider-bolumu">
                <h2>⭐ En Yüksek Puanlılar</h2>
                <div class="slider-kapsayici">
                    <?php foreach($enYuksekler as $film) { ?>
                        <div class="slider-kart">
                            <a href="film_detay.php?id=<?php echo $film['id']; ?>" style="text-decoration: none;">
                                <img src="img/<?php echo htmlspecialchars($film['afis_gorsel']); ?>" alt="Afiş">
                                <h3><?php echo htmlspecialchars($film['film_adi']); ?></h3>
                                <div style="color: #F4F4F8; font-weight: bold;">⭐ <?php echo number_format($film['ortalama_puan'], 1); ?></div>
                            </a>
                        </div>
                    <?php } ?>
                </div>
            </div>

            <div class="slider-bolumu">
                <h2>🔥 Gündemden Düşmeyenler</h2>
                <div class="slider-kapsayici">
                    <?php foreach($enCokYorumlananlar as $film) { ?>
                        <div class="slider-kart">
                            <a href="film_detay.php?id=<?php echo $film['id']; ?>" style="text-decoration: none;">
                                <img src="img/<?php echo htmlspecialchars($film['afis_gorsel']); ?>" alt="Afiş">
                                <h3><?php echo htmlspecialchars($film['film_adi']); ?></h3>
                                <div style="color: #A0A0A0; font-size: 13px;">💬 <?php echo $film['yorum_sayisi']; ?> Yorum</div>
                            </a>
                        </div>
                    <?php } ?>
                </div>
            </div>

            <a href="filmler.php" class="btn-devami">Daha Fazla Film Keşfetmek İçin Tıklayın 🎬</a>

        </div>

        <div class="sag-kolon">
            <h3 class="liderlik-baslik">🏆 Puanix Liderlik Tablosu</h3>
            <div class="liderlik-listesi">
                <?php 
                $sira = 1;
                foreach($liderler as $lider) { 
                ?>
                    <div class="lider-satiri">
                        <div class="lider-sira"><?php echo $sira; ?>.</div>
                        <div class="lider-avatar">👤</div>
                        <div class="lider-bilgi">
                            <span class="lider-isim">
                                <?php echo htmlspecialchars($lider['kullanici_adi']); ?> 
                                <span class="lider-puan">- <?php echo $lider['puan']; ?> Puan</span>
                            </span>
                            <span class="lider-rutbe"><?php echo rutbeIkon($lider['rutbe']); ?></span>
                        </div>
                    </div>
                <?php 
                    $sira++;
                } 
                ?>
            </div>

            <h3 class="liderlik-baslik" style="margin-top: 40px; border-top: 2px solid #333; padding-top: 20px;">🔥 Popüler Yorumlar</h3>
            <div class="liderlik-listesi">
                <?php 
                if (count($populerYorumlar) > 0) {
                    foreach($populerYorumlar as $yorum) { 
                ?>
                        <div class="populer-yorum-kutu">
                            <div style="display: flex; justify-content: space-between; width: 100%; margin-bottom: 8px; align-items: center;">
                                <span style="font-weight: bold; color: #F5C518; font-size: 14px;">@<?php echo htmlspecialchars($yorum['kullanici_adi']); ?></span>
                                <span style="background-color: rgba(76, 175, 80, 0.1); color: #4CAF50; padding: 3px 8px; border-radius: 4px; font-size: 12px; font-weight: bold;">👍 <?php echo $yorum['yorum_begeni_sayisi']; ?></span>
                            </div>
                            <div style="color: #ccc; font-size: 13px; line-height: 1.5; margin-bottom: 10px; font-style: italic;">
                                "<?php echo mb_strimwidth(htmlspecialchars($yorum['yorum_metni']), 0, 75, "..."); ?>"
                            </div>
                            <div style="font-size: 12px; color: #A0A0A0;">
                                🎬 <a href="film_detay.php?id=<?php echo $yorum['film_id']; ?>" style="color: #A0A0A0; text-decoration: none; font-weight: bold; transition: color 0.2s;" onmouseover="this.style.color='#F5C518'" onmouseout="this.style.color='#A0A0A0'">
                                    <?php echo htmlspecialchars($yorum['film_adi']); ?>
                                </a>
                            </div>
                        </div>
                <?php 
                    }
                } else {
                    echo "<p style='color: #A0A0A0; font-size: 13px; background-color: #1A1A1D; padding: 15px; border-radius: 8px; text-align: center;'>Henüz beğenilen bir yorum bulunmuyor.</p>";
                }
                ?>
            </div>

        </div>

    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const slides = document.querySelectorAll('.hero-slide');
            let currentSlide = 0;

            if (slides.length > 1) {
                setInterval(() => {
                    // Mevcut slaytın aktifliğini al
                    slides[currentSlide].classList.remove('aktif');
                    // Bir sonraki slayta geç (Sona geldiyse başa dön)
                    currentSlide = (currentSlide + 1) % slides.length;
                    // Yeni slaytı aktif yap
                    slides[currentSlide].classList.add('aktif');
                }, 4000); // 4 saniyede bir değişir
            }
        });
    </script>

<?php 
// MODÜLER YAPI KAPANIŞI 
include 'footer.php'; // HTML Kapanış etiketleri ve sitenin alt bilgisi buradan gelecek!
?>