<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    // daftar posisi yang bisa dipilih di form
    private array $daftarPosisi = [
        'Project Manager',
        'Software Engineer',
        'UI/UX Designer',
        'Data Analyst',
        'QA Engineer',
        'DevOps Engineer',
    ];

    // menampilkan halaman utama dan mengirimkan data pegawai ke halaman tersebut
    public function index()
    {
        // query untuk mengambil semua data pegawai dari db
        $employees = Pegawai::orderBy('id')->get();

        // kirim data ke halaman utama (resources/views/home.blade.php)
        return view('home', ['employees' => $employees]);
    }

    // menyimpan data pegawai baru ke db
    public function create(Request $request)
    {
        $validated = $request->validate([
            'nama'   => 'required|string|max:255',
            'posisi' => 'required|in:' . implode(',', $this->daftarPosisi),
            'gaji'   => 'required|integer|min:0',
        ], [
            'nama.required'   => 'Nama lengkap wajib diisi.',
            'posisi.required' => 'Posisi wajib dipilih.',
            'posisi.in'       => 'Posisi tidak valid.',
            'gaji.required'   => 'Gaji wajib diisi.',
            'gaji.integer'    => 'Gaji harus berupa angka tanpa titik atau koma.',
            'gaji.min'        => 'Gaji tidak boleh negatif.',
        ]);

        // tambahkan data pegawai baru ke db
        Pegawai::create($validated);

        // redirect ke halaman utama + pesan sukses
        return redirect('/')->with('success', 'Data berhasil ditambahkan');
    }

    // menampilkan halaman tambah pegawai
    public function createView()
    {
        return view('create', ['daftarPosisi' => $this->daftarPosisi]);
    }
}
