# 🎬 Puanix — Film Değerlendirme ve Yorum Platformu

**Puanix**, kullanıcıların filmleri özgürce puanlayıp yorumlayabildiği, etkileşim aldıkça puan kazanıp rütbe atlayabildiği PHP ve MySQL tabanlı bir film değerlendirme platformudur. İnternet Programcılığı dersi kapsamında 1. sınıf projesi olarak geliştirilmiştir.

> **Not:** Bu proje PHP ve MySQL/MariaDB kullandığı için GitHub Pages üzerinden statik olarak çalıştırılamaz; yerel ortamda XAMPP ile veya PHP/MySQL destekli bir web sunucusunda çalıştırılmalıdır.

## ✨ Özellikler

- **Film Kataloğu ve Detay Sayfaları:** Filmleri listeleme, özet, tür, oyuncu kadrosu ve afiş görselleriyle inceleme (`index.php`, `filmler.php`, `film_detay.php`).
- **Puanlama ve Yorum Sistemi:** Filmlere 1–10 arası puan verme, yorum yazma, spoiler işaretleme ve yorum beğenme.
- **Puan ve Rütbe Sistemi:** Kullanıcılar puanlama, yorum ve beğeni aldıkça puan kazanır ve rütbeleri yükselir:
  - 🍿 **İzleyici**
  - ✍️ **Yazar**
  - 🧐 **Eleştirmen**
  - 👑 **Puanix Duayeni**
  - 🛡️ **Admin**
- **Kullanıcı Hesapları:** Kayıt olma, giriş yapma ve profil görüntüleme (`kayit.php`, `giris.php`, `profil.php`, `cikis.php`).
- **Yönetim Paneli (`admin.php`):** Yeni film ekleme, yorumcuları görüntüleme ve yönetme/engelleme işlemleri.
- **İletişim ve Hakkımızda:** Ziyaretçilerin mesaj gönderebildiği iletişim bölümü (`hakkimizda.php`).

## 🛠️ Kullanılan Teknolojiler

- **Backend:** PHP (PDO)
- **Veritabanı:** MySQL / MariaDB (phpMyAdmin)
- **Frontend:** HTML5, CSS3 (`style.css`)
- **Yerel Sunucu:** XAMPP

## 🚀 Kurulum (XAMPP ile Yerel Çalıştırma)

1. Bu depoyu klonlayın veya ZIP olarak indirip `C:\xampp\htdocs\puanix` klasörüne yerleştirin:
   ```bash
   git clone https://github.com/hakanozdmr-dev/puanix.git
   ```
2. XAMPP Control Panel üzerinden **Apache** ve **MySQL** servislerini başlatın.
3. Tarayıcıdan `http://localhost/phpmyadmin` adresine gidin ve `puanix.db` adında yeni bir veritabanı oluşturun (`utf8mb4_general_ci`).
4. Oluşturduğunuz veritabanının **İçe Aktar (Import)** sekmesinden `puanix_db.sql` dosyasını yükleyin.
5. Gerekirse `baglan.php` dosyasındaki veritabanı bağlantı bilgilerini kendi ortamınıza göre güncelleyin:
   ```php
   $host = 'localhost';
   $veritabani_ismi = 'puanix.db';
   $kullanici_adi = 'root';
   $sifre = '';
   ```
6. Tarayıcıdan `http://localhost/puanix` adresine giderek siteyi görüntüleyin.
