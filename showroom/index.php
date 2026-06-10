<?php
$mobil = [
    [
    "nama" => "BMW M4",
    "harga" => "Rp 4.000.000 / Hari",
    "gambar" => "bmw-m4.jpg",
    "deskripsi" => "Mobil sport premium dengan performa tinggi dan handling presisi.",
    "website" => "https://www.oto.com/mobil-baru/bmw/m4-coupe/spesifikasi",
    ],
    [
        "nama" => "PORSCHE PANAMERA TURBO",
        "harga" => "Rp 5.000.000 / Hari",
        "gambar" => "panamera-turbo.jpg",
        "deskripsi" => "Sedan sport mewah dengan tenaga besar dan interior premium.",
        "website" => "https://moladin.com/mobil-baru/porsche/porsche-panamera/spesifikasi",
    ],
    [
        "nama" => "CHEVROLET CAMARO",
        "harga" => "Rp 3.500.000 / Hari",
        "gambar" => "camaro.jpg",
        "deskripsi" => "Muscle car Amerika dengan desain agresif dan suara mesin khas.",
        "website" => "https://www.zigwheels.co.id/mobil-baru/chevrolet/camaro/",
    ],
    [
        "nama" => "LAMBORGHINI HURACAN",
        "harga" => "Rp 7.000.000 / Hari",
        "gambar" => "huracan.jpg",
        "deskripsi" => "Supercar Italia dengan akselerasi luar biasa dan desain futuristik.",
        "website" => "https://www.oto.com/mobil-baru/lamborghini/huracan/spesifikasi",
    ],
    [
        "nama" => "FERRARI F8 TRIBUTO",
        "harga" => "Rp 6.000.000 / Hari",
        "gambar" => "ferrari-f8.jpg",
        "deskripsi" => "Ferrari bermesin V8 dengan performa balap dan kemewahan maksimal.",
        "website" => "https://www.oto.com/mobil-baru/ferrari/f8-tributo/spesifikasi",
    ],
    [
        "nama" => "MERCEDES AMG GT",
        "harga" => "Rp 6.000.000 / Hari",
        "gambar" => "mercedes-amg-gt.jpg",
        "deskripsi" => "Sport car Jerman dengan desain elegan dan tenaga besar.",
        "website" => "https://www.oto.com/mobil-baru/mercedes-benz/amg-gt/spesifikasi",
    ],
    [
        "nama" => "AUDI R8",
        "harga" => "Rp 3.500.000 / Hari",
        "gambar" => "Audi-R8.jpg",
        "deskripsi" => "Supercar Audi dengan mesin V10 dan sistem quattro.",
        "website" => "https://moladin.com/mobil-baru/audi/audi-r8/spesifikasi",
    ],
    [
        "nama" => "NISSAN GT-R R35",
        "harga" => "Rp 4.200.000 / Hari",
        "gambar" => "NISSAN-GT-R-R35.jpg",
        "deskripsi" => "Godzilla dari Jepang dengan performa luar biasa di segala kondisi.",
        "website" => "https://www.doktermobil.com/nissan-gt-r-r35/",
    ],
    [
        "nama" => "TOYOTA SUPRA GR",
        "harga" => "Rp 3.100.000 / Hari",
        "gambar" => "supra.jpg",
        "deskripsi" => "Mobil sport modern dengan desain agresif dan performa impresif.",
        "website" => "https://www.oto.com/mobil-baru/toyota/supra/spesifikasi",
    ],
    [
        "nama" => "FORD MUSTANG GT",
        "harga" => "Rp 5.900.000 / Hari",
        "gambar" => "mustang-gt.jpg",
        "deskripsi" => "Legenda muscle car Amerika dengan mesin V8 bertenaga.",
        "website" => "https://www.autoevolution.com/ford/mustang/",
    ],
    [
        "nama" => "BENTLEY CONTINENTAL GT",
        "harga" => "Rp 4.900.000 / Hari",
        "gambar" => "bentley-continental-gt.jpg",
        "deskripsi" => "Grand tourer mewah dengan performa tinggi dan kabin eksklusif.",
        "website" => "https://www.oto.com/mobil-baru/bentley/continental/spesifikasi",
    ],
    [
    "nama" => "ROLLS ROYCE GHOST",
    "harga" => "Rp 9.000.000 / Hari",
    "gambar" => "rolls-royce-ghost.jpg",
    "deskripsi" => "Luxury car tertinggi dari rolls-royce yang ultra 
    mewah dengan kenyamanan terbaik di dunia.",
    "website" => "https://www.oto.com/mobil-baru/rolls-royce/ghost/spesifikasi",
],
[
    "nama" => "MCLAREN 720S",
    "harga" => "Rp 8.000.000 / Hari",
    "gambar" => "mclaren-720.jpg",
    "deskripsi" => "Supercar ringan dengan akselerasi brutal dan desain aerodinamis.",
    "website" => "https://www.oto.com/mobil-baru/mclaren/720s/spesifikasi",
],
[
    "nama" => "MERCEDES MAYBACH S-CLASS",
    "harga" => "Rp 6.500.000 / Hari",
    "gambar" => "maybach.jpg",
    "deskripsi" => "Luxury car tertinggi dari Mercedes-benz dengan kenyamanan dan keamanan
     tingkat tinggi",
     "website" => "https://www.oto.com/mobil-baru/mercedes-benz/maybach-s-class/spesifikasi",
],
[
    "nama" => "HONDA CIVIC TYPE R",
    "harga" => "Rp 2.500.000 / Hari",
    "gambar" => "civic-type-r.jpg",
    "deskripsi" => "Sport car asal jepang yang memiliki performa tinggi dengan konsumsi bbm 
    yang tetap irit di jalanan perkotaan kota",
    "website" => "https://www.honda-indonesia.com/civic-type-r",
],

];
?>

