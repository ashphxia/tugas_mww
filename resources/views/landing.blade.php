<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Penerimaan Mahasiswa Baru - Universitas Nurdin Hamzah</title>
    <style>
        :root {
            --bg: #d9d9d9;
            --band-a: #e4e4e4;
            --band-b: #cfcfcf;
            --band-c: #bdbdbd;
            --panel: #c2c2c2;
            --field: #ececec;
            --ink: #1d1d1d;
            --muted: #5b5b5b;
            --line: #9b9b9b;
            --dark: #4b4b4b;
            --bar: #f3f3f3;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0; background: var(--bg); color: var(--ink);
            font: 14px/1.6 system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }
        a { color: inherit; }
        .wrap { max-width: 1100px; margin: 0 auto; padding: 0 24px; }

        /* Header */
        .top { position: sticky; top: 0; z-index: 10; background: var(--bar); border-bottom: 1px solid var(--line); }
        .top .wrap { display: flex; align-items: center; justify-content: space-between; gap: 16px; min-height: 60px; }
        .brand { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .logo {
            width: 38px; height: 38px; border-radius: 50%; background: var(--panel);
            display: grid; place-items: center; font-size: 8px; font-weight: 700; color: var(--muted);
        }
        .brand-name { font-size: 12px; font-weight: 700; line-height: 1.2; }
        .brand-sub { font-size: 11px; color: var(--muted); font-weight: 400; }
        .menu { display: flex; gap: 22px; font-size: 13px; font-weight: 500; }
        .menu a { text-decoration: none; }
        .menu a:hover { text-decoration: underline; }
        .top-actions { display: flex; gap: 8px; align-items: center; }
        .top-actions form { margin: 0; }

        /* Tombol */
        .btn {
            display: inline-block; padding: 8px 16px; border: 0; border-radius: 4px;
            font: inherit; font-weight: 600; cursor: pointer; text-decoration: none; font-size: 13px;
        }
        .btn-ghost { background: #b0b0b0; color: var(--ink); }
        .btn-dark { background: var(--dark); color: #fff; }

        /* Section umum */
        .band { padding: 52px 0; }
        .sec-title { font-size: 24px; line-height: 1.25; margin: 0 0 8px; }
        .sec-sub { margin: 0; color: var(--muted); }
        .tile { background: var(--panel); border-radius: 6px; padding: 16px; }
        .tile .no { font-size: 12px; font-weight: 700; color: var(--muted); }
        .tile h3 { margin: 2px 0 4px; font-size: 15px; }
        .tile p { margin: 0; font-size: 12px; color: var(--muted); }
        .tile-head { display: flex; justify-content: space-between; align-items: center; gap: 8px; }
        .tile-head h3 { margin: 0; }
        .badge {
            display: inline-block; padding: 2px 8px; border-radius: 3px; background: var(--field);
            font-size: 10px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; white-space: nowrap;
        }
        .badge.on { background: var(--dark); color: #fff; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap: 12px; }

        /* Hero */
        .hero { background: var(--band-a); }
        .hero-grid { display: grid; grid-template-columns: 1.1fr 1fr; gap: 32px; align-items: center; }
        .chip {
            display: inline-block; padding: 4px 12px; border-radius: 99px; background: var(--field);
            font-size: 12px; margin-bottom: 14px; border: 1px solid var(--line);
        }
        .hero h1 { font-size: 34px; line-height: 1.15; margin: 0 0 12px; text-transform: uppercase; }
        .hero p { margin: 0; color: var(--muted); max-width: 52ch; }
        .cta { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 22px; }
        .hero-img {
            aspect-ratio: 16 / 10; background: var(--panel); display: grid; place-items: center;
            font-size: 28px; font-weight: 600; letter-spacing: .12em; color: var(--muted);
        }

        /* Jalur */
        #jalur { background: var(--band-b); }
        .jalur-grid { display: grid; grid-template-columns: 1fr 1.6fr; gap: 32px; align-items: start; }
        .jalur-grid .btn { margin-top: 18px; }

        /* Jadwal */
        #jadwal { background: var(--band-c); }
        #jadwal .grid { margin-top: 20px; }
        #jadwal .tile { background: var(--field); }

        /* Prodi */
        #prodi { background: var(--band-a); }
        #prodi .grid { margin-top: 20px; }

        /* Footer */
        .foot { background: var(--bar); border-top: 1px solid var(--line); padding: 26px 0; font-size: 12px; color: var(--muted); }
        .foot .wrap { display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; }

        @media (max-width: 820px) {
            .hero-grid, .jalur-grid { grid-template-columns: 1fr; }
            .menu { display: none; }
            .hero h1 { font-size: 28px; }
        }
        @media (max-width: 480px) {
            .wrap { padding: 0 16px; }
            .brand-sub { display: none; }
        }
    </style>
</head>
<body>
@php
    $urutSeleksi = $seleksi->sortBy('gelombang');
    $gelombangAktif = $urutSeleksi->first(fn ($s) => (int) $s->status === 1);

    $tgl = function ($v) {
        try {
            return $v ? \Carbon\Carbon::parse($v)->locale('id')->translatedFormat('j F Y') : '-';
        } catch (\Throwable $e) {
            return $v;
        }
    };

    // Status gelombang: aktif jika status = 1 (sama dengan yang dipakai form pendaftaran).
    $labelStatus = function ($s) {
        if ((int) $s->status === 1) {
            return 'Dibuka';
        }
        try {
            return now()->lt(\Carbon\Carbon::parse($s->tanggal_mulai)->startOfDay()) ? 'Akan dibuka' : 'Ditutup';
        } catch (\Throwable $e) {
            return 'Ditutup';
        }
    };

    $urlDaftar = auth()->check()
        ? route('dashboard')
        : (Route::has('register') ? route('register') : route('login'));

    $jalur = [
        ['Reguler', 'Jalur pendaftaran umum untuk calon mahasiswa baru.'],
        ['Beasiswa', 'Jalur pendaftaran bagi calon mahasiswa yang mengajukan beasiswa.'],
    ];
@endphp

<header class="top">
    <div class="wrap">
        <a href="{{ route('landing') }}" class="brand">
            <div class="logo">LOGO</div>
            <div class="brand-name">UNIVERSITAS NURDIN HAMZAH<br><span class="brand-sub">Penerimaan mahasiswa baru</span></div>
        </a>

        <nav class="menu">
            <a href="#">Beranda</a>
            <a href="#jalur">Jalur</a>
            <a href="#jadwal">Jadwal</a>
            <a href="#prodi">Program Studi</a>
        </nav>

        <div class="top-actions">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-dark">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-ghost">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-ghost">Masuk</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-dark">Daftar</a>
                @endif
            @endauth
        </div>
    </div>
</header>

<section class="band hero">
    <div class="wrap hero-grid">
        <div>
            @if ($gelombangAktif)
                <span class="chip">Gelombang {{ $gelombangAktif->gelombang }} dibuka: {{ $tgl($gelombangAktif->tanggal_mulai) }} - {{ $tgl($gelombangAktif->tanggal_selesai) }}</span>
            @else
                <span class="chip">Pendaftaran belum dibuka</span>
            @endif

            <h1>Penerimaan Mahasiswa Baru</h1>
            <p>Daftar secara online melalui portal pendaftar: isi biodata, pilih jalur dan program studi, konfirmasi data, lalu unggah bukti pembayaran.</p>

            <div class="cta">
                <a href="{{ $urlDaftar }}" class="btn btn-dark">{{ auth()->check() ? 'Ke dashboard' : 'Daftar sekarang' }}</a>
                <a href="#jalur" class="btn btn-ghost">Lihat jalur pendaftaran</a>
            </div>
        </div>

        {{-- Ganti blok GAMBAR ini dengan <img src="..." alt="..."> --}}
        <div class="hero-img" role="img" aria-label="Gambar utama">GAMBAR</div>
    </div>
</section>

<section class="band" id="jalur">
    <div class="wrap jalur-grid">
        <div>
            <h2 class="sec-title">Pilih Jalur Pendaftaran</h2>
            <p class="sec-sub">Jalur dipilih saat Anda mengisi formulir pendaftaran di portal pendaftar.</p>
            <a href="{{ $urlDaftar }}" class="btn btn-dark">{{ auth()->check() ? 'Ke dashboard' : 'Daftar sekarang' }}</a>
        </div>

        <div class="grid">
            @foreach ($jalur as $i => $item)
                <div class="tile">
                    <span class="no">0{{ $i + 1 }}</span>
                    <h3>{{ $item[0] }}</h3>
                    <p>{{ $item[1] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="band" id="jadwal">
    <div class="wrap">
        <h2 class="sec-title">Jadwal Pendaftaran</h2>

        <div class="grid">
            @forelse ($urutSeleksi as $s)
                @php $label = $labelStatus($s); @endphp
                <div class="tile">
                    <div class="tile-head">
                        <h3>Gelombang {{ $s->gelombang }}</h3>
                        <span class="badge {{ $label === 'Dibuka' ? 'on' : '' }}">{{ $label }}</span>
                    </div>
                    <p>{{ $tgl($s->tanggal_mulai) }} - {{ $tgl($s->tanggal_selesai) }}</p>
                </div>
            @empty
                <p class="sec-sub">Jadwal pendaftaran belum tersedia.</p>
            @endforelse
        </div>
    </div>
</section>

<section class="band" id="prodi">
    <div class="wrap">
        <h2 class="sec-title">Program Studi</h2>

        <div class="grid">
            @forelse ($prodi as $p)
                <div class="tile">
                    <span class="no">{{ $p->kode_prodi }}</span>
                    <h3>{{ $p->nama_prodi }}</h3>
                </div>
            @empty
                <p class="sec-sub">Program studi belum tersedia.</p>
            @endforelse
        </div>
    </div>
</section>

<footer class="foot">
    <div class="wrap">
        <div class="brand">
            <div class="logo">LOGO</div>
            <div class="brand-name">UNIVERSITAS NURDIN HAMZAH<br><span class="brand-sub">Portal pendaftaran mahasiswa baru</span></div>
        </div>
        <div>&copy; {{ date('Y') }} Universitas Nurdin Hamzah</div>
    </div>
</footer>
</body>
</html>
