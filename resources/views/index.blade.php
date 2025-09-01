@extends('app')
@section('content')
<div class="card shadow">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Kalkulator Bangun Ruang</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('hitung') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="bangun" class="form-label">Pilih Bangun Ruang</label>
                <select name="bangun" id="bangun" class="form-select" onchange="tampilkanInput()">
                    <option value="">-- Pilih --</option>
                    <option value="kubus">Kubus</option>
                    <option value="balok">Balok</option>
                    <option value="bola">Bola</option>
                    <option value="tabung">Tabung</option>
                    <option value="kerucut">Kerucut</option>
                    <option value="limas_segiempat">Limas Segiempat</option>
                </select>
            </div>

            <div id="input-fields"></div>

            <button type="submit" class="btn btn-success">Hitung</button>
        </form>
    </div>
</div>

<script>
function tampilkanInput() {
    const bangun = document.getElementById('bangun').value;
    const div = document.getElementById('input-fields');
    div.innerHTML = '';

    if (bangun === 'kubus') {
        div.innerHTML = `
            <div class="mb-3">
                <label>Sisi</label>
                <input type="number" name="sisi" class="form-control" required step="any">
            </div>
        `;
    } else if (bangun === 'balok') {
        div.innerHTML = `
            <div class="mb-3">
                <label>Panjang</label>
                <input type="number" name="panjang" class="form-control" required step="any">
            </div>
            <div class="mb-3">
                <label>Lebar</label>
                <input type="number" name="lebar" class="form-control" required step="any">
            </div>
            <div class="mb-3">
                <label>Tinggi</label>
                <input type="number" name="tinggi" class="form-control" required step="any">
            </div>
        `;
    } else if (bangun === 'bola') {
        div.innerHTML = `
            <div class="mb-3">
                <label>Jari-jari</label>
                <input type="number" name="jari_jari" class="form-control" required step="any">
            </div>
        `;
    } else if (bangun === 'tabung') {
        div.innerHTML = `
            <div class="mb-3">
                <label>Jari-jari</label>
                <input type="number" name="jari_jari" class="form-control" required step="any">
            </div>
            <div class="mb-3">
                <label>Tinggi</label>
                <input type="number" name="tinggi" class="form-control" required step="any">
            </div>
        `;
    } else if (bangun === 'kerucut') {
        div.innerHTML = `
            <div class="mb-3">
                <label>Jari-jari</label>
                <input type="number" name="jari_jari" class="form-control" required step="any">
            </div>
            <div class="mb-3">
                <label>Tinggi</label>
                <input type="number" name="tinggi" class="form-control" required step="any">
            </div>
        `;
    } else if (bangun === 'limas_segiempat') {
        div.innerHTML = `
            <div class="mb-3">
                <label>Panjang Alas</label>
                <input type="number" name="panjang_alas" class="form-control" required step="any">
            </div>
            <div class="mb-3">
                <label>Lebar Alas</label>
                <input type="number" name="lebar_alas" class="form-control" required step="any">
            </div>
            <div class="mb-3">
                <label>Tinggi Limas</label>
                <input type="number" name="tinggi_limas" class="form-control" required step="any">
            </div>
        `;
    }
}
</script>
@endsection
