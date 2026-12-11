@extends('layouts.app')

@section('title', 'Tambah Karyawan - PT. Rangga')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 520px;">
    <div class="card-header bg-white">Tambah Karyawan Baru</div>
    <div class="card-body">
        <form action="{{ route('pegawai.create') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input type="text" id="nama" name="nama"
                       class="form-control @error('nama') is-invalid @enderror"
                       placeholder="Ex: Rangga Oldroda" value="{{ old('nama') }}">
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="posisi" class="form-label">Posisi / Jabatan</label>
                <select id="posisi" name="posisi"
                        class="form-select @error('posisi') is-invalid @enderror">
                    <option value="" disabled {{ old('posisi') ? '' : 'selected' }}>Pilih Posisi</option>
                    @foreach ($daftarPosisi as $posisi)
                        <option value="{{ $posisi }}" {{ old('posisi') === $posisi ? 'selected' : '' }}>
                            {{ $posisi }}
                        </option>
                    @endforeach
                </select>
                @error('posisi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="gaji" class="form-label">Gaji (IDR)</label>
                <div class="input-group has-validation">
                    <span class="input-group-text">Rp</span>
                    <input type="number" id="gaji" name="gaji" min="0"
                           class="form-control @error('gaji') is-invalid @enderror"
                           placeholder="Ex: 5000000" value="{{ old('gaji') }}">
                    @error('gaji')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-text">Masukkan angka saja tanpa titik atau koma.</div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('home') }}" class="btn btn-secondary btn-sm">Batal</a>
                <button type="submit" class="btn btn-primary btn-sm">Simpan Data</button>
            </div>
        </form>
    </div>
</div>
@endsection