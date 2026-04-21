<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Baju;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BajuController extends Controller
{
    public function index()
    {
        $baju = Baju::all();
        return response()->json([
            'status'  => 200,
            'message' => 'Berhasil mengambil semua data katalog baju',
            'data'    => $baju
        ], 200);
    }

    
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_baju' => 'required',
            'merk'      => 'required',
            'harga'     => 'required|numeric',
            'stok'      => 'required|numeric',
            'kategori'  => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 422,
                'message' => 'Gagal menambahkan data, periksa inputan Anda',
                'errors'  => $validator->errors()
            ], 422);
        }

        $baju = Baju::create($request->all());
        return response()->json([
            'status'  => 201,
            'message' => 'Data baju berhasil ditambahkan ke katalog',
            'data'    => $baju
        ], 201);
    }

    public function show($id)
    {
        $baju = Baju::find($id);

        if ($baju) {
            return response()->json([
                'status'  => 200,
                'message' => 'Detail data baju ditemukan',
                'data'    => $baju
            ], 200);
        }

        return response()->json([
            'status'  => 404,
            'message' => 'Data baju tidak ditemukan',
            'data'    => null
        ], 404);
    }

    public function update(Request $request, $id)
    {
        $baju = Baju::find($id);

        if (!$baju) {
            return response()->json([
                'status'  => 404,
                'message' => 'Gagal update, ID baju tidak ditemukan',
                'data'    => null
            ], 404);
        }

        $baju->update($request->all());
        return response()->json([
            'status'  => 200,
            'message' => 'Data baju berhasil diperbarui',
            'data'    => $baju
        ], 200);
    }

    public function destroy($id)
    {
        $baju = Baju::find($id);

        if ($baju) {
            $baju->delete();
            return response()->json([
                'status'  => 200,
                'message' => 'Data baju berhasil dihapus dari sistem'
            ], 200);
        }

        return response()->json([
            'status'  => 404,
            'message' => 'Gagal menghapus, data tidak ditemukan'
        ], 404);
    }
}