<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TabProvinsi;
use App\Models\TabKecamatan;
use App\Models\VarietasKedelai;
use App\Models\VarietasKacangTanah;
use App\Models\VarietasKacangHijau;
use App\Models\LaporanDeteksi;

class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            'provinsi_count' => TabProvinsi::count(),
            'kecamatan_count' => TabKecamatan::count(),
            'varietas_kedelai_count' => VarietasKedelai::count(),
            'varietas_kacang_tanah_count' => VarietasKacangTanah::count(),
            'varietas_kacang_hijau_count' => VarietasKacangHijau::count(),
            'laporan_count' => LaporanDeteksi::count(),
        ];

        return view('home', compact('stats'));
    }
}
