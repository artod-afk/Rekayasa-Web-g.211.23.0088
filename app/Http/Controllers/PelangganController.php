<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function create(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required',
            'alamat' => 'required',
            'nomor_hp' => 'required'
        ]);

        return response()->json(Pelanggan::create($request->all()), 201);
    }

    public function read()
    {
        return response()->json(Pelanggan::all());
    }

    public function readById($id)
    {
        $data = Pelanggan::find($id);
        return $data ? response()->json($data) : response()->json(['message' => 'Data tidak ditemukan'], 404);
    }

    public function update(Request $request, $id)
    {
        $data = Pelanggan::find($id);
        if (!$data) return response()->json(['message' => 'Data tidak ditemukan'], 404);
        $data->update($request->all());
        return response()->json($data);
    }

    public function delete($id)
    {
        $data = Pelanggan::find($id);
        if (!$data) return response()->json(['message' => 'Data tidak ditemukan'], 404);
        $data->delete();
        return response()->json(['message' => 'Berhasil menghapus']);
    }
}