<div id="opening">
    <video autoplay muted id="introVideo">
        <source src="openingweb.mp4" type="video/mp4">
    </video>
</div>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RAFF SPEED GARAGE</title>
    <link rel="stylesheet" href="style.css">
</head>

<a href="#home" class="back-top">↑</a>

<script>
let prevScrollPos = window.pageYOffset;

window.onscroll = function() {
    let currentScrollPos = window.pageYOffset;

    if (prevScrollPos > currentScrollPos) {
        document.querySelector(".navbar").style.top = "0";
    } else {
        document.querySelector(".navbar").style.top = "-80px";
    }

    prevScrollPos = currentScrollPos;
}
</script>


<body>

<nav class="navbar">
    <ul>
        <li><a href="#home">Home</a></li>
        <li><a href="#mobil">Daftar Mobil</a></li>
        <li><a href="#about">Tentang Kami</a></li>
        <li><a href="#contact">Kontak</a></li>
        <li><a href="https://wa.me/6283843388463?text=Halo%20RAFF%20SPEED%20GARAGE,%20saya%20tertarik%20dengan%20jasa%20rental%20mobil." target="_blank">WhatsApp</a></li>
    </ul>
</nav>

<div class="fab-container">
    <link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <div id="socialButtons" class="social-buttons">

        <a href="https://wa.me/6283843388463" class="social-btn whatsapp">
    <i class="fab fa-whatsapp"></i>
</a>

<a href="https://instagram.com/naufal_raffi_fzn" class="social-btn instagram">
    <i class="fab fa-instagram"></i>

<a href="https://maps.app.goo.gl/rUTBvREnJqv45a4W8"
   target="_blank"
   class="social-btn lokasi">
   📍
</a>
    </div>

    <img src="logoshowroom.jpeg"
         alt="RAFF Logo"
         class="fab-logo"
         onclick="toggleFab()">

</div>

<header>
    <img src="logoshowroom.jpeg"alt="RAFF Premium Car Rental" class="logo-header">
</header>

<section class="hero" id="home">
    <video autoplay muted loop playsinline class="hero-video">
        <source src="openingweb.mp4" type="openingweb.mp4">
    </video>

    <div class="hero-content">
    </div>
</section>

<section class="container" id="mobil">

    <?php foreach($mobil as $m): ?>

