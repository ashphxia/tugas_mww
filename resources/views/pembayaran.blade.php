@extends('layouts.portal')

@section('title', 'Pembayaran')
@section('heading', 'Pembayaran biaya formulir')
@section('crumb', 'Pembayaran')
@section('lead', 'Kirim pembayaran ke nomor di bawah, lalu unggah bukti pembayaran Anda.')

@section('content')
@php $sudahUpload = (bool) ($pembayaran && $pembayaran->path); @endphp

<div class="grid-2">
    <div>
        <section class="card">
            <div class="card-head">
                <h2>Biaya formulir</h2>
                <span class="badge">{{ $sudahUpload ? 'Bukti diunggah' : 'Menunggu bukti' }}</span>
            </div>

            <p class="sub">Kirim uang ke nomor</p>
            <div class="va" id="nomor-tujuan" data-nomor="081290801907">0812 9080 1907</div>
            <button type="button" class="btn btn-ghost btn-sm" id="salin">Salin nomor</button>

            <dl class="data" style="margin-top: 16px;">
                <dt>Bukti pembayaran</dt>
                <dd>{{ $sudahUpload ? 'Sudah diunggah' : 'Belum diunggah' }}</dd>
            </dl>
        </section>

        <section class="card">
            <h2>Bukti pembayaran</h2>

            <form method="POST" action="{{ route('store.pembayaran') }}" enctype="multipart/form-data">
                @csrf

                @if ($sudahUpload)
                    <div class="ok-box">✅ Bukti pembayaran sudah diupload.</div>

                    <p class="sub">Bukti saat ini:</p>
                    <img class="thumb" src="{{ asset('storage/' . $pembayaran->path) }}" alt="Bukti pembayaran">

                    <p class="sub">Ingin mengganti bukti? Upload file baru di bawah ini:</p>
                @endif

                <div class="field">
                    <label for="bukti">Bukti Pembayaran (jpg/png, max 2MB)</label>
                    <input type="file" name="bukti" id="bukti" accept="image/*" required>
                    @error('bukti')
                        <span class="err">{{ $message }}</span>
                    @enderror
                </div>

                <div class="actions">
                    <a href="{{ route('dashboard') }}" class="btn btn-ghost">Kembali</a>
                    <button type="submit" class="btn btn-dark">{{ $sudahUpload ? 'Ganti Bukti' : 'Upload' }}</button>
                </div>
            </form>
        </section>
    </div>

    <aside>
        <div class="note">
            <span class="tag">Format</span>
            <p>Unggah foto atau tangkapan layar bukti pembayaran. Format jpg/png, maksimal 2MB.</p>
        </div>

        <div class="note">
            <span class="tag">Ruangan</span>
            <p>Ruangan seleksi ditentukan otomatis setelah bukti diunggah, lalu tampil di Beranda.</p>
        </div>

        <div class="note">
            <span class="tag">Salah unggah</span>
            <p>Unggah file baru untuk mengganti bukti sebelumnya.</p>
        </div>
    </aside>
</div>

<script>
    document.getElementById('salin').addEventListener('click', function () {
        var tombol = this;
        var nomor = document.getElementById('nomor-tujuan').dataset.nomor;
        var selesai = function () {
            tombol.textContent = 'Tersalin';
            setTimeout(function () { tombol.textContent = 'Salin nomor'; }, 1500);
        };

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(nomor).then(selesai);
        } else {
            var t = document.createElement('textarea');
            t.value = nomor;
            document.body.appendChild(t);
            t.select();
            try { document.execCommand('copy'); selesai(); } catch (e) {}
            document.body.removeChild(t);
        }
    });
</script>
@endsection
