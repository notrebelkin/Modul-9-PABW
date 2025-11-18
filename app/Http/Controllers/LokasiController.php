<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    public function index()
    {
        return response()->json(Lokasi::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_lokasi' => 'required|string',
            'alamat' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $lokasi = Lokasi::create($data);

        return response()->json($lokasi, 201);
    }

    public function show($id)
    {
        return response()->json(Lokasi::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $lokasi = Lokasi::findOrFail($id);

        $lokasi->update($request->all());

        return response()->json($lokasi);
    }


    public function destroy($id)
    {
        $lokasi = Lokasi::findOrFail($id);
        $lokasi->delete();

        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}

