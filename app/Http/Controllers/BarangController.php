<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Exports\BarangExport;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::query();

        // Pencarian
        if ($request->has('search') && $request->search) {
            $query->where('nama_barang', 'like', '%' . $request->search . '%')
                  ->orWhere('kategori_barang', 'like', '%' . $request->search . '%');
        }

        // Filter kategori
        if ($request->has('kategori') && $request->kategori) {
            $query->where('kategori_barang', $request->kategori);
        }

        // Filter stok menipis
        if ($request->has('stok_menipis') && $request->stok_menipis) {
            $query->where('stok', '<=', 5);
        }

        $barangs = $query->paginate(10);
        $kategori = Barang::distinct()->pluck('kategori_barang');

        return view('barang.index', compact('barangs', 'kategori'));
    }

    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori_barang' => 'required|string|max:100',
            'stok' => 'required|integer|min:0',
            'kondisi_barang' => 'required|string',
            'foto_barang' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('foto_barang')) {
            $file = $request->file('foto_barang');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('barang', $filename, 'public');
            $validated['foto_barang'] = 'storage/barang/' . $filename;
        }

        Barang::create($validated);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan');
    }

    public function edit(Barang $barang)
    {
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori_barang' => 'required|string|max:100',
            'stok' => 'required|integer|min:0',
            'kondisi_barang' => 'required|string',
            'foto_barang' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('foto_barang')) {
            $file = $request->file('foto_barang');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('barang', $filename, 'public');
            $validated['foto_barang'] = 'storage/barang/' . $filename;
        }

        $barang->update($validated);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();
        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus');
    }

    public function userIndex(Request $request)
    {
        $query = Barang::where('stok', '>', 0); // Hanya tampilkan barang yang stoknya tersedia

        // Pencarian
        if ($request->has('search') && $request->search) {
            $query->where('nama_barang', 'like', '%' . $request->search . '%')
                  ->orWhere('kategori_barang', 'like', '%' . $request->search . '%');
        }

        // Filter kategori
        if ($request->has('kategori') && $request->kategori) {
            $query->where('kategori_barang', $request->kategori);
        }

        $barangs = $query->paginate(6);
        $kategori = Barang::distinct()->pluck('kategori_barang');

        return view('barang.user-index', compact('barangs', 'kategori'));
    }

    public function exportPdf()
    {
        $barangs = Barang::all();
        $pdf = Pdf::loadView('barang.export-pdf', compact('barangs'));
        return $pdf->download('barang_' . date('Y-m-d') . '.pdf');
    }

    public function exportExcel()
    {
        return Excel::download(new BarangExport, 'barang_' . date('Y-m-d') . '.xlsx');
    }

    // Petugas Methods
    public function petugasCreate()
    {
        $storeRoute = 'petugas.barang.store';
        $indexRoute = 'petugas.barang.index';

        return view('barang.create', compact('storeRoute', 'indexRoute'));
    }

    public function petugasEdit(Barang $barang)
    {
        $updateRoute = 'petugas.barang.update';
        $indexRoute = 'petugas.barang.index';

        return view('barang.edit', compact('barang', 'updateRoute', 'indexRoute'));
    }

    public function petugasStore(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori_barang' => 'required|string|max:100',
            'stok' => 'required|integer|min:0',
            'kondisi_barang' => 'required|string',
            'foto_barang' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('foto_barang')) {
            $file = $request->file('foto_barang');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('barang', $filename, 'public');
            $validated['foto_barang'] = 'storage/barang/' . $filename;
        }

        Barang::create($validated);

        return redirect()->route('petugas.barang.index')->with('success', 'Barang berhasil ditambahkan');
    }

    public function petugasUpdate(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori_barang' => 'required|string|max:100',
            'stok' => 'required|integer|min:0',
            'kondisi_barang' => 'required|string',
            'foto_barang' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('foto_barang')) {
            $file = $request->file('foto_barang');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('barang', $filename, 'public');
            $validated['foto_barang'] = 'storage/barang/' . $filename;
        }

        $barang->update($validated);

        return redirect()->route('petugas.barang.index')->with('success', 'Barang berhasil diperbarui');
    }

    public function petugasDestroy(Barang $barang)
    {
        $barang->delete();
        return redirect()->route('petugas.barang.index')->with('success', 'Barang berhasil dihapus');
    }
}
