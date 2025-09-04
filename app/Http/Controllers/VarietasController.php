<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\VarietasKedelai;
use App\Models\VarietasKacangTanah;
use App\Models\VarietasKacangHijau;
use Illuminate\Http\Request;

class VarietasController extends Controller
{
    public function index()
    {
        return view('varietas.index');
    }

    public function search(Request $request)
    {
        $komoditas = $request->get('komoditas'); // kedelai, kacang_tanah, kacang_hijau
        $filters = $request->only([
            'tahun_min', 'tahun_max',
            'potensi_hasil_min', 'potensi_hasil_max',
            'rata_hasil_min', 'rata_hasil_max',
            'umur_berbunga_min', 'umur_berbunga_max',
            'umur_masak_min', 'umur_masak_max',
            'tinggi_tanaman_min', 'tinggi_tanaman_max',
            'bobot_min', 'bobot_max',
            'kadar_protein_min', 'kadar_protein_max',
            'kadar_lemak_min', 'kadar_lemak_max'
        ]);

        switch ($komoditas) {
            case 'kedelai':
                $model = VarietasKedelai::with('organisme');
                break;
            case 'kacang_tanah':
                $model = VarietasKacangTanah::with('organisme');
                break;
            case 'kacang_hijau':
                $model = VarietasKacangHijau::with('organisme');
                break;
            default:
                return response()->json(['error' => 'Komoditas tidak valid'], 400);
        }

        // Apply filters
        if ($filters['tahun_min']) {
            $model->where('tahun', '>=', $filters['tahun_min']);
        }
        if ($filters['tahun_max']) {
            $model->where('tahun', '<=', $filters['tahun_max']);
        }
        if ($filters['potensi_hasil_min']) {
            $model->where('potensi_hasil', '>=', $filters['potensi_hasil_min']);
        }
        if ($filters['potensi_hasil_max']) {
            $model->where('potensi_hasil', '<=', $filters['potensi_hasil_max']);
        }
        // ... Add similar filters for other fields

        $results = $model->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $results
        ]);
    }

    public function detail($komoditas, $id)
    {
        switch ($komoditas) {
            case 'kedelai':
                $varietas = VarietasKedelai::with('organisme')->findOrFail($id);
                break;
            case 'kacang_tanah':
                $varietas = VarietasKacangTanah::with('organisme')->findOrFail($id);
                break;
            case 'kacang_hijau':
                $varietas = VarietasKacangHijau::with('organisme')->findOrFail($id);
                break;
            default:
                return response()->json(['error' => 'Komoditas tidak valid'], 400);
        }

        return response()->json([
            'success' => true,
            'data' => $varietas
        ]);
    }
}