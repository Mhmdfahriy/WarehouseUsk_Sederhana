<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Supplier;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barangs = Barang::with('supplier')->get();
        return view('admin.barang.index', compact('barangs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suppliers = Supplier::all();
        return view('admin.barang.create', compact('suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'name'         => 'required',
            'supplier_id'  => 'required|exists:suppliers,id',
            'stok_awal'    => 'required|numeric',
            'stok_minimum' => 'required|numeric',
            'satuan'       => 'required',
        ]);

        
        Barang::create([
            'name'          => $request->name,
            'supplier_id'   => $request->supplier_id,
            'stok_awal'     => $request->stok_awal,
            'stok_saat_ini' => $request->stok_awal,
            'stok_minimum'  => $request->stok_minimum,
            'satuan'        => $request->satuan,
        ]);

        return redirect('/barang')->with('success', 'Barang berhasil ditambah.');

    }

    /**
     * Display the specified resource.
     */
    public function show(Barang $barang)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Barang $barang)
    {
        $suppliers = Supplier::all();
        return view('admin.barang.edit', compact('barang', 'suppliers'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'name'         => 'required',
            'supplier_id'  => 'required|exists:suppliers,id',
            'stok_minimum' => 'required|numeric',
            'satuan'       => 'required',
        ]);

        $barang->update([
            'name'         => $request->name,
            'supplier_id'  => $request->supplier_id,
            'stok_minimum' => $request->stok_minimum,
            'satuan'       => $request->satuan,
        ]);

        return redirect('/barang')->with('success', 'Barang berhasil diupdate.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Barang $barang)
    {
        $barang->delete();
        return redirect('/barang')->with('success', 'Barang berhasil dihapus.');

    }
}
