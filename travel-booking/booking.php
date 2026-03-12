<?php
require_once __DIR__ . '/includes/config.php';
require_login();
$jadwalId = isset($_GET['jadwal_id']) ? (int) $_GET['jadwal_id'] : 0;
$pageTitle = 'Booking Kursi';
require_once __DIR__ . '/includes/header.php';
?>
<section class="container section">
    <h1>Pilih Kursi</h1>
    <input type="hidden" id="jadwalId" value="<?= $jadwalId ?>">
    <div class="seat-wrapper">
        <p class="driver">Driver Seat</p>
        <div id="seatGrid" class="seat-grid"></div>
    </div>
    <div class="seat-legend">
        <span class="legend available"></span>Tersedia
        <span class="legend booked"></span>Terisi
        <span class="legend selected"></span>Dipilih
    </div>
    <button id="submitBooking" class="btn">Konfirmasi Booking</button>
</section>
<section class="container section">
    <h2>Live Lokasi Kendaraan (Dummy)</h2>
    <div id="map"></div>
</section>
<script src="<?= BASE_URL ?>/assets/js/seat.js"></script>
<script src="<?= BASE_URL ?>/assets/js/location.js"></script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
