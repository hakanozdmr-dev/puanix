<?php
session_start();
require_once 'baglan.php';

// İLETİŞİM FORMU GÖNDERİLİNCE ÇALIŞACAK KOD 
$mesaj_durum = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['iletisim_gonder'])) {
    $gonderen_ad = $_POST['gonderen_ad'];
    $gonderen_eposta = $_POST['gonderen_eposta'];
    $mesaj = $_POST['mesaj'];
    
    $ekle = $db->prepare("INSERT INTO iletisim_mesajlari (gonderen_ad, gonderen_eposta, mesaj) VALUES (?, ?, ?)");
    if ($ekle->execute([$gonderen_ad, $gonderen_eposta, $mesaj])) {
        $mesaj_durum = "<div style='background-color: #1b4332; color: #4CAF50; padding: 15px; border-radius: 8px; margin-bottom: 25px; border-left: 5px solid #4CAF50; font-weight: bold;'>✅ Mesajınız Puanix sistemine başarıyla ulaştı. İlginiz için teşekkürler!</div>";
    }
}

// MODÜLER YAPI BAŞLANGICI 
$sayfa_basligi = "Hakkımızda - Puanix Projesi";
include 'header.php'; 
?>

    <style>
        .hakkimizda-kapsayici { background-color: #1A1A1D; padding: 40px; border-radius: 12px; margin-top: 30px; line-height: 1.8; color: #ccc; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        .bolum-baslik { color: #F5C518; margin-top: 0; font-size: 28px; border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 20px; }
        
        /* Rütbe Sistemi Tasarımı */
        .rutbe-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px; margin-bottom: 40px; }
        .rutbe-kutu { background-color: #222; padding: 20px; border-radius: 8px; border-top: 4px solid #444; transition: transform 0.3s; }
        .rutbe-kutu:hover { transform: translateY(-5px); border-color: #F5C518; }
        .rutbe-ikon { font-size: 30px; margin-bottom: 10px; display: block; }
        .rutbe-ad { font-size: 18px; color: #F4F4F8; font-weight: bold; margin-bottom: 5px; }
        .rutbe-puan { color: #A0A0A0; font-size: 12px; margin-bottom: 10px; font-weight: bold; }

        /* Geliştirici Kutu Tasarımı */
        .gelistirici-kutu { background: linear-gradient(135deg, #1A1A1D 0%, #2a2a2a 100%); padding: 30px; border-radius: 8px; border-left: 5px solid #F5C518; margin-bottom: 40px; }
        
        /* İletişim Formu Tasarımı */
        .iletisim-formu { background-color: #222; padding: 30px; border-radius: 8px; }
        .form-grup { margin-bottom: 15px; }
        .form-grup label { display: block; color: #F4F4F8; margin-bottom: 5px; font-weight: bold; }
        .form-kontrol { width: 100%; background-color: #111; color: #F4F4F8; border: 1px solid #444; padding: 12px; border-radius: 6px; font-family: inherit; }
        .form-kontrol:focus { outline: none; border-color: #F5C518; }
    </style>

    <div class="container sayfa-duzeni" style="display: block;">
        
        <div class="hakkimizda-kapsayici">
            
            <!-- PROJE AMACI -->
            <h2 class="bolum-baslik">Puanix Nedir?</h2>
            <p>Puanix, sinemaseverlerin bir araya gelerek filmleri tarafsızca değerlendirdiği, yorumladığı ve kendi sinema zevklerini paylaştığı bağımsız bir topluluk platformudur. Sadece bir film arşivi olmanın ötesinde, her kullanıcının birer "eleştirmen" olabildiği yaşayan bir veritabanı projesidir.</p>
            
            <br>

            <!-- RÜTBE SİSTEMİ -->
            <h2 class="bolum-baslik">Etkileşimli Rütbe Sistemi</h2>
            <p>Sıradan 5 yıldızlı platformların aksine Puanix, kullanıcılarını sisteme yaptıkları katkılara göre ödüllendirir. İşte kariyer basamakları:</p>
            
            <div class="rutbe-grid">
                <div class="rutbe-kutu">
                    <span class="rutbe-ikon">🍿</span>
                    <div class="rutbe-ad">İzleyici</div>
                    <div class="rutbe-puan">(0 - 100 Puan)</div>
                    <p style="font-size: 13px; line-height: 1.5; margin:0;">Sinema dünyasına yeni adım atanlar. Yorumları okur, izler ve vizyonunu genişletir.</p>
                </div>
                <div class="rutbe-kutu">
                    <span class="rutbe-ikon">✍️</span>
                    <div class="rutbe-ad">Yazar</div>
                    <div class="rutbe-puan">(100 - 500 Puan)</div>
                    <p style="font-size: 13px; line-height: 1.5; margin:0;">İlk eleştirilerini kaleme alan, topluluğa fikirleriyle doğrudan katkı sağlayan hevesli kalemler.</p>
                </div>
                <div class="rutbe-kutu">
                    <span class="rutbe-ikon">🧐</span>
                    <div class="rutbe-ad">Eleştirmen</div>
                    <div class="rutbe-puan">(500 - 1500 Puan)</div>
                    <p style="font-size: 13px; line-height: 1.5; margin:0;">Film analizlerinde ustalaşmış, yorumları diğer kullanıcılar tarafından referans alınan sinema gurmeleri.</p>
                </div>
                <div class="rutbe-kutu">
                    <span class="rutbe-ikon">👑</span>
                    <div class="rutbe-ad">Puanix Duayeni</div>
                    <div class="rutbe-puan">(1500+ Puan)</div>
                    <p style="font-size: 13px; line-height: 1.5; margin:0;">Sinemanın zirvesi. Fikirleri trendleri belirleyen, Puanix'in en saygın kanaat önderleri.</p>
                </div>
            </div>

            <!-- GELİŞTİRİCİ HAKKINDA -->
            <h2 class="bolum-baslik">Geliştirici & Proje Amacı</h2>
            <div class="gelistirici-kutu">
                <h3 style="color: #F4F4F8; margin-top: 0;">Hakan Özdemir</h3>
                <p>Bu platform, <strong>Doğuş Üniversitesi Bilgisayar Programcılığı</strong> bölümü <em>İnternet Programcılığı</em> dersi kapsamında tarafımca baştan sona (Full-Stack) tasarlanmış ve kodlanmış bir veritabanı (CRUD) dönem projesidir.</p>
                
                <p>20 yaşında bir yazılımcı adayı olarak; bir yandan Doğuş Üniversitesi'nde teknik eğitimime devam ederken diğer yandan İstanbul Üniversitesi İşletme bölümünde analitik ve yönetimsel vizyonumu genişletiyorum. Asıl tutkum ve profesyonel odak noktam C, C++ ve Python dilleriyle gömülü sistemler (özellikle STM32 mikrodenetleyicileri) geliştirmek olsa da, Puanix projesi ile web teknolojilerinde de uçtan uca, dinamik ve modüler bir mimari kurabileceğimi kanıtlamak istedim.</p>
                
                <p>Kişisel hayatıma yön veren <strong>Stoacı felsefeden</strong> aldığım disiplinle, yazdığım her satır kodda sade, amaca yönelik ve optimum çözümler üretmeye özen gösterdim. Puanix benim için sadece not alınacak bir okul ödevi değil; yazılım dünyasındaki çok yönlülüğümün ve problem çözme yeteneğimin bir vitrinidir.</p>
            </div>

            <!-- İLETİŞİM FORMU -->
            <h2 class="bolum-baslik">Bize Ulaşın</h2>
            <p>Proje hakkında geri bildirim vermek, hata bildirmek veya iletişime geçmek için aşağıdaki formu kullanabilirsiniz.</p>
            
            <?php echo $mesaj_durum; ?>
            
            <div class="iletisim-formu">
                <form method="POST" action="">
                    <div class="form-grup">
                        <label>Adınız Soyadınız</label>
                        <input type="text" name="gonderen_ad" class="form-kontrol" required>
                    </div>
                    <div class="form-grup">
                        <label>E-Posta Adresiniz</label>
                        <input type="email" name="gonderen_eposta" class="form-kontrol" required>
                    </div>
                    <div class="form-grup">
                        <label>Mesajınız</label>
                        <textarea name="mesaj" class="form-kontrol" rows="5" required></textarea>
                    </div>
                    <button type="submit" name="iletisim_gonder" class="btn-sari" style="width: 200px;">Mesajı Gönder</button>
                </form>
            </div>

        </div>
    </div>

<?php include 'footer.php'; ?>