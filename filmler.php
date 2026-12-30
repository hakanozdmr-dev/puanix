<?php
session_start();
require_once 'baglan.php';

//LİDERLİK TABLOSU VERİLERİNİ ÇEK
$liderlerSorgu = $db->query("SELECT kullanici_adi, puan, rutbe FROM kullanicilar ORDER BY puan DESC LIMIT 5");
$liderler = $liderlerSorgu->fetchAll(PDO::FETCH_ASSOC);

// VERİTABANINDAKİ TÜM KATEGORİLERİ PARÇALAYIP DİNAMİK BİR LİSTE OLUŞTURMA
$turSorgu = $db->query("SELECT tur FROM filmler");
$tumTurler = [];
while ($satir = $turSorgu->fetch(PDO::FETCH_ASSOC)) {
    $parcalar = explode(',', $satir['tur']);
    foreach ($parcalar as $p) {
        $p = trim($p); 
        if (!empty($p) && !in_array($p, $tumTurler)) {
            $tumTurler[] = $p;
        }
    }
}
sort($tumTurler); // Kategorileri A'dan Z'ye alfabetik sırala

// ARAMA VE FİLTRELEME DEĞERLERİNİ AL
$arama = isset($_GET['ara']) ? trim($_GET['ara']) : '';
$kategori = isset($_GET['kategori']) ? trim($_GET['kategori']) : '';

// FİLMLERİ ÇEKME SORGUSU
$sql = "SELECT filmler.*, 
        COALESCE(AVG(yorumlar.film_puani), 0) as ortalama_puan, 
        COUNT(yorumlar.id) as yorum_sayisi 
        FROM filmler 
        LEFT JOIN yorumlar ON filmler.id = yorumlar.film_id 
        WHERE 1=1 ";
$params = [];

if (!empty($arama)) {
    $sql .= " AND (filmler.film_adi LIKE ? OR filmler.tur LIKE ?) ";
    $params[] = "%$arama%";
    $params[] = "%$arama%";
}

if (!empty($kategori)) {
    $sql .= " AND filmler.tur LIKE ? ";
    $params[] = "%$kategori%"; 
}

$sql .= " GROUP BY filmler.id ORDER BY filmler.eklenme_tarihi DESC";
$filmSorgu = $db->prepare($sql);
$filmSorgu->execute($params);
$filmler = $filmSorgu->fetchAll(PDO::FETCH_ASSOC);

// BANNER İÇİN VİTRİN FİLMİ
$bannerSorgu = $db->query("SELECT filmler.*, COALESCE(AVG(yorumlar.film_puani), 0) as ortalama_puan FROM filmler LEFT JOIN yorumlar ON filmler.id = yorumlar.film_id GROUP BY filmler.id ORDER BY ortalama_puan DESC, filmler.eklenme_tarihi DESC LIMIT 1");
$vitrinFilmi = $bannerSorgu->fetch(PDO::FETCH_ASSOC);


// --- MODÜLER YAPI BAŞLANGICI ---
$sayfa_basligi = "Puanix - Tüm Filmler ve Filtreleme";
include 'header.php'; // HTML Etiketleri ve Üst Menü Buradan Geliyor
?>

    <style>
        /* Arama Formu Yeni Tasarımı (Sadece bu sayfaya özel tasarım) */
        .arama-kapsayici { background-color: #1A1A1D; padding: 20px; border-radius: 12px; margin-bottom: 25px; border-left: 4px solid #F5C518; }
        .arama-formu-sayfa { display: flex; width: 100%; }
        .arama-input { flex: 1; padding: 12px 20px; border: none; border-radius: 8px 0 0 8px; outline: none; background-color: #222; color: #F4F4F8; font-family: inherit; font-size: 15px; }
        .arama-btn { padding: 12px 25px; border: none; border-radius: 0 8px 8px 0; background-color: #F5C518; color: #14181C; font-weight: bold; cursor: pointer; font-size: 15px; transition: background 0.2s; }
        .arama-btn:hover { background-color: #D4AA10; }
    </style>

    <div class="container sayfa-duzeni">
        <div class="sol-kolon">
            
            <!-- YENİ ARAMA BÖLÜMÜ -->
            <div class="arama-kapsayici">
                <form action="filmler.php" method="GET" class="arama-formu-sayfa">
                    <input type="text" name="ara" class="arama-input" placeholder="Film adı veya tür arayın..." value="<?php echo htmlspecialchars($arama); ?>">
                    <button type="submit" class="arama-btn">Ara 🔍</button>
                </form>
            </div>



            <div class="filtre-alani">
                <h2 style="margin: 0; color: #F4F4F8;">
                    <?php 
                    if(!empty($arama)) echo "\"$arama\" Sonuçları"; 
                    elseif(!empty($kategori)) echo "Kategori: $kategori";
                    else echo "Tüm Filmler"; 
                    ?>
                </h2>
                
                <form method="GET" action="filmler.php" class="filtre-formu">
                    <?php if(!empty($arama)) { echo '<input type="hidden" name="ara" value="'.htmlspecialchars($arama).'">'; } ?>
                    
                    <!-- DİNAMİK KATEGORİ MENÜSÜ -->
                    <select name="kategori" class="filtre-select">
                        <option value="">Tüm Türler</option>
                        <?php foreach($tumTurler as $t) { ?>
                            <option value="<?php echo htmlspecialchars($t); ?>" <?php if($kategori == $t) echo 'selected'; ?>>
                                <?php echo htmlspecialchars($t); ?>
                            </option>
                        <?php } ?>
                    </select>
                    <button type="submit" class="btn-sari" style="padding: 10px 15px; margin-top: 0;">Filtrele</button>
                </form>
            </div>

            <div class="film-grid" style="margin-top: 0;">
                <?php 
                if (count($filmler) > 0) {
                    foreach ($filmler as $film) { 
                ?>
                        <div class="film-kart">
                            <div class="afis-kapsayici">
                                <img src="img/<?php echo htmlspecialchars($film['afis_gorsel']); ?>" alt="<?php echo htmlspecialchars($film['film_adi']); ?>" class="film-afis">
                                <span class="puan-badge">⭐ <?php echo number_format($film['ortalama_puan'], 1); ?></span> 
                            </div>
                            <h3><?php echo htmlspecialchars($film['film_adi']); ?></h3>
                            
                            <!-- KATEGORİLERİ PARÇALAYIP TIKLANABİLİR ETİKET YAPIYORUZ -->
                            <div class="etiket-kapsayici">
                                <?php 
                                $etiketler = explode(',', $film['tur']);
                                foreach($etiketler as $etiket) {
                                    $etiket = trim($etiket);
                                    echo '<a href="filmler.php?kategori='.urlencode($etiket).'" class="kategori-etiket">'.htmlspecialchars($etiket).'</a>';
                                }
                                ?>
                            </div>
                            
                            <p style="color: #A0A0A0; font-size: 13px; margin: 0 0 15px 0;">💬 <?php echo $film['yorum_sayisi']; ?> Yorum</p>
                            <a href="film_detay.php?id=<?php echo $film['id']; ?>" class="btn-sari">Detay ve Yorumlar</a>
                        </div>
                <?php 
                    } 
                } else {
                    echo "<p style='color: #A0A0A0; grid-column: 1 / -1;'>Aradığınız kriterlere uygun film bulunamadı.</p>";
                }
                ?>
            </div>
        </div>

        <div class="sag-kolon">
            <h3 class="liderlik-baslik">Puanix Liderlik Tablosu</h3>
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
        </div>
    </div>

<?php 
// --- MODÜLER YAPI KAPANIŞI ---
include 'footer.php'; 
?>