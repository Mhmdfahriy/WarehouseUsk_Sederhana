<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\StockOpname;
use Illuminate\Http\Request;

class StockOpnameController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = StockOpname::with('barang')->latest()->get();
        return view('Stock_opname.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $barangs = Barang::all();
        return view('Stock_opname.create', compact('barangs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required',
            'stok_fisik' => 'required|numeric'
        ]);

        $barang = Barang::findOrFail($request->barang_id);
        
        // Simpan History Opname
        StockOpname::create([
            'barang_id'      => $request->barang_id,
            'stok_sistem'    => $barang->stok_saat_ini,
            'stok_fisik'     => $request->stok_fisik,
            'selisih'        => $request->stok_fisik - $barang->stok_saat_ini,
            'tanggal_opname' => $request->tanggal_opname ?? now(),
            'keterangan'     => $request->keterangan
        ]);

        // Update Stok Master agar sinkron dengan Fisik
        $barang->update(['stok_saat_ini' => $request->stok_fisik]);

        return redirect('/stock-opname')->with('success', 'Stok berhasil disinkronkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(StockOpname $stockOpname)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StockOpname $stockOpname)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, StockOpname $stockOpname)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StockOpname $stockOpname)
    {
        //
    }
}
