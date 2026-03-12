<?php
$pageTitle = 'Home';
require_once __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container hero-content">
        <div>
            <h1>Travel Antar Kota & Airport yang Nyaman</h1>
            <p>Pesan kursi travel Anda dalam hitungan menit. Rute populer, armada terbaik, dan live tracking.</p>
            <a class="btn" href="<?= BASE_URL ?>/jadwal.php">Lihat Jadwal</a>
        </div>
        <form class="search-card" action="jadwal.php" method="GET">
            <h3>Cari Travel</h3>
            <label>Asal<input type="text" name="asal" placeholder="Bandung"></label>
            <label>Tujuan<input type="text" name="tujuan" placeholder="Soekarno Hatta"></label>
            <label>Tanggal<input type="date" name="tanggal"></label>
            <button type="submit" class="btn secondary">Cari Sekarang</button>
        </form>
    </div>
</section>
<section class="container section">
    <h2>Rute Populer</h2>
    <div class="cards three">
        <article class="card"><h3>Bandung → Soetta</h3><p>Mulai dari Rp150.000</p></article>
        <article class="card"><h3>Jakarta → Bandung</h3><p>Mulai dari Rp120.000</p></article>
        <article class="card"><h3>Bogor → Halim</h3><p>Mulai dari Rp110.000</p></article>
    </div>
</section>
<section class="container section">
    <h2>Kenapa Memilih Kami?</h2>
    <div class="cards three">
        <article class="card"><h3>Booking Cepat</h3><p>Proses booking online yang sederhana dan aman.</p></article>
        <article class="card"><h3>Kursi Nyaman</h3><p>Pilih kursi favorit secara visual sebelum berangkat.</p></article>
        <article class="card"><h3>Live Tracking</h3><p>Lacak kendaraan Anda secara realtime.</p></article>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
