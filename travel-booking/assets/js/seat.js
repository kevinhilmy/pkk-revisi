let selectedSeat = null;

async function loadSeats() {
  const jadwalId = document.getElementById('jadwalId')?.value;
  if (!jadwalId) return;
  const res = await fetch(`api/get_kursi.php?jadwal_id=${jadwalId}`);
  const seats = await res.json();
  const grid = document.getElementById('seatGrid');
  grid.innerHTML = seats.map(s => `<div class="seat ${s.status}" data-seat="${s.nomor_kursi}">${s.nomor_kursi}</div>`).join('');

  grid.querySelectorAll('.seat.available').forEach(el => {
    el.addEventListener('click', () => {
      grid.querySelectorAll('.seat').forEach(s => s.classList.remove('selected'));
      el.classList.add('selected');
      selectedSeat = el.dataset.seat;
    });
  });
}

document.getElementById('submitBooking')?.addEventListener('click', async () => {
  const jadwalId = document.getElementById('jadwalId').value;
  if (!selectedSeat) return alert('Pilih kursi terlebih dahulu');
  const form = new FormData();
  form.append('jadwal_id', jadwalId);
  form.append('kursi', selectedSeat);
  const res = await fetch('api/booking.php', { method: 'POST', body: form });
  const data = await res.json();
  if (data.success) {
    alert(`Booking berhasil! ID: ${data.booking_id}`);
    window.location.href = 'dashboard.php';
  } else {
    alert(data.message || 'Booking gagal');
    loadSeats();
  }
});

loadSeats();
