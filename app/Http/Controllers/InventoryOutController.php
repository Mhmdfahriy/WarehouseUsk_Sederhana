<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\InventoryOut;
use App\Models\Supplier;
use Illuminate\Http\Request;

class InventoryOutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = InventoryOut::with('barang')->latest()->get();
        return view('InventoryOut.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $barangs = Barang::all();
        return view('InventoryOut.create', compact('barangs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required',
            'jumlah_keluar' => 'required|numeric|min:1',
            'tanggal_keluar' => 'required|date',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        
        if ($barang->stok_saat_ini < $request->jumlah_keluar) {
            return back()->with('error', 'Stok tidak mencukupi! Stok sisa: ' . $barang->stok_saat_ini);
        }

        InventoryOut::create($request->all());

        $barang->stok_saat_ini -= $request->jumlah_keluar;
        $barang->save();

        return redirect('/inventory-out')->with('success', 'Barang keluar berhasil dicatat.');
    }
    /**
     * Display the specified resource.
     */
    public function show(InventoryOut $inventoryOut)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(InventoryOut $inventoryOut)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, InventoryOut $inventoryOut)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(InventoryOut $inventoryOut)
    {
        //
    }
}
