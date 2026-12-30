<?php
// Veritabanı bağlantı bilgileri
$host = 'localhost'; // XAMPP kullandığımız için sunucumuz localhost
$veritabani_ismi = 'puanix.db'; // phpMyAdmin'de oluşturduğun veritabanı adı
$kullanici_adi = 'root'; // XAMPP'ın varsayılan MySQL kullanıcı adı root'tur
$sifre = ''; // XAMPP'ta varsayılan olarak şifre boştur

try {
    // PDO ile veritabanına bağlanma
    $db = new PDO("mysql:host=$host;dbname=$veritabani_ismi;charset=utf8mb4", $kullanici_adi, $sifre);
    
    // Hata yakalama modunu açıyoruz (Olası hataları ekranda görmek için)
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    

    
} catch (PDOException $e) {
    // Eğer bir hata olursa ekrana yazdır
    echo "Bağlantı hatası: " . $e->getMessage();
    die(); // Hata varsa sitenin geri kalanını çalıştırma
}

// Rütbelere göre ikon döndüren fonksiyon
function rutbeIkon($rutbe) {
    if ($rutbe == 'Admin') return '🛡️ Admin';
    if ($rutbe == 'Puanix Duayeni') return '👑 Puanix Duayeni';
    if ($rutbe == 'Eleştirmen') return '🧐 Eleştirmen';
    if ($rutbe == 'Yazar') return '✍️ Yazar';
    if ($rutbe == 'İzleyici') return '🍿 İzleyici';
    return $rutbe;
}
?>