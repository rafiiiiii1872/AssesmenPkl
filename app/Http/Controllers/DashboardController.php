<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use App\Models\Peminjam;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = Barang::count();
        $totalPeminjam = Peminjam::count();
        $totalPeminjaman = Peminjaman::count();
        $peminjamanAktif = Peminjaman::where('status_peminjaman', 'dipinjam')->count();
        $barangMenipis = Barang::where('stok', '<=', 5)->count();
        $totalStok = Barang::sum('stok');

        $peminjamanTerlambat = Peminjaman::where('status_peminjaman', 'terlambat')->count();

        // Data untuk chart
        $stokPerKategori = Barang::selectRaw('kategori_barang, COUNT(*) as total, SUM(stok) as total_stok')
            ->groupBy('kategori_barang')
            ->get();

        $peminjamanPerStatus = Peminjaman::selectRaw('status_peminjaman, COUNT(*) as total')
            ->groupBy('status_peminjaman')
            ->get();

        return view('dashboard', compact(
            'totalBarang',
            'totalPeminjam',
            'totalPeminjaman',
            'peminjamanAktif',
            'barangMenipis',
            'totalStok',
            'peminjamanTerlambat',
            'stokPerKategori',
            'peminjamanPerStatus'
        ));
    }

    public function adminDashboard()
    {
        return $this->index();
    }

    public function petugasDashboard()
    {
        $totalBarang = Barang::count();
        $totalPeminjam = 3; // Ahmad, Rizky, Dinda
        $totalPeminjaman = Peminjaman::count();
        $peminjamanAktif = Peminjaman::where('status_peminjaman', 'dipinjam')->count();
        $barangMenipis = Barang::where('stok', '<=', 5)->count();

        $barangs = Barang::all();
        $peminjams = Peminjam::all();
        $peminjamanList = Peminjaman::with(['peminjam', 'barang'])->paginate(10);

        return view('petugas.dashboard-petugas', compact(
            'totalBarang',
            'totalPeminjam',
            'totalPeminjaman',
            'peminjamanAktif',
            'barangMenipis',
            'barangs',
            'peminjams',
            'peminjamanList'
        ));
    }

    public function userDashboard()
    {
        $barangs = Barang::paginate(6);
        $peminjamanUser = Peminjaman::where('user_id', auth()->user()->id)->paginate(10);

        return view('user.dashboard', compact('barangs', 'peminjamanUser'));
    }
}
