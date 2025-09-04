<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\OrgPenTan;
use App\Models\Gejala;
use App\Models\Pengendalian;
use App\Models\Tanaman;
use App\Models\LaporanDeteksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DeteksiController extends Controller
{
    public function index()
    {
        return view('deteksi.index');
    }

    public function getGejala(Request $request)
    {
        $bagian = $request->get('bagian_tanaman');
        
        $query = Gejala::with('organisme');
        
        if ($bagian) {
            $query->where('bagian_tanaman', $bagian);
        }
        
        $gejala = $query->get();
        
        return response()->json([
            'success' => true,
            'data' => $gejala
        ]);
    }

    public function diagnosa(Request $request)
    {
        $gejalaIds = $request->get('gejala_ids', []);
        
        if (empty($gejalaIds)) {
            return response()->json(['error' => 'Pilih minimal satu gejala'], 400);
        }

        // Find organisms that have the selected symptoms
        $organisme = OrgPenTan::whereHas('gejala', function($query) use ($gejalaIds) {
            $query->whereIn('gejala.id', $gejalaIds);
        })->with(['gejala', 'pengendalian.insektisida'])
          ->get();

        // Calculate match percentage for each organism
        $results = $organisme->map(function($org) use ($gejalaIds) {
            $matchingSymptoms = $org->gejala->whereIn('id', $gejalaIds)->count();
            $totalSymptoms = $org->gejala->count();
            $matchPercentage = $totalSymptoms > 0 ? ($matchingSymptoms / $totalSymptoms) * 100 : 0;
            
            return [
                'organisme' => $org,
                'match_percentage' => round($matchPercentage, 2),
                'matching_symptoms' => $matchingSymptoms,
                'total_symptoms' => $totalSymptoms
            ];
        })->sortByDesc('match_percentage');

        return response()->json([
            'success' => true,
            'data' => $results->values()
        ]);
    }

    public function submitLaporan(Request $request)
    {
        $request->validate([
            'tanaman_id' => 'required|exists:tanaman,id',
            'org_pen_tan_id' => 'nullable|exists:org_pen_tan,id',
            'varietas_id' => 'nullable|string',
            'foto' => 'nullable|image|max:5120',
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string'
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('laporan-deteksi', 'public');
        }

        $laporan = LaporanDeteksi::create([
            'user_id' => Auth::id(),
            'tanaman_id' => $request->tanaman_id,
            'org_pen_tan_id' => $request->org_pen_tan_id,
            'varietas_id' => $request->varietas_id,
            'foto_path' => $fotoPath,
            'deskripsi' => $request->deskripsi,
            'lokasi' => $request->lokasi,
            'status' => 'pending'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Laporan berhasil dikirim',
            'data' => $laporan
        ]);
    }

    public function getTanaman()
    {
        $tanaman = Tanaman::all();
        
        return response()->json([
            'success' => true,
            'data' => $tanaman
        ]);
    }
}