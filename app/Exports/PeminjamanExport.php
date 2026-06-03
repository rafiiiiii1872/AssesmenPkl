<?php

namespace App\Exports;

use App\Models\Peminjaman;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PeminjamanExport implements FromCollection, WithHeadings, WithStyles
{
    public function collection()
    {
        return Peminjaman::with(['peminjam', 'barang'])->get()->map(function ($peminjaman) {
            return [
                'id' => $peminjaman->id,
                'nama_peminjam' => $peminjaman->peminjam->nama_peminjam,
                'nama_barang' => $peminjaman->barang->nama_barang,
                'jumlah_pinjam' => $peminjaman->jumlah_pinjam,
                'tanggal_pinjam' => $peminjaman->tanggal_pinjam,
                'tanggal_kembali' => $peminjaman->tanggal_kembali,
                'status_peminjaman' => $peminjaman->status_peminjaman,
                'created_at' => $peminjaman->created_at->format('Y-m-d H:i:s'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Peminjam',
            'Nama Barang',
            'Jumlah Pinjam',
            'Tanggal Pinjam',
            'Tanggal Kembali',
            'Status',
            'Dibuat',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '4e73df']], 'font' => ['color' => ['rgb' => 'FFFFFF']]],
        ];
    }
}
