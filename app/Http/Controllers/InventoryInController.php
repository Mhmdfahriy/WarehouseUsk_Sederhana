<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\InventoryIn;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InventoryInController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = InventoryIn::with(['barang', 'supplier'])->get();
        return view('InventoryIn.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $barangs = Barang::all();
        $suppliers = Supplier::all();
        return view('InventoryIn.create', compact('barangs', 'suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required',
            'supplier_id' => 'required',
            'jumlah_masuk' => 'required|numeric|min:1',
            'tanggal_masuk' => 'required|date',
        ]);

        InventoryIn::create($request->all());

        $barang = Barang::findOrFail($request->barang_id);
        $barang->stok_saat_ini += $request->jumlah_masuk;
        $barang->save();

        return redirect('/inventory-in')->with('success', 'Stok masuk berhasil dicatat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(InventoryIn $inventoryIn)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $inventoryIn = InventoryIn::findOrFail($id);
        $barangs = Barang::all();
        $suppliers = Supplier::all();
        return view('InventoryIn.edit', compact('inventoryIn', 'barangs', 'suppliers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'barang_id' => 'required',
            'jumlah_masuk' => 'required|numeric|min:1',
            'tanggal_masuk' => 'required|date',
        ]);

        $inventoryIn = InventoryIn::findOrFail($id);
        $barang = Barang::findOrFail($request->barang_id);

        $barang->stok_saat_ini -= $inventoryIn->jumlah_masuk;

        $barang->stok_saat_ini += $request->jumlah_masuk;
        $barang->save();

        $inventoryIn->update($request->all());

        return redirect('/inventory-in')->with('success', 'Data barang masuk berhasil diubah.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $inventoryIn = InventoryIn::findOrFail($id);
        $barang = Barang::findOrFail($inventoryIn->barang_id);

        $barang->stok_saat_ini -= $inventoryIn->jumlah_masuk;
        $barang->save();

        $inventoryIn->delete();

        return redirect('/inventory-in')->with('success', 'Data barang masuk berhasil dihapus.');
    }
}
