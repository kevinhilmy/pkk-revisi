async function loadJadwal() {
  const params = new URLSearchParams(window.location.search);
  const res = await fetch(`api/get_jadwal.php?${params.toString()}`);
  const data = await res.json();
  const container = document.getElementById('jadwalContainer');
  if (!container) return;
  container.innerHTML = data.map(item => `
    <article class="card">
      <h3>${item.asal} → ${item.tujuan}</h3>
      <p>${item.jam.slice(0,5)} | Rp${Number(item.harga).toLocaleString('id-ID')}</p>
      <p>${item.tanggal} - ${item.nama_mobil}</p>
      <a href="booking.php?jadwal_id=${item.id}" class="btn">Book Now</a>
    </article>
  `).join('') || '<p>Tidak ada jadwal ditemukan.</p>';
}
loadJadwal();
