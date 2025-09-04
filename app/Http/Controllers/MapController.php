<?php

// app/Http/Controllers/MapController.php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\TabProvinsi;
use App\Models\TabKabupaten;
use App\Models\TabKecamatan;
use App\Models\TabBulan;
use Illuminate\Http\Request;

class MapController extends Controller
{
    public function index()
    {
        return view('map.index');
    }

    public function searchLocation(Request $request)
    {
        $query = $request->get('query');
        $type = $request->get('type', 'kecamatan'); // provinsi, kabupaten, kecamatan
        
        switch ($type) {
            case 'provinsi':
                $results = TabProvinsi::where('nama_provinsi', 'LIKE', "%{$query}%")
                    ->with('kabupaten')
                    ->get();
                break;
                
            case 'kabupaten':
                $results = TabKabupaten::where('nama_kabupaten', 'LIKE', "%{$query}%")
                    ->with(['provinsi', 'kecamatan'])
                    ->get();
                break;
                
            default:
                $results = TabKecamatan::where('nama_kecamatan', 'LIKE', "%{$query}%")
                    ->with([
                        'kabupaten.provinsi',
                        'komoditasKedelai.varietas',
                        'komoditasKacangTanah.varietas',
                        'komoditasKacangHijau.varietas'
                    ])
                    ->get();
                break;
        }

        return response()->json([
            'success' => true,
            'data' => $results,
            'type' => $type
        ]);
    }

    public function getKecamatanDetail($id)
    {
        $kecamatan = TabKecamatan::with([
            'kabupaten.provinsi',
            'komoditasKedelai.varietas',
            'komoditasKacangTanah.varietas',
            'komoditasKacangHijau.varietas'
        ])->findOrFail($id);

        // Get bulan names
        $bulanHujan = [];
        $bulanKering = [];
        $waktuTanamKedelai = [];
        $waktuTanamKacangTanah = [];
        $waktuTanamKacangHijau = [];

        if ($kecamatan->bulan_hujan) {
            $bulanHujan = TabBulan::whereIn('id', $kecamatan->bulan_hujan)
                ->pluck('nama_bulan')->toArray();
        }
        
        if ($kecamatan->bulan_kering) {
            $bulanKering = TabBulan::whereIn('id', $kecamatan->bulan_kering)
                ->pluck('nama_bulan')->toArray();
        }

        if ($kecamatan->rekomendasi_waktu_tanam_kedelai) {
            $waktuTanamKedelai = TabBulan::whereIn('id', $kecamatan->rekomendasi_waktu_tanam_kedelai)
                ->pluck('nama_bulan')->toArray();
        }

        if ($kecamatan->rekomendasi_waktu_tanam_kacang_tanah) {
            $waktuTanamKacangTanah = TabBulan::whereIn('id', $kecamatan->rekomendasi_waktu_tanam_kacang_tanah)
                ->pluck('nama_bulan')->toArray();
        }

        if ($kecamatan->rekomendasi_waktu_tanam_kacang_hijau) {
            $waktuTanamKacangHijau = TabBulan::whereIn('id', $kecamatan->rekomendasi_waktu_tanam_kacang_hijau)
                ->pluck('nama_bulan')->toArray();
        }

        return response()->json([
            'success' => true,
            'data' => array_merge($kecamatan->toArray(), [
                'bulan_hujan_nama' => $bulanHujan,
                'bulan_kering_nama' => $bulanKering,
                'waktu_tanam_kedelai_nama' => $waktuTanamKedelai,
                'waktu_tanam_kacang_tanah_nama' => $waktuTanamKacangTanah,
                'waktu_tanam_kacang_hijau_nama' => $waktuTanamKacangHijau,
            ])
        ]);
    }
}