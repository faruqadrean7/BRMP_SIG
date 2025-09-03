<?php

// ProvinsiSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TabProvinsi;

class ProvinsiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $provinsis = [
            // Pulau Sumatera
            ['nama_provinsi' => 'Aceh', 'latitude' => 4.695135, 'longitude' => 96.749397],
            ['nama_provinsi' => 'Sumatera Utara', 'latitude' => 2.115355, 'longitude' => 99.545091],
            ['nama_provinsi' => 'Sumatera Barat', 'latitude' => -0.871583, 'longitude' => 100.465063],
            ['nama_provinsi' => 'Riau', 'latitude' => 0.509800, 'longitude' => 101.520921],
            ['nama_provinsi' => 'Jambi', 'latitude' => -1.485183, 'longitude' => 102.164860],
            ['nama_provinsi' => 'Sumatera Selatan', 'latitude' => -3.319437, 'longitude' => 103.916781],
            ['nama_provinsi' => 'Bengkulu', 'latitude' => -3.566371, 'longitude' => 102.345674],
            ['nama_provinsi' => 'Lampung', 'latitude' => -4.551699, 'longitude' => 105.405295],
            ['nama_provinsi' => 'Kepulauan Bangka Belitung', 'latitude' => -2.483189, 'longitude' => 106.539353],
            ['nama_provinsi' => 'Kepulauan Riau', 'latitude' => 0.170460, 'longitude' => 104.478988],

            // Pulau Jawa
            ['nama_provinsi' => 'DKI Jakarta', 'latitude' => -6.211544, 'longitude' => 106.845172],
            ['nama_provinsi' => 'Jawa Barat', 'latitude' => -7.090911, 'longitude' => 107.668887],
            ['nama_provinsi' => 'Jawa Tengah', 'latitude' => -7.150975, 'longitude' => 110.140259],
            ['nama_provinsi' => 'DI Yogyakarta', 'latitude' => -7.795557, 'longitude' => 110.369446],
            ['nama_provinsi' => 'Jawa Timur', 'latitude' => -7.536064, 'longitude' => 112.238402],
            ['nama_provinsi' => 'Banten', 'latitude' => -6.405817, 'longitude' => 106.064015],

            // Pulau Kalimantan
            ['nama_provinsi' => 'Kalimantan Barat', 'latitude' => -0.278783, 'longitude' => 111.472718],
            ['nama_provinsi' => 'Kalimantan Tengah', 'latitude' => -1.492080, 'longitude' => 113.818222],
            ['nama_provinsi' => 'Kalimantan Selatan', 'latitude' => -3.316698, 'longitude' => 114.590001],
            ['nama_provinsi' => 'Kalimantan Timur', 'latitude' => 0.525049, 'longitude' => 116.423719],
            ['nama_provinsi' => 'Kalimantan Utara', 'latitude' => 2.898801, 'longitude' => 116.711804],

            // Pulau Sulawesi
            ['nama_provinsi' => 'Sulawesi Utara', 'latitude' => 1.259503, 'longitude' => 124.901192],
            ['nama_provinsi' => 'Sulawesi Tengah', 'latitude' => -1.430025, 'longitude' => 121.445657],
            ['nama_provinsi' => 'Sulawesi Selatan', 'latitude' => -3.649669, 'longitude' => 119.951554],
            ['nama_provinsi' => 'Sulawesi Tenggara', 'latitude' => -4.012529, 'longitude' => 122.502859],
            ['nama_provinsi' => 'Gorontalo', 'latitude' => 0.697699, 'longitude' => 122.446869],
            ['nama_provinsi' => 'Sulawesi Barat', 'latitude' => -2.844111, 'longitude' => 119.232078],

            // Pulau Bali & Nusa Tenggara
            ['nama_provinsi' => 'Bali', 'latitude' => -8.340539, 'longitude' => 115.091940],
            ['nama_provinsi' => 'Nusa Tenggara Barat', 'latitude' => -8.652150, 'longitude' => 117.361665],
            ['nama_provinsi' => 'Nusa Tenggara Timur', 'latitude' => -8.583333, 'longitude' => 120.650000],

            // Pulau Maluku & Papua
            ['nama_provinsi' => 'Maluku', 'latitude' => -3.238462, 'longitude' => 128.016986],
            ['nama_provinsi' => 'Maluku Utara', 'latitude' => 1.486249, 'longitude' => 127.846664],
            ['nama_provinsi' => 'Papua', 'latitude' => -4.269992, 'longitude' => 138.625123],
            ['nama_provinsi' => 'Papua Barat', 'latitude' => -1.388836, 'longitude' => 132.848834],
            ['nama_provinsi' => 'Papua Pegunungan', 'latitude' => -4.0089, 'longitude' => 139.1171],
            ['nama_provinsi' => 'Papua Selatan', 'latitude' => -7.3117, 'longitude' => 138.8344],
            ['nama_provinsi' => 'Papua Tengah', 'latitude' => -3.8569, 'longitude' => 136.2155],
            ['nama_provinsi' => 'Papua Barat Daya', 'latitude' => -0.8384, 'longitude' => 131.5471],
        ];

        foreach ($provinsis as $provinsi) {
            TabProvinsi::create($provinsi);
        }
    }
}
