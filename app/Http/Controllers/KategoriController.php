<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function create(Request $request)
    {
        $request->validate(['nama_kategori' => 'required']);
        $data = Kategori::create($request->all());
        return response()->json($data, 201);
    }

    public function read()
    {
        return response()->json(Kategori::all());
    }

    public function readById($id)
    {
        $data = Kategori::find($id);
        return $data ? response()->json($data) : response()->json(['message' => 'Data tidak ditemukan'], 404);
    }

    public function update(Request $request, $id)
    {
        $data = Kategori::find($id);
        if (!$data) return response()->json(['message' => 'Data tidak ditemukan'], 404);
        $data->update($request->all());
        return response()->json($data);
    }

    public function delete($id)
    {
        $data = Kategori::find($id);
        if (!$data) return response()->json(['message' => 'Data tidak ditemukan'], 404);
        $data->delete();
        return response()->json(['message' => 'Berhasil menghapus']);
    }
}
