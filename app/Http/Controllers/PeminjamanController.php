<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Barang;
use App\Models\Peminjam;
use App\Exports\PeminjamanExport;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['peminjam', 'barang']);

        // Pencarian
        if ($request->has('search') && $request->search) {
            $query->whereHas('peminjam', function ($q) use ($request) {
                $q->where('nama_peminjam', 'like', '%' . $request->search . '%');
            })->orWhereHas('barang', function ($q) use ($request) {
                $q->where('nama_barang', 'like', '%' . $request->search . '%');
            });
        }

        // Filter status
        if ($request->has('status') && $request->status) {
            $query->where('status_peminjaman', $request->status);
        }

        $peminjamans = $query->paginate(10);

        return view('peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        $peminjams = Peminjam::all();
        $barangs = Barang::where('stok', '>', 0)->get();

        return view('peminjaman.create', compact('peminjams', 'barangs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'peminjam_id' => 'required|exists:peminjams,id',
            'barang_id' => 'required|exists:barangs,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'jumlah_pinjam' => 'required|integer|min:1',
        ]);

        // Cek stok
        $barang = Barang::find($validated['barang_id']);
        if ($barang->stok < $validated['jumlah_pinjam']) {
            return back()->with('error', 'Stok barang tidak cukup. Stok tersedia: ' . $barang->stok);
        }

        // Kurangi stok
        $barang->update(['stok' => $barang->stok - $validated['jumlah_pinjam']]);

        // Simpan peminjaman
        $validated['status_peminjaman'] = 'dipinjam';
        Peminjaman::create($validated);

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil ditambahkan');
    }

    public function edit(Peminjaman $peminjaman)
    {
        $peminjams = Peminjam::all();
        $barangs = Barang::all();

        return view('peminjaman.edit', compact('peminjaman', 'peminjams', 'barangs'));
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $validated = $request->validate([
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'status_peminjaman' => 'required|in:dipinjam,dikembalikan,terlambat',
        ]);

        $oldStatus = $peminjaman->status_peminjaman;
        $newStatus = $validated['status_peminjaman'];

        // Jika status berubah menjadi dikembalikan, tambah stok kembali
        if ($oldStatus != 'dikembalikan' && $newStatus == 'dikembalikan') {
            $barang = $peminjaman->barang;
            $barang->update(['stok' => $barang->stok + $peminjaman->jumlah_pinjam]);
            $validated['tanggal_kembali'] = Carbon::now()->toDateString();
        }

        $peminjaman->update($validated);

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil diperbarui');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        // Jika masih dipinjam, kembalikan stok
        if ($peminjaman->status_peminjaman != 'dikembalikan') {
            $barang = $peminjaman->barang;
            $barang->update(['stok' => $barang->stok + $peminjaman->jumlah_pinjam]);
        }

        $peminjaman->delete();
        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dihapus');
    }

    public function userIndex(Request $request)
    {
        $peminjamans = Peminjaman::with(['barang'])
            ->where('user_id', auth()->user()->id)
            ->paginate(10);

        return view('peminjaman.user-index', compact('peminjamans'));
    }

    public function userCreate(Request $request)
    {
        $barang_id = $request->get('barang_id');
        $barang = $barang_id ? Barang::find($barang_id) : null;
        $barangs = Barang::where('stok', '>', 0)->get();

        return view('peminjaman.user-create', compact('barangs', 'barang'));
    }

    public function userStore(Request $request)
    {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'jumlah_pinjam' => 'required|integer|min:1',
        ]);

        // Cek stok
        $barang = Barang::find($validated['barang_id']);
        if ($barang->stok < $validated['jumlah_pinjam']) {
            return back()->with('error', 'Stok barang tidak cukup. Stok tersedia: ' . $barang->stok);
        }

        // Kurangi stok
        $barang->update(['stok' => $barang->stok - $validated['jumlah_pinjam']]);

        // Cari peminjam berdasarkan nama user
        $peminjam = Peminjam::where('nama_peminjam', auth()->user()->name)->first();
        if (!$peminjam) {
            return back()->with('error', 'Data peminjam tidak ditemukan. Hubungi administrator.');
        }

        // Simpan peminjaman dengan user ID dan peminjam ID
        $validated['user_id'] = auth()->user()->id;
        $validated['peminjam_id'] = $peminjam->id;
        $validated['status_peminjaman'] = 'dipinjam';
        Peminjaman::create($validated);

        return redirect()->route('peminjaman.user')->with('success', 'Peminjaman berhasil dibuat');
    }

    public function exportPdf()
    {
        $peminjamans = Peminjaman::with(['peminjam', 'barang'])->get();
        $pdf = Pdf::loadView('peminjaman.export-pdf', compact('peminjamans'));
        return $pdf->download('peminjaman_' . date('Y-m-d') . '.pdf');
    }

    public function exportExcel()
    {
        return Excel::download(new PeminjamanExport, 'peminjaman_' . date('Y-m-d') . '.xlsx');
    }

    // Petugas Methods
    public function petugasIndex(Request $request)
    {
        $query = Peminjaman::with(['peminjam', 'barang']);

        // Pencarian
        if ($request->has('search') && $request->search) {
            $query->whereHas('peminjam', function ($q) use ($request) {
                $q->where('nama_peminjam', 'like', '%' . $request->search . '%');
            })->orWhereHas('barang', function ($q) use ($request) {
                $q->where('nama_barang', 'like', '%' . $request->search . '%');
            });
        }

        // Filter status
        if ($request->has('status') && $request->status) {
            $query->where('status_peminjaman', $request->status);
        }

        $peminjamans = $query->paginate(10);

        return view('peminjaman.index', compact('peminjamans'));
    }

    public function petugasCreate()
    {
        $peminjams = Peminjam::all(); // Petugas bisa input peminjaman untuk semua peminjam
        $barangs = Barang::where('stok', '>', 0)->get();
        $storeRoute = 'petugas.peminjaman.store';
        $indexRoute = 'petugas.peminjaman.index';

        return view('peminjaman.create', compact('peminjams', 'barangs', 'storeRoute', 'indexRoute'));
    }

    public function petugasStore(Request $request)
    {
        $validated = $request->validate([
            'peminjam_id' => 'required|exists:peminjams,id',
            'barang_id' => 'required|exists:barangs,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'jumlah_pinjam' => 'required|integer|min:1',
        ]);

        // Cek stok
        $barang = Barang::find($validated['barang_id']);
        if ($barang->stok < $validated['jumlah_pinjam']) {
            return back()->with('error', 'Stok barang tidak cukup. Stok tersedia: ' . $barang->stok);
        }

        // Kurangi stok
        $barang->update(['stok' => $barang->stok - $validated['jumlah_pinjam']]);

        // Simpan peminjaman
        $validated['status_peminjaman'] = 'dipinjam';
        Peminjaman::create($validated);

        return redirect()->route('petugas.peminjaman.index')->with('success', 'Peminjaman berhasil ditambahkan');
    }

    public function petugasEdit(Peminjaman $peminjaman)
    {
        $peminjams = Peminjam::all();
        $barangs = Barang::all();
        $updateRoute = 'petugas.peminjaman.update';
        $indexRoute = 'petugas.peminjaman.index';

        return view('peminjaman.edit', compact('peminjaman', 'peminjams', 'barangs', 'updateRoute', 'indexRoute'));
    }

    public function petugasUpdate(Request $request, Peminjaman $peminjaman)
    {
        $validated = $request->validate([
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'status_peminjaman' => 'required|in:dipinjam,dikembalikan,terlambat',
        ]);

        $oldStatus = $peminjaman->status_peminjaman;
        $newStatus = $validated['status_peminjaman'];

        // Jika status berubah menjadi dikembalikan, tambah stok kembali
        if ($oldStatus != 'dikembalikan' && $newStatus == 'dikembalikan') {
            $barang = $peminjaman->barang;
            $barang->update(['stok' => $barang->stok + $peminjaman->jumlah_pinjam]);
            $validated['tanggal_kembali'] = Carbon::now()->toDateString();
        }

        $peminjaman->update($validated);

        return redirect()->route('petugas.peminjaman.index')->with('success', 'Peminjaman berhasil diperbarui');
    }

    public function petugasDestroy(Peminjaman $peminjaman)
    {
        // Jika masih dipinjam, kembalikan stok
        if ($peminjaman->status_peminjaman != 'dikembalikan') {
            $barang = $peminjaman->barang;
            $barang->update(['stok' => $barang->stok + $peminjaman->jumlah_pinjam]);
        }

        $peminjaman->delete();
        return redirect()->route('petugas.peminjaman.index')->with('success', 'Peminjaman berhasil dihapus');
    }
}
