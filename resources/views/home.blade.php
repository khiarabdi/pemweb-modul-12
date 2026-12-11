@extends('layouts.app')

@section('title', 'Daftar Karyawan - PT. Rangga')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span>Daftar Karyawan</span>
        <a href="{{ route('pegawai.createView') }}" class="btn btn-primary btn-sm">Tambah</a>
    </div>
    <div class="card-body p-2">
        <table class="table table-sm table-striped mb-0">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Posisi</th>
                    <th>Gaji</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($employees as $employee)
                    <tr>
                        <td>{{ $employee->id }}</td>
                        <td>{{ $employee->nama }}</td>
                        <td><span class="badge bg-info text-dark">{{ $employee->posisi }}</span></td>
                        <td>Rp {{ number_format($employee->gaji, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">No data available.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection