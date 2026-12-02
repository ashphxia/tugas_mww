@extends('layouts.portal')

@section('title', 'Pendaftaran')
@section('step', 2)
@section('crumb', 'Pendaftaran')
@section('lead', 'Pilih jalur, gelombang, dan program studi. Data masih bisa diubah sebelum Anda melakukan konfirmasi.')

@section('content')
<form method="POST" action="{{ route('store.seleksi') }}">
    @csrf

    <section class="card">
        <h2>Jalur dan gelombang</h2>

        <div class="field">
            <label for="jalur">Jalur pendaftaran *</label>
            <select name="jalur" id="jalur" required>
                <option value="reguler" {{ old('jalur', $pendaftar->jalur ?? '') == 'reguler' ? 'selected' : '' }}>reguler</option>
                <option value="beasiswa" {{ old('jalur', $pendaftar->jalur ?? '') == 'beasiswa' ? 'selected' : '' }}>beasiswa</option>
            </select>
            @error('jalur')
                <span class="err">{{ $message }}</span>
            @enderror
        </div>

        <div class="field">
            <label for="gelombang">Gelombang *</label>
            <select name="gelombang" required id="gelombang">
                @foreach ($seleksi as $s)
                    <option value="{{ $s->gelombang }}"
                        {{ old('gelombang', $pendaftar->gelombang ?? '') == $s->gelombang ? 'selected' : '' }}>
                        Gelombang {{ $s->gelombang }}
                    </option>
                @endforeach
            </select>
            <span class="hint">Hanya gelombang yang sedang dibuka yang ditampilkan.</span>
            @error('gelombang')
                <span class="err">{{ $message }}</span>
            @enderror
            <ul class="schedule">
                @forelse ($seleksi as $s)
                    <li>Gelombang {{ $s->gelombang }}: {{ $s->tanggal_mulai }} - {{ $s->tanggal_selesai }}</li>
                @empty
                    <li>Belum ada gelombang yang dibuka.</li>
                @endforelse
            </ul>
        </div>
    </section>

    <section class="card">
        <h2>Pilihan program studi</h2>

        <div class="field">
            <label for="Pilihan1">Pilihan 1 *</label>
            <select name="Pilihan1" required id="Pilihan1">
                @foreach ($prodi as $p)
                    <option value="{{ $p->kode_prodi }}"
                        {{ old('Pilihan1', $pendaftar->Pilihan1 ?? '') == $p->kode_prodi ? 'selected' : '' }}>
                        {{ $p->kode_prodi }} - {{ $p->nama_prodi }}
                    </option>
                @endforeach
            </select>
            @error('Pilihan1')
                <span class="err">{{ $message }}</span>
            @enderror
        </div>

        <div class="field">
            <label for="Pilihan2">Pilihan 2</label>
            <select name="Pilihan2" id="Pilihan2">
                <option value="0">Tidak ada</option>
                @foreach ($prodi as $p)
                    <option value="{{ $p->kode_prodi }}"
                        {{ old('Pilihan2', $pendaftar->Pilihan2 ?? '') == $p->kode_prodi ? 'selected' : '' }}>
                        {{ $p->kode_prodi }} - {{ $p->nama_prodi }}
                    </option>
                @endforeach
            </select>
            @error('Pilihan2')
                <span class="err">{{ $message }}</span>
            @enderror
        </div>

        <div class="field">
            <label for="Pilihan3">Pilihan 3</label>
            <select name="Pilihan3" id="Pilihan3">
                <option value="0">Tidak ada</option>
                @foreach ($prodi as $p)
                    <option value="{{ $p->kode_prodi }}"
                        {{ old('Pilihan3', $pendaftar->Pilihan3 ?? '') == $p->kode_prodi ? 'selected' : '' }}>
                        {{ $p->kode_prodi }} - {{ $p->nama_prodi }}
                    </option>
                @endforeach
            </select>
            @error('Pilihan3')
                <span class="err">{{ $message }}</span>
            @enderror
        </div>
    </section>

    <div class="actions">
        <a href="{{ route('biodata.input') }}" class="btn btn-ghost">Kembali</a>
        <button type="submit" class="btn btn-dark">Daftar</button>
    </div>
</form>
@endsection