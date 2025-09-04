<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\TabProvinsi;
use App\Models\TabKabupaten;
use App\Models\TabKecamatan;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function getProvinsi()
    {
        $provinsi = TabProvinsi::with('kabupaten')->get();
        
        return response()->json([
            'success' => true,
            'data' => $provinsi
        ]);
    }

    public function getKabupaten($provinsiId)
    {
        $kabupaten = TabKabupaten::where('tab_provinsi_id', $provinsiId)
            ->with('kecamatan')
            ->get();
        
        return response()->json([
            'success' => true,
            'data' => $kabupaten
        ]);
    }

    public function getKecamatan($kabupatenId)
    {
        $kecamatan = TabKecamatan::where('tab_kabupaten_id', $kabupatenId)
            ->with([
                'komoditasKedelai.varietas',
                'komoditasKacangTanah.varietas', 
                'komoditasKacangHijau.varietas'
            ])
            ->get();
        
        return response()->json([
            'success' => true,
            'data' => $kecamatan
        ]);
    }

    public function getAllKecamatan()
    {
        $kecamatan = TabKecamatan::with([
            'kabupaten.provinsi',
            'komoditasKedelai.varietas',
            'komoditasKacangTanah.varietas',
            'komoditasKacangHijau.varietas'
        ])->get();
        
        return response()->json([
            'success' => true,
            'data' => $kecamatan
        ]);
    }
}