<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TipePembayaran;
use Illuminate\Http\Request;

class TipePembayaranController extends Controller
{
    public function index()
    {
        $tipePembayarans = TipePembayaran::latest()->get();
        return view('admin.tipe-pembayaran.index', compact('tipePembayarans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255|unique:tipe_pembayarans,nama',
        ]);

        TipePembayaran::create($request->all());

        return back()->with('success', 'Tipe pembayaran berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $tipe = TipePembayaran::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255|unique:tipe_pembayarans,nama,' . $tipe->id,
        ]);

        $tipe->update($request->all());

        return back()->with('success', 'Tipe pembayaran berhasil diperbarui');
    }

    public function destroy($id)
    {
        TipePembayaran::findOrFail($id)->delete();

        return back()->with('success', 'Tipe pembayaran berhasil dihapus');
    }
}
