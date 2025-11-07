@extends('layouts.app')
@section('content')
<h2 class="text-center mb-4 fw-bold">Kontak Saya</h2>

<div class="mb-4">
    <p><strong>HP:</strong> <a href="https://wa.me/6285701515313" target="_blank" class="text-success">085701515313</a></p>
    <p><strong>Email:</strong> <a href="mailto:muhamadrofinurdin97@gmail.com" class="text-primary">muhamadrofinurdin97@gmail.com</a></p>
</div>

<h4 class="fw-semibold mb-3">Hubungi Saya</h4>
<form onsubmit="return sendToWhatsApp();">
    <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" id="nama" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Nomor HP</label>
        <input type="text" id="hp" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" id="email" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Pesan</label>
        <textarea id="pesan" rows="4" class="form-control" required></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Kirim pesan</button>
</form>

<script>
function sendToWhatsApp() {
    const nama = document.getElementById('nama').value;
    const hp = document.getElementById('hp').value;
    const email = document.getElementById('email').value;
    const pesan = document.getElementById('pesan').value;
    const nomor = '6285701515313';
    const text = `Nama: ${nama}%0AHP: ${hp}%0AEmail: ${email}%0APesan: ${pesan}`;
    window.open(`https://wa.me/${nomor}?text=${text}`, '_blank');
    return false;
}
</script>
@endsection
</html>
