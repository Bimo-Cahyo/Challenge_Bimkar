<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TipeTiket;
use Illuminate\Http\Request;

class TipeTiketController extends Controller
{
    public function index()
    {
        $tipeTikets = TipeTiket::all();
        return view('admin.tipe-tikets.index', compact('tipeTikets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_tipe' => 'required|string|max:100'
        ]);

        TipeTiket::create([
            'nama_tipe' => $request->nama_tipe
        ]);

        return redirect()->back()
            ->with('success', 'Tipe tiket berhasil ditambahkan');
    }

    public function create()
    {
        return view('admin.tipe-tikets.create');
    }

    public function edit($id)
    {
        $tipeTiket = TipeTiket::findOrFail($id);
        return view('admin.tipe-tikets.edit', compact('tipeTiket'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_tipe' => 'required|string|max:100'
        ]);

        TipeTiket::findOrFail($id)->update([
            'nama_tipe' => $request->nama_tipe
        ]);

        return redirect()->route('admin.tipe-tikets.index')
            ->with('success', 'Tipe tiket berhasil diperbarui');
    }

    public function destroy($id)
    {
        TipeTiket::findOrFail($id)->delete();

        return redirect()->back()
            ->with('success', 'Tipe tiket berhasil dihapus');
    }
}