<div class="card">

    <img src="<?= $m['gambar']; ?>" alt="<?= $m['nama']; ?>">

    <div class="content">
        <h3><?= $m['nama']; ?></h3>
        <p><?= $m['deskripsi']; ?></p>
        <h4><?= $m['harga']; ?></h4>

        <div class="button-group">
    <a href="<?= $m['website']; ?>" 
       class="btn-detail" 
       target="_blank"
       onclick="event.stopPropagation();">
       Detail Mobil
    </a>

    <a href="https://wa.me/6283843388463?text=Halo%20Admin%20RAFF%20SPEED%20GARAGE%0A%0ASaya%20ingin%20menyewa:%20<?= urlencode($m['nama']); ?>%0AHarga:%20<?= urlencode($m['harga']); ?>%0A%0AMohon%20informasi%20ketersediaan%20unit."
   class="btn-sewa"
   target="_blank">
   Sewa Sekarang
</a>
        </div>
     </div>
</div>

<?php endforeach; ?>
</section>


<section class="about" id="about">

    <h2>RAFF SPEED GARAGE</h2>

    <p>
        Raff Speed Garage adalah tempat penyewaan mobil sport yang memiliki berbagai mobil untuk disewakan
        mulai dari mobil yang berasal dari pabrikan Jepang-Eropa-Amerika dengan banyak pilihan merek mobil
        yang dapat anda sewa.
    </p>

    <p>
        Dengan berbagai macam pilihan mobil sport anda dapat menentukan mobil mana yang cocok dan juga
        nyaman untuk anda kendarai. Kami juga menyediakan mobil LUXURY car untuk anda yang menginginkan
        sensasi berkendara yang nyaman dan kemewahan.
    </p>

    <p>
        RAFF SPEED GARAGE adalah tempat penyewaan mobil yang terfokus pada mobil sport dan luxury car.
        Tujuannya adalah memberikan pengalaman mengendarai mobil impian yang belum pernah dirasakan sebelumnya.
    </p>
</section>

<section class="visi-misi">
    <div class="box">
        <h2>VISI</h2>
        <p>
            Berbeda dengan penyewaan mobil pada umumnya.
            kami menyediakan jasa sewa
            Luxurycar dan Sportcar untuk anda agar bisa merasakan sensasi mobil 
            impian yang sebelumnya mustahil dan juga untuk dirasakan.
            kami berkomitmen Menjadi penyedia layanan rental mobil sport dan luxury terbaik di 
            Indonesia dengan pelayanan premium dan pengalaman berkendara yang tak terlupakan.
        </p>
    </div>

    <div class="box">
        <h2>MISI</h2>
        <ul>
            <li>Menyediakan mobil sport & luxury terbaik dan terawat.</li>
            <li>Memberikan pelayanan cepat, aman, dan profesional.</li>
            <li>Memberikan pengalaman berkendara premium bagi pelanggan.</li>
            <li>Mengutamakan kepuasan dan kepercayaan pelanggan.</li>
        </ul>
    </div>
</section>

<section class="stats">

    <div class="stat-box">
        <h2>10K+</h2>
        <p>Mobil Tersewakan</p>
    </div>

    <div class="stat-box">
        <h2>98%</h2>
        <p>Kepuasan Pelanggan</p>
    </div>

    <div class="stat-box">
        <h2>15+</h2>
        <p>Tahun Pengalaman</p>
    </div>

    <div class="stat-box">
        <h2>24/7</h2>
        <p>Layanan Konsultasi</p>
    </div>

</section>


<section class="contact" id="contact">

    <div class="contact-wrapper">

        <img src="logoshowroom.jpeg" class="logo-kiri" alt="Logo Raff">

        <div class="contact-content">
            <h2>Hubungi Kami</h2>

            <div class="contact-info">
                <p>📍 Alamat: Jl. Raya Solo - Karanganyar No. 123, Jawa Tengah</p>
                <p>📞 WhatsApp Admin : 083843388463</p>
                <p>📧 Email: raffspeedgarage@gmail.com</p>
                <p>🕒 Jam Operasional: Senin - Sabtu (08.00 - 17.00 WIB)</p>
            </div>
        </div>

        <img src="logoshowroom.jpeg" class="logo-kanan" alt="Logo Raff">

    </div>

</section>


<footer>
    <p>&copy; 2026 Raff SPEED GARAGE | All Rights Reserved</p>
</footer>

<script>
function toggleFab() {
    document
        .getElementById("socialButtons")
        .classList
        .toggle("active");
}
</script>

</body>
</html>