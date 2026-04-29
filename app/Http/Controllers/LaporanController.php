<?php

namespace App\Http\Controllers;

use App\Models\InventoryIn;
use App\Models\InventoryOut;
use App\Models\StockOpname; // Tambahkan ini
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        $barangMasuk = InventoryIn::with(['barang', 'supplier'])->latest()->get();
        $barangKeluar = InventoryOut::with('barang')->latest()->get();

        return view('laporan.transaksi_index', compact('barangMasuk', 'barangKeluar'));
    }

    public function transaksiPdf()
    {
        $barangMasuk = InventoryIn::with(['barang', 'supplier'])->get();
        $barangKeluar = InventoryOut::with('barang')->get();

        
        $pdf = PDF::loadView('laporan.transaksi_pdf', compact('barangMasuk', 'barangKeluar'));

        return $pdf->download('laporan-transaksi-' . date('Y-m-d') . '.pdf');
    }
}