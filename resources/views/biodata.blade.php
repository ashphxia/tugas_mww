@extends('layouts.portal')

@section('title', 'Biodata')
@section('step', 1)
@section('crumb', 'Biodata')
@section('lead', 'Isi sesuai dokumen resmi. Biodata masih bisa diubah sebelum Anda melakukan konfirmasi.')

@section('content')
<form method="POST" action="{{ route('biodata.store') }}">
    @csrf

    <section class="card">
        <h2>Data diri</h2>

        <div class="field">
            <label for="nama">Nama lengkap *</label>
            <input id="nama" type="text" name="nama"
                   value="{{ old('nama', $biodata->nama ?? '') }}" required>
            @error('nama')
                <span class="err">{{ $message }}</span>
            @enderror
        </div>

        <div class="field">
            <label for="nik">NIK *</label>
            <input id="nik" type="text" name="nik" inputmode="numeric"
                   value="{{ old('nik', $biodata->nik ?? '') }}" required>
            <span class="hint">NIK terdiri dari 16 digit.</span>
            @error('nik')
                <span class="err">{{ $message }}</span>
            @enderror
        </div>

        <div class="field">
            <label for="tanggal_lahir">Tanggal lahir *</label>
            <input id="tanggal_lahir" type="date" name="tanggal_lahir"
                   value="{{ old('tanggal_lahir', $biodata->tanggal_lahir ?? '') }}" required>
            @error('tanggal_lahir')
                <span class="err">{{ $message }}</span>
            @enderror
        </div>

        <div class="field">
            <label for="gender">Gender *</label>
            <select name="gender" id="gender" required>
                <option value="laki-laki" {{ old('gender', $biodata->gender ?? '') == 'laki-laki' ? 'selected' : '' }}>laki-laki</option>
                <option value="perempuan" {{ old('gender', $biodata->gender ?? '') == 'perempuan' ? 'selected' : '' }}>perempuan</option>
            </select>
            @error('gender')
                <span class="err">{{ $message }}</span>
            @enderror
        </div>

        <div class="field">
            <label for="alamat">Alamat *</label>
            <textarea id="alamat" name="alamat" rows="3" required>{{ old('alamat', $biodata->alamat ?? '') }}</textarea>
            @error('alamat')
                <span class="err">{{ $message }}</span>
            @enderror
        </div>

        <div class="row">
            <div class="field">
                <label for="rt">RT *</label>
                <input id="rt" type="number" name="rt"
                       value="{{ old('rt', $biodata->rt ?? '') }}" required>
                @error('rt')
                    <span class="err">{{ $message }}</span>
                @enderror
            </div>

            <div class="field">
                <label for="rw">RW *</label>
                <input id="rw" type="number" name="rw"
                       value="{{ old('rw', $biodata->rw ?? '') }}" required>
                @error('rw')
                    <span class="err">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="row">
            <div class="field">
                <label for="kelurahan">Kelurahan *</label>
                <input id="kelurahan" type="text" name="kelurahan"
                       value="{{ old('kelurahan', $biodata->kelurahan ?? '') }}" required>
                @error('kelurahan')
                    <span class="err">{{ $message }}</span>
                @enderror
            </div>

            <div class="field">
                <label for="kecamatan">Kecamatan *</label>
                <input id="kecamatan" type="text" name="kecamatan"
                       value="{{ old('kecamatan', $biodata->kecamatan ?? '') }}" required>
                @error('kecamatan')
                    <span class="err">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="field">
            <label for="agama">Agama *</label>
            <input id="agama" type="text" name="agama"
                   value="{{ old('agama', $biodata->agama ?? '') }}" required>
            @error('agama')
                <span class="err">{{ $message }}</span>
            @enderror
        </div>

        <div class="field">
            <label for="nomor_hp">Nomor HP *</label>
            <input id="nomor_hp" type="number" name="nomor_hp"
                   value="{{ old('nomor_hp', $biodata->nomor_hp ?? '') }}" required>
            @error('nomor_hp')
                <span class="err">{{ $message }}</span>
            @enderror
        </div>

        <input type="hidden" id="confirmed" name="confirmed" value="0">
    </section>

    <div class="actions">
        <a href="{{ route('dashboard') }}" class="btn btn-ghost">Kembali</a>
        <button type="submit" class="btn btn-dark">Simpan</button>
    </div>
</form>
@endsection