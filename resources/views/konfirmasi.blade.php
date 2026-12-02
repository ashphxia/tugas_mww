@extends('layouts.portal')

@section('title', 'Konfirmasi')
@section('step', 3)
@section('crumb', 'Konfirmasi')
@section('lead', 'Periksa kembali data Anda. Setelah dikonfirmasi, biodata dan pendaftaran tidak dapat diubah lagi.')

@section('content')
@php
    // Pilihan prodi kosong disimpan sebagai "0" -> tampilkan "-"
    $nilai = fn ($v) => ($v === null || $v === '' || $v === '0' || $v === 0) ? '-' : $v;
@endphp

<form method="POST" action="{{ route('store.konfirmasi') }}"
      onsubmit="return confirm('Setelah dikonfirmasi, data tidak dapat diubah lagi. Lanjutkan?');">
    @csrf

    <section class="card">
        <div class="card-head">
            <h2>Biodata</h2>
            <a href="{{ route('biodata.input') }}" class="link-small">Ubah</a>
        </div>

        <dl class="data">
            <dt>Nama</dt>
            <dd>{{ $biodata->nama ?? '-' }}</dd>

            <dt>NIK</dt>
            <dd>{{ $biodata->nik ?? '-' }}</dd>

            <dt>Tanggal lahir</dt>
            <dd>{{ $biodata->tanggal_lahir ?? '-' }}</dd>

            <dt>Gender</dt>
            <dd>{{ $biodata->gender ?? '-' }}</dd>

            <dt>Alamat</dt>
            <dd>{{ $biodata->alamat ?? '-' }}</dd>

            <dt>RT/RW</dt>
            <dd>{{ $biodata->rt ?? '-' }}/{{ $biodata->rw ?? '-' }}</dd>

            <dt>Kelurahan</dt>
            <dd>{{ $biodata->kelurahan ?? '-' }}</dd>

            <dt>Kecamatan</dt>
            <dd>{{ $biodata->kecamatan ?? '-' }}</dd>

            <dt>Agama</dt>
            <dd>{{ $biodata->agama ?? '-' }}</dd>

            <dt>Nomor HP</dt>
            <dd>{{ $biodata->nomor_hp ?? '-' }}</dd>
        </dl>
    </section>

    <section class="card">
        <div class="card-head">
            <h2>Pendaftaran</h2>
            <a href="{{ route('daftar.seleksi') }}" class="link-small">Ubah</a>
        </div>

        <dl class="data">
            <dt>Gelombang</dt>
            <dd>{{ $pendaftar->gelombang ?? '-' }}</dd>

            <dt>Status</dt>
            <dd>{{ $pendaftar->status ?? '-' }}</dd>

            <dt>Jalur</dt>
            <dd>{{ $pendaftar->jalur ?? '-' }}</dd>

            <dt>Pilihan 1</dt>
            <dd>{{ $nilai($pendaftar->Pilihan1 ?? null) }}</dd>

            <dt>Pilihan 2</dt>
            <dd>{{ $nilai($pendaftar->Pilihan2 ?? null) }}</dd>

            <dt>Pilihan 3</dt>
            <dd>{{ $nilai($pendaftar->Pilihan3 ?? null) }}</dd>
        </dl>
    </section>

    <div class="actions">
        <a href="{{ route('dashboard') }}" class="btn btn-ghost">Kembali</a>
        <button type="submit" class="btn btn-dark">Konfirmasi</button>
    </div>
</form>
@endsection