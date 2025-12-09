<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function create(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required'
        ]);

        return response()->json(Produk::create($request->all()), 201);
    }

    public function read()
    {
        return response()->json(Produk::all());
    }

    public function readById($id)
    {
        $data = Produk::find($id);
        return $data ? response()->json($data) : response()->json(['message' => 'Data tidak ditemukan'], 404);
    }

    public function update(Request $request, $id)
    {
        $data = Produk::find($id);
        if (!$data) return response()->json(['message' => 'Data tidak ditemukan'], 404);
        $data->update($request->all());
        return response()->json($data);
    }

    public function delete($id)
    {
        $data = Produk::find($id);
        if (!$data) return response()->json(['message' => 'Data tidak ditemukan'], 404);
        $data->delete();
        return response()->json(['message' => 'Berhasil menghapus']);
    }
}
