-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 21 May 2026, 08:22:59
-- Sunucu sürümü: 10.4.32-MariaDB
-- PHP Sürümü: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `puanix.db`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `filmler`
--

CREATE TABLE `filmler` (
  `id` int(11) NOT NULL,
  `film_adi` varchar(255) NOT NULL,
  `ozet` text DEFAULT NULL,
  `tur` varchar(100) DEFAULT NULL,
  `oyuncular` text DEFAULT NULL,
  `afis_gorsel` varchar(255) DEFAULT NULL,
  `eklenme_tarihi` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `filmler`
--

INSERT INTO `filmler` (`id`, `film_adi`, `ozet`, `tur`, `oyuncular`, `afis_gorsel`, `eklenme_tarihi`) VALUES
(1, 'Star Wars: Bölüm IV - Yeni Bir Umut', 'Galaktik İmparatorluk, Ölüm Yıldızı adında gezegenleri yok edebilen bir uzay istasyonu inşa eder. Bir grup isyancı bu istasyonun planlarını çalarak galaksiye özgürlük getirmeye çalışır.', 'Bilim Kurgu, Aksiyon, Macera', 'Mark Hamill, Harrison Ford, Carrie Fisher', 'starwars_ep4.jpg', '2026-05-04 12:54:27'),
(2, 'Dune: Çöl Gezegeni', 'Uzak bir gelecekte, galaksinin en değerli kaynağı olan \"baharat\"ın tek üreticisi olan çöl gezegeni Arrakis in kontrolü için verilen destansı mücadele.', 'Bilim Kurgu, Dram, Macera', 'Timothée Chalamet, Rebecca Ferguson, Zendaya', 'dune.jpg', '2026-05-04 12:54:27'),
(3, 'Blade Runner 2049', 'Genç bir blade runner, toplumdan geriye kalanları kaosa sürükleme potansiyeline sahip uzun zamandır saklı kalan bir sırrı ortaya çıkarır.', 'Bilim Kurgu, Gizem, Gerilim', 'Ryan Gosling, Harrison Ford, Ana de Armas', 'bladerunner.jpg', '2026-05-04 12:54:27'),
(4, 'The Matrix', 'Saygın bir yazılım şirketinde çalışan Thomas Anderson, geceleri \"Neo\" takma adıyla siber dünyada usta bir hacker olarak yaşamaktadır. Bir gün efsanevi hacker Morpheus ile tanışır ve içinde yaşadığı dünyanın aslında zeki makineler tarafından yaratılmış \"Matrix\" adında devasa bir simülasyon olduğunu öğrenir. Gerçekliğe uyanan Neo, makinelerin köleleştirdiği insanlığı kurtarmak için zorlu bir isyana katılır.', 'Bilim Kurgu, Aksiyon, Siberpunk', 'Keanu Reeves, Laurence Fishburne, Carrie-Anne Moss', 'matrix.jpg', '2026-05-04 14:37:24'),
(9, 'Yıldızlararası (Interstellar)', 'İnsanlığın yok olmaya yüz tuttuğu bir gelecekte, bir grup astronot yeni bir yaşam alanı bulmak için solucan deliğinden geçer.', 'Bilim Kurgu, Dram', 'Matthew McConaughey, Anne Hathaway, Jessica Chastain', 'interstellar.jpg', '2026-05-04 15:22:54'),
(10, 'Başlangıç (Inception)', 'İnsanların rüyalarına girerek fikir çalan yetenekli bir hırsıza, bir fikri zihne yerleştirme gibi imkansız bir görev verilir.', 'Bilim Kurgu, Aksiyon', 'Leonardo DiCaprio, Joseph Gordon-Levitt, Elliot Page', 'inception.jpg', '2026-05-04 15:22:54'),
(11, 'Kara Şövalye (The Dark Knight)', 'Batman, Gotham şehrini kaosa sürükleyen ve Joker olarak bilinen psikopat bir suç dehasıyla yüzleşmek zorundadır.', 'Aksiyon, Suç, Dram', 'Christian Bale, Heath Ledger, Aaron Eckhart', 'darkknight.jpg', '2026-05-04 15:22:54'),
(12, 'Yüzüklerin Efendisi: Yüzük Kardeşliği', 'Uysal bir Hobbit ve sekiz arkadaşı, güçlü Tek Yüzük\'ü yok etmek ve Orta Dünya\'yı kurtarmak için tehlikeli bir yolculuğa çıkar.', 'Fantastik, Macera', 'Elijah Wood, Ian McKellen, Orlando Bloom', 'lotr1.jpg', '2026-05-04 15:22:54'),
(13, 'Dövüş Kulübü (Fight Club)', 'Uykusuzluk çeken bir ofis çalışanı ve umursamaz bir sabun üreticisi, gizli bir yeraltı dövüş kulübü kurarlar.', 'Dram, Gerilim', 'Brad Pitt, Edward Norton, Helena Bonham Carter', 'fightclub.jpg', '2026-05-04 15:22:54'),
(14, 'Forrest Gump', 'Düşük IQ\'lu ancak iyi niyetli bir adamın gözünden, 20. yüzyıl Amerikan tarihinin en önemli olaylarına tanıklık ediyoruz.', 'Dram, Romantik', 'Tom Hanks, Robin Wright, Gary Sinise', 'forrestgump.jpg', '2026-05-04 15:22:54'),
(15, 'Esaretin Bedeli (The Shawshank Redemption)', 'Haksız yere hapse atılan bir bankacı, hapishanenin zorlu koşullarında umudunu kaybetmeden yıllar içinde saygınlık kazanır.', 'Dram', 'Tim Robbins, Morgan Freeman, Bob Gunton', 'shawshank.jpg', '2026-05-04 15:22:54'),
(16, 'Baba (The Godfather)', 'New York\'un en güçlü mafya ailesinin yaşlanan lideri, imparatorluğunun kontrolünü gönülsüz olan en küçük oğluna devreder.', 'Suç, Dram', 'Marlon Brando, Al Pacino, James Caan', 'godfather.jpg', '2026-05-04 15:22:54'),
(17, 'Yaratık (Alien)', 'Ticari bir uzay gemisinin mürettebatı, keşfedilmemiş bir gezegenden gelen ölümcül ve mükemmel bir uzaylı organizmayla yüzleşir.', 'Bilim Kurgu, Korku', 'Sigourney Weaver, Tom Skerritt, John Hurt', 'alien.jpg', '2026-05-04 15:22:54'),
(18, 'Terminatör 2: Kıyamet Günü', 'Gelecekte insan direnişinin lideri olacak çocuğu korumak için geçmişe gelişmiş bir cyborg gönderilir.', 'Bilim Kurgu, Aksiyon', 'Arnold Schwarzenegger, Linda Hamilton, Edward Furlong', 'terminator2.jpg', '2026-05-04 15:22:54'),
(19, 'Geleceğe Dönüş (Back to the Future)', 'Çılgın bir bilim insanının icat ettiği zaman makinesiyle yanlışlıkla 1955 yılına giden 17 yaşındaki bir lise öğrencisinin macerası.', 'Bilim Kurgu, Macera, Komedi', 'Michael J. Fox, Christopher Lloyd, Lea Thompson', 'backtothefuture.jpg', '2026-05-04 15:22:54'),
(20, 'Gladyatör (Gladiator)', 'Ailesi öldürülen ve köleliğe zorlanan Romalı bir general, intikam almak için gladyatör arenalarında yükselir.', 'Aksiyon, Tarih, Dram', 'Russell Crowe, Joaquin Phoenix, Connie Nielsen', 'gladiator.jpg', '2026-05-04 15:22:54'),
(21, 'Yenilmezler (The Avengers)', 'Dünyanın en güçlü kahramanları, gezegeni uzaylı bir istiladan korumak için S.H.I.E.L.D. organizasyonu altında bir araya gelir.', 'Aksiyon, Bilim Kurgu', 'Robert Downey Jr., Chris Evans, Scarlett Johansson', 'avengers.jpg', '2026-05-04 15:22:54'),
(22, 'Örümcek-Adam: Örümcek Evreninde', 'Genç Miles Morales, kendi evreninin Örümcek-Adamı olur ve diğer boyutlardan gelen Örümcek-kahramanlarla birleşir.', 'Animasyon, Aksiyon', 'Shameik Moore, Jake Johnson, Hailee Steinfeld', 'spiderverse.jpg', '2026-05-04 15:22:54'),
(23, 'Jurassic Park', 'Klonlanmış dinozorların bulunduğu bir tema parkında, güvenlik sistemlerinin çökmesiyle hayatta kalma mücadelesi başlar.', 'Bilim Kurgu, Macera', 'Sam Neill, Laura Dern, Jeff Goldblum', 'jurassicpark.jpg', '2026-05-04 15:22:54'),
(24, 'Mad Max: Fury Road', 'Kıyamet sonrası çorak topraklarda, zalim bir liderden kaçan bir grup kadın ve onlara yardım eden yalnız bir savaşçının amansız takibi.', 'Aksiyon, Siberpunk, Bilim Kurgu', 'Tom Hardy, Charlize Theron, Nicholas Hoult', 'madmax.jpg', '2026-05-04 15:22:54'),
(25, 'Avatar', 'Felçli bir deniz piyadesi, uzak bir gezegen olan Pandora\'ya gönderilir ve gezegenin yerlileri ile insanlar arasında bir seçim yapmak zorunda kalır.', 'Bilim Kurgu, Macera', 'Sam Worthington, Zoe Saldana, Sigourney Weaver', 'avatar.jpg', '2026-05-04 15:22:54'),
(26, 'Truman Show', 'Tüm hayatının, doğduğu günden beri devasa bir stüdyoda yayınlanan bir televizyon şovu olduğunu fark eden bir adamın uyanışı.', 'Dram, Komedi', 'Jim Carrey, Ed Harris, Laura Linney', 'trumanshow.jpg', '2026-05-04 15:22:54'),
(27, 'Sıkı Dostlar (Goodfellas)', 'Henry Hill\'in mafya içindeki yükselişi ve düşüşü, lüks bir hayattan paranoya ve ihanet dolu bir sona uzanan gerçek hikayesi.', 'Suç, Dram', 'Robert De Niro, Ray Liotta, Joe Pesci', 'goodfellas.jpg', '2026-05-04 15:22:54'),
(28, 'Yedi (Se7en)', 'İki dedektif, cinayetlerini Yedi Ölümcül Günah\'a göre işleyen zeki ve acımasız bir seri katilin peşine düşer.', 'Suç, Gizem, Gerilim', 'Brad Pitt, Morgan Freeman, Kevin Spacey', 'seven.jpg', '2026-05-04 15:22:54'),
(29, 'Kuzuların Sessizliği', 'Genç bir FBI ajanı, bir seri katili yakalamak için hapsedilmiş, manipülatif ve dahi bir yamyam olan Dr. Hannibal Lecter\'dan yardım ister.', 'Gerilim, Suç', 'Jodie Foster, Anthony Hopkins, Lawrence A. Bonney', 'silenceofthelambs.jpg', '2026-05-04 15:22:54'),
(30, 'Parazit (Parasite)', 'Yoksul bir ailenin üyeleri, zengin bir ailenin hayatına ustaca sızarak onların evinde farklı pozisyonlarda çalışmaya başlar.', 'Gerilim, Dram', 'Song Kang-ho, Lee Sun-kyun, Cho Yeo-jeong', 'parasite.jpg', '2026-05-04 15:22:54'),
(31, 'Whiplash', 'Hırslı ve genç bir caz bateristi, öğrencilerini mükemmelliğe zorlamak için acımasız yöntemler kullanan bir eğitmenin sınırlarını zorlar.', 'Dram, Müzik', 'Miles Teller, J.K. Simmons, Melissa Benoist', 'whiplash.jpg', '2026-05-04 15:22:54'),
(32, 'V for Vendetta', 'Geleceğin faşist İngiltere\'sinde, Guy Fawkes maskesi takan \"V\" adındaki bir özgürlük savaşçısı halkı isyana çağırır.', 'Aksiyon, Bilim Kurgu', 'Hugo Weaving, Natalie Portman, Rupert Graves', 'vforvendetta.jpg', '2026-05-04 15:22:54'),
(33, 'VOL-İ (WALL-E)', 'Gelecekte çöpe dönmüş ve terk edilmiş Dünya\'yı temizlemekle görevli yalnız bir robotun, başka bir robota aşık olup uzaya açılması.', 'Animasyon, Macera, Bilim Kurgu', 'Ben Burtt, Elissa Knight, Jeff Garlin', 'walle.jpg', '2026-05-04 15:22:54'),
(34, 'Beşinci Element (The Fifth Element)', '23. yüzyılda, sıradan bir taksi şoförü, dünyayı yaklaşan kozmik bir kötülükten kurtarması gereken gizemli bir kadına yardım eder.', 'Siberpunk, Bilim Kurgu, Aksiyon', 'Bruce Willis, Milla Jovovich, Gary Oldman', 'fifthelement.jpg', '2026-05-04 15:22:54');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `iletisim_mesajlari`
--

CREATE TABLE `iletisim_mesajlari` (
  `id` int(11) NOT NULL,
  `gonderen_ad` varchar(100) NOT NULL,
  `gonderen_eposta` varchar(100) NOT NULL,
  `mesaj` text NOT NULL,
  `tarih` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `iletisim_mesajlari`
--

INSERT INTO `iletisim_mesajlari` (`id`, `gonderen_ad`, `gonderen_eposta`, `mesaj`, `tarih`) VALUES
(1, 'Can Sezgi', 'can@example.com', 'Mükemmel bir site', '2026-05-04 15:10:07'),
(4, 'Hamza Hamzaoğlu', 'hh@msn.com', 'Napıyorsun', '2026-05-07 07:47:32');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `kullanicilar`
--

CREATE TABLE `kullanicilar` (
  `id` int(11) NOT NULL,
  `kullanici_adi` varchar(50) NOT NULL,
  `eposta` varchar(100) NOT NULL,
  `sifre` varchar(255) NOT NULL,
  `puan` int(11) DEFAULT 0,
  `rutbe` varchar(50) DEFAULT 'İzleyici'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `kullanicilar`
--

INSERT INTO `kullanicilar` (`id`, `kullanici_adi`, `eposta`, `sifre`, `puan`, `rutbe`) VALUES
(1, 'hakan', 'hakan@gmail.com', '$2y$10$h9jtWlJy0FRkeYrC5HwWgekzPRxlKjxAFKplcppYf3KJ1CzvFEJ4W', 70, 'İzleyici'),
(2, 'Hakan Özdemir', 'admin@gmail.com', '$2y$10$Hg2xAihfRNsMlA9vNBi5x.y8tlmvJ5wnaX89Xg3e6JKdggjIJhaY.', 10009, 'Admin'),
(3, 'Ahmet', 'ahmet@example.com', 'sahte_sifre_kodu', 4500, 'Puanix Duayeni'),
(4, 'Elif', 'elif@example.com', 'sahte_sifre_kodu', 3810, 'Puanix Duayeni'),
(5, 'Mert', 'mert@example.com', 'sahte_sifre_kodu', 3200, 'Puanix Duayeni'),
(6, 'Ayse', 'ayse@example.com', 'sahte_sifre_kodu', 1200, 'Puanix Duayeni'),
(7, 'Burak', 'burak@example.com', 'sahte_sifre_kodu', 450, 'Eleştirmen'),
(8, 'Zeynep', 'zeynep@example.com', 'sahte_sifre_kodu', 300, 'Eleştirmen'),
(9, 'Can', 'can@example.com', 'sahte_sifre_kodu', 120, 'Yazar'),
(10, 'Ceren', 'ceren@example.com', 'sahte_sifre_kodu', 80, 'Yazar'),
(11, 'Deniz', 'deniz@example.com', 'sahte_sifre_kodu', 45, 'İzleyici'),
(12, 'Emre', 'emre@example.com', 'sahte_sifre_kodu', 10, 'İzleyici'),
(13, 'Hakan', 'hakan@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 4500, 'Puanix Duayeni'),
(14, 'Ahmet', 'ahmet@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 120, 'Yazar'),
(15, 'Elif', 'elif@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 355, 'Yazar'),
(16, 'Can', 'can@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 15, 'İzleyici'),
(17, 'Zeynep', 'zeynep@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 2800, 'Puanix Duayeni'),
(18, 'Burak', 'burak@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 60, 'Yazar'),
(19, 'Ayşe', 'ayse@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 410, 'Eleştirmen'),
(20, 'Mert', 'mert@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 1100, 'Puanix Duayeni'),
(21, 'Ceren', 'ceren@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 35, 'İzleyici'),
(22, 'Deniz', 'deniz@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 250, 'Eleştirmen'),
(23, 'Emre', 'emre@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 85, 'Yazar'),
(24, 'Gizem', 'gizem@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 900, 'Puanix Duayeni'),
(25, 'Volkan', 'volkan@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 45, 'İzleyici'),
(26, 'Seda', 'seda@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 170, 'Eleştirmen'),
(27, 'Onur', 'onur@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 600, 'Puanix Duayeni'),
(28, 'Buse', 'buse@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 10, 'İzleyici'),
(29, 'Yasin', 'yasin@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 310, 'Eleştirmen'),
(30, 'Ece', 'ece@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 140, 'Yazar'),
(31, 'Kaan', 'kaan@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 55, 'Yazar'),
(32, 'İrem', 'irem@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 210, 'Eleştirmen'),
(33, 'Serkan', 'serkan@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 1900, 'Puanix Duayeni'),
(34, 'Aslı', 'asli@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 8, 'İzleyici'),
(35, 'Okan', 'okan@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 75, 'Yazar'),
(36, 'Melis', 'melis@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 480, 'Eleştirmen'),
(37, 'Tolga', 'tolga@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 3400, 'Puanix Duayeni'),
(38, 'Pelin', 'pelin@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 125, 'Yazar'),
(39, 'Ozan', 'ozan@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 290, 'Eleştirmen'),
(40, 'Ceyda', 'ceyda@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 20, 'İzleyici'),
(41, 'Gökhan', 'gokhan@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 850, 'Puanix Duayeni'),
(42, 'Damla', 'damla@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 95, 'Yazar'),
(43, 'Kemal', 'kemal@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 550, 'Puanix Duayeni'),
(44, 'Eda', 'eda@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 40, 'İzleyici'),
(45, 'Orhan', 'orhan@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 370, 'Eleştirmen'),
(46, 'Tuğçe', 'tugce@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 110, 'Yazar'),
(47, 'Umut', 'umut@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 1200, 'Puanix Duayeni'),
(48, 'Hande', 'hande@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 25, 'İzleyici'),
(49, 'Tarık', 'tarik@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 220, 'Eleştirmen'),
(50, 'Bahar', 'bahar@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 135, 'Yazar'),
(51, 'Barış', 'baris@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 760, 'Puanix Duayeni'),
(52, 'Cansu', 'cansu@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 50, 'Yazar'),
(53, 'Erkan', 'erkan@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 390, 'Eleştirmen'),
(54, 'Eylül', 'eylul@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 15, 'İzleyici'),
(55, 'Cengiz', 'cengiz@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 1055, 'Puanix Duayeni'),
(56, 'Merve', 'merve@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 85, 'Yazar'),
(57, 'Doğa', 'doga@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 280, 'Eleştirmen'),
(58, 'Sarp', 'sarp@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 5, 'İzleyici'),
(59, 'Kadir', 'kadir@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 670, 'Puanix Duayeni'),
(60, 'Tuğba', 'tugba@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 145, 'Yazar'),
(61, 'Cem', 'cem@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 490, 'Eleştirmen'),
(62, 'İlayda', 'ilayda@example.com', '$2y$10$x.jW.A9K.3J4/4.p.X5B2eG1A/Y2T7q/Q9.Z/Z5xK8.T/Z5xK8.T', 40, 'İzleyici'),
(63, 'Metin Özdemir', 'metin@gmail.com', '$2y$10$PDIm18ZuHnm6IawN0Dr.IOoQNWABaokiJkmQp8cbPPujq0IfvSPce', 20, 'İzleyici'),
(64, 'Şerif', 'serife@gmail.com', '$2y$10$wwRUXSkXysM57I5pZxJW0O/L3Po87evtIgRGplwhd4HsgyRdrQ6FS', 0, 'İzleyici'),
(65, 'Efe', 'efe@example.com', '$2y$10$SOq6H3c6XLS67hrH.i5X5ubjupIoWtGBN0TXCmitQxCwH2TiGOMdC', 0, 'İzleyici'),
(66, 'arda', 'arda@gmail.com', '$2y$10$m5h/422jsn0a7GOFuZZtK.xq8CZSb3mOhMYGa8Pntvr6AsZ/b1vV6', 10, 'İzleyici'),
(67, 'abcd', 'abcd@msn.com', '$2y$10$Pz8QZ8p/nYlfQC0.M9c5MOZxFl7mFfLbTFtO5B7NrXE7C/2kdv2T.', 10, 'İzleyici'),
(68, 'durkan', 'durkan@gmail.com', '$2y$10$ai77hPTX/O0uRtrJj6oHk.pyOSk4jMCw45QXXhsQZG.y8/JEZO1yO', 10, 'İzleyici'),
(69, 'deneme', 'deneme1@gmail.com', '$2y$10$xoMFhzfvnV7e6j5CEfoJ6.F7pvwx362ZbGYQCzTg/2Et3JttN3gO6', 0, 'İzleyici');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `yorumlar`
--

CREATE TABLE `yorumlar` (
  `id` int(11) NOT NULL,
  `film_id` int(11) NOT NULL,
  `kullanici_id` int(11) NOT NULL,
  `yorum_metni` text NOT NULL,
  `film_puani` tinyint(2) NOT NULL,
  `yorum_begeni_sayisi` int(11) DEFAULT 0,
  `tarih` datetime DEFAULT current_timestamp(),
  `spoiler_mi` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `yorumlar`
--

INSERT INTO `yorumlar` (`id`, `film_id`, `kullanici_id`, `yorum_metni`, `film_puani`, `yorum_begeni_sayisi`, `tarih`, `spoiler_mi`) VALUES
(1, 1, 1, 'a', 9, 1, '2026-05-04 13:31:16', 0),
(2, 2, 1, '\r\nMükemmel', 8, 0, '2026-05-04 13:47:33', 0),
(3, 2, 1, 'Mükemmel', 9, 0, '2026-05-04 13:51:40', 0),
(5, 2, 1, 'Mükemmel', 9, 0, '2026-05-04 13:51:56', 0),
(8, 3, 2, 'Muhteşem fakat adam öldü sonda', 10, 0, '2026-05-04 14:42:03', 1),
(9, 4, 3, 'Siberpunk temasını en iyi yansıtan filmlerden biri. Görsel efektler hala aşılmaz.', 10, 45, '2026-05-04 15:28:05', 0),
(10, 2, 4, 'Görsel bir şölen ama temposu biraz yavaştı. Müzikler harika.', 8, 34, '2026-05-04 15:28:05', 0),
(11, 9, 5, 'Gözyaşlarımı tutamadım. Zamanın göreceliliği üzerine muazzam bir iş.', 10, 28, '2026-05-04 15:28:05', 0),
(12, 12, 6, 'Fantastik edebiyatın gelmiş geçmiş en iyi sinema uyarlaması.', 10, 15, '2026-05-04 15:28:05', 0),
(13, 10, 7, 'Sonundaki topacın düşüp düşmediği hala aklımda... Mükemmel senaryo!', 9, 12, '2026-05-04 15:28:05', 1),
(14, 3, 8, 'Atmosferi çok karanlık ve boğucu ama sanatı için izlenir.', 8, 2, '2026-05-04 15:28:05', 0),
(15, 11, 9, 'Joker karakteri tek kelimeyle efsanevi bir performans.', 10, 55, '2026-05-04 15:28:05', 0),
(16, 13, 10, 'İlk kural: Kulüpten bahsetmemek... Ters köşesi çok iyiydi!', 9, 42, '2026-05-04 15:28:05', 1),
(17, 15, 11, 'Umut üzerine yapılmış en iyi film. Kesinlikle başyapıt.', 10, 9, '2026-05-04 15:28:05', 0),
(18, 16, 12, 'Mafya filmlerinin atası. Oyunculuklar ders niteliğinde.', 9, 1, '2026-05-04 15:28:05', 0),
(19, 19, 3, 'Zaman yolculuğu konulu en eğlenceli ve sıcak yapım.', 9, 60, '2026-05-04 15:28:05', 0),
(20, 20, 4, 'Are you not entertained?! Russel Crowe harika oynamış.', 9, 21, '2026-05-04 15:28:05', 0),
(21, 17, 5, 'Uzayda gerilimi iliklerinize kadar hissediyorsunuz.', 8, 14, '2026-05-04 15:28:05', 0),
(22, 21, 6, 'Tüm kahramanları bir arada görmek harika bir deneyimdi.', 8, 30, '2026-05-04 15:28:05', 0),
(23, 14, 7, 'Hayat bir kutu çikolata gibidir... Çok duygusal ve saf.', 10, 18, '2026-05-04 15:28:05', 0),
(24, 5, 36, 'Bu filmi kaç kere izledim bilmiyorum. Her seferinde aynı heyecan!', 10, 45, '2026-05-04 15:32:09', 0),
(25, 23, 37, 'Beklentimin çok altındaydı. Senaryo çok yavaş ilerliyor.', 4, 2, '2026-05-04 15:32:09', 0),
(26, 30, 44, 'Görsel efektler ve müzikler inanılmaz. Sinemada izlemek lazımdı.', 9, 32, '2026-05-04 15:32:09', 0),
(27, 11, 44, 'Sonundaki ters köşe beni benden aldı. Kimse böyle bir şey beklemiyordu.', 10, 58, '2026-05-04 15:32:09', 1),
(28, 11, 12, 'Oyunculuklar çok yapmacıktı. Zor bitirdim.', 3, 0, '2026-05-04 15:32:09', 0),
(29, 23, 28, 'Başyapıt demek az kalır. Yönetmen sanatını konuşturmuş.', 10, 120, '2026-05-04 15:32:09', 0),
(30, 3, 1, 'Vakit kaybı. Tavsiye etmiyorum.', 2, 1, '2026-05-04 15:32:09', 0),
(31, 8, 42, 'Karakter gelişimi çok zayıftı, başrolün neden öyle davrandığını anlayamadım.', 5, 8, '2026-05-04 15:32:09', 1),
(32, 33, 18, 'Tam bir pazar akşamı filmi. Çerezlik.', 7, 14, '2026-05-04 15:32:09', 0),
(33, 24, 41, 'Görüntü yönetmenine ödül verilmeli. Her sahne tablo gibi.', 9, 41, '2026-05-04 15:32:09', 0),
(34, 13, 12, 'Kötü karakter ana karakterden daha ilgi çekiciydi.', 8, 27, '2026-05-04 15:32:09', 0),
(35, 30, 18, 'Başlangıcı iyiydi ama sonunu bağlayamamışlar.', 6, 11, '2026-05-04 15:32:09', 0),
(36, 4, 56, 'Aksiyon sahneleri nefes kesiciydi, hiç sıkılmadım.', 9, 33, '2026-05-04 15:32:09', 0),
(37, 13, 29, 'Kitabını okuyanlar için tam bir hayal kırıklığı.', 4, 65, '2026-05-04 15:32:09', 0),
(38, 3, 16, 'O son sahnede gözyaşlarımı tutamadım.', 10, 89, '2026-05-04 15:32:09', 1),
(39, 31, 47, 'Kurgusu o kadar karmaşık ki ikinci kez izlemem gerekti.', 8, 19, '2026-05-04 15:32:09', 0),
(40, 29, 3, 'Diyaloglar çok yapay, kimse gerçek hayatta böyle konuşmaz.', 3, 5, '2026-05-04 15:32:09', 0),
(41, 7, 11, 'Müzikleri hala telefonumda çalma listemde.', 10, 52, '2026-05-04 15:32:09', 0),
(42, 34, 43, 'Çok karanlık çekilmiş, ekranda ne olduğunu zar zor gördüm.', 5, 12, '2026-05-04 15:32:09', 0),
(43, 2, 5, 'Stoik bir felsefesi var, derin düşündürüyor.', 9, 44, '2026-05-04 15:32:09', 0),
(44, 32, 32, 'Fikir güzel ama işleniş kötü.', 6, 7, '2026-05-04 15:32:09', 0),
(45, 9, 44, 'Yönetmenin en iyi filmi kesinlikle bu.', 10, 22, '2026-05-04 15:32:09', 0),
(46, 16, 30, 'Klasik klişelerle dolu bir senaryo. Yenilik yok.', 4, 3, '2026-05-04 15:32:09', 0),
(47, 13, 24, 'Her yaştan insanın izlemesi gereken bir modern masal.', 9, 15, '2026-05-04 15:32:09', 0),
(48, 29, 31, 'İzle ve unut. Akılda kalıcı hiçbir yanı yok.', 5, 2, '2026-05-04 15:32:09', 0),
(49, 21, 8, 'Atmosferi sizi anında içine çekiyor.', 9, 38, '2026-05-04 15:32:09', 0),
(50, 24, 14, 'Ana karakterin ölmesi çok dramatikti.', 8, 70, '2026-05-04 15:32:09', 1),
(51, 4, 3, 'Şişirilmiş bir balon. Puanı bu kadar yüksek olmamalı.', 3, 110, '2026-05-04 15:32:09', 0),
(52, 27, 35, 'İyi ki sinemada izlemişim, ses tasarımı müthişti.', 9, 21, '2026-05-04 15:32:09', 0),
(53, 11, 24, 'Filmin yarısında uyuyakaldım.', 2, 4, '2026-05-04 15:32:09', 0),
(54, 33, 62, 'Süresi çok uzundu, rahatlıkla 40 dakika kesilebilirdi.', 6, 17, '2026-05-04 15:32:09', 0),
(55, 30, 18, 'Sanat yönetimi ve kostümler muazzam.', 8, 9, '2026-05-04 15:32:09', 0),
(56, 6, 33, 'Filmin mesajını çok göze sokmuşlar, daha incelikli olabilirdi.', 5, 6, '2026-05-04 15:32:09', 0),
(57, 4, 61, 'Ailecek izlenebilecek sıcak bir hikaye.', 8, 14, '2026-05-04 15:32:09', 0),
(58, 34, 27, 'Tarihi gerçeklerden çok sapmışlar.', 4, 25, '2026-05-04 15:32:09', 0),
(59, 19, 52, 'Gelecek vizyonu tüyler ürpertici.', 9, 31, '2026-05-04 15:32:09', 0),
(60, 30, 50, 'Bir sahne var ki sinema tarihine geçer.', 10, 56, '2026-05-04 15:32:09', 0),
(61, 28, 42, 'Mantık hatalarıyla doluydu, izlerken çok güldüm.', 3, 12, '2026-05-04 15:32:09', 0),
(62, 2, 15, 'Felsefi altyapısı çok sağlam, üzerine saatlerce tartışılır.', 10, 49, '2026-05-04 15:32:09', 0),
(63, 8, 21, 'Oyunculuklar filmi kurtarmış.', 7, 10, '2026-05-04 15:32:09', 0),
(64, 31, 13, 'Bence bu yılın en iyi işi. Net.', 10, 24, '2026-05-04 15:32:09', 0),
(65, 13, 15, 'Gerilmekten tırnaklarımı yedim!', 9, 18, '2026-05-04 15:32:09', 0),
(66, 9, 54, 'Yan karakterler çok karton kalmış, derinlik yok.', 6, 8, '2026-05-04 15:32:09', 0),
(67, 10, 55, 'Final sahnesi aklımdan çıkmıyor.', 10, 40, '2026-05-04 15:32:09', 0),
(68, 10, 60, 'Gereksiz şiddet içeriyordu.', 4, 3, '2026-05-04 15:32:09', 0),
(69, 26, 17, 'Tam bir hayal kırıklığı...', 2, 0, '2026-05-04 15:32:09', 0),
(70, 19, 19, 'Mükemmel bir sistem eleştirisi.', 9, 62, '2026-05-04 15:32:09', 0),
(71, 7, 26, 'Görsel efektler sırıtmış, çok ucuz duruyor.', 4, 5, '2026-05-04 15:32:09', 0),
(72, 11, 34, 'Şiddetle tavsiye ederim!', 10, 11, '2026-05-04 15:32:09', 0),
(73, 12, 62, 'Kahvenizi alın ve sadece arkanıza yaslanın.', 8, 8, '2026-05-04 15:32:09', 0),
(74, 2, 1, 'Yaratık Çıktığında Çok Korktuk', 10, 0, '2026-05-04 18:16:21', 1),
(76, 15, 63, 'o kadar da ilgi çekici gelmedi', 5, 0, '2026-05-04 18:36:06', 0),
(78, 1, 63, 'Yıldız Savaşlarına Bayılıyorum', 7, 0, '2026-05-05 00:36:17', 0),
(80, 3, 66, 'bok gibiydi', 1, 0, '2026-05-07 10:10:32', 0),
(81, 16, 67, 'Sürükleyici bir film', 8, 0, '2026-05-07 10:44:31', 0);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `yorum_begenileri`
--

CREATE TABLE `yorum_begenileri` (
  `id` int(11) NOT NULL,
  `kullanici_id` int(11) NOT NULL,
  `yorum_id` int(11) NOT NULL,
  `tarih` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `yorum_begenileri`
--

INSERT INTO `yorum_begenileri` (`id`, `kullanici_id`, `yorum_id`, `tarih`) VALUES
(5, 63, 1, '2026-05-04 21:35:22'),
(6, 2, 73, '2026-05-04 21:40:14');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `filmler`
--
ALTER TABLE `filmler`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `iletisim_mesajlari`
--
ALTER TABLE `iletisim_mesajlari`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `kullanicilar`
--
ALTER TABLE `kullanicilar`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `yorumlar`
--
ALTER TABLE `yorumlar`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `yorum_begenileri`
--
ALTER TABLE `yorum_begenileri`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kullanici_id` (`kullanici_id`,`yorum_id`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `filmler`
--
ALTER TABLE `filmler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- Tablo için AUTO_INCREMENT değeri `iletisim_mesajlari`
--
ALTER TABLE `iletisim_mesajlari`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Tablo için AUTO_INCREMENT değeri `kullanicilar`
--
ALTER TABLE `kullanicilar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- Tablo için AUTO_INCREMENT değeri `yorumlar`
--
ALTER TABLE `yorumlar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- Tablo için AUTO_INCREMENT değeri `yorum_begenileri`
--
ALTER TABLE `yorum_begenileri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
