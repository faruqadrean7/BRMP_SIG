@extends('layouts.app')

@section('content')
<div class="container">
    <div class="jumbotron bg-primary text-white text-center py-5 rounded mb-4">
        <div class="container">
            <h1 class="display-4"><i class="fas fa-leaf"></i> Sistem Informasi Geografis Pertanian</h1>
            <p class="lead">Platform terpadu untuk informasi peta tematik, database varietas tanaman, dan deteksi hama penyakit</p>
            <hr class="my-4 bg-white">
            <p>Temukan informasi lengkap tentang komoditas unggulan di berbagai wilayah Indonesia</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-map fa-4x text-primary mb-3"></i>
                    <h5 class="card-title">Peta Tematik</h5>
                    <p class="card-text">Jelajahi peta interaktif untuk melihat sebaran komoditas unggulan di berbagai wilayah Indonesia dengan informasi detail tentang kondisi tanah dan rekomendasi waktu tanam.</p>
                </div>
                <div class="card-footer">
                    <a href="{{ route('map.index') }}" class="btn btn-primary w-100">
                        <i class="fas fa-map"></i> Buka Peta
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-seedling fa-4x text-success mb-3"></i>
                    <h5 class="card-title">Database Varietas</h5>
                    <p class="card-text">Cari dan bandingkan berbagai varietas kedelai, kacang tanah, dan kacang hijau berdasarkan kriteria yang Anda inginkan seperti potensi hasil, kandungan nutrisi, dan ketahanan hama.</p>
                </div>
                <div class="card-footer">
                    <a href="{{ route('varietas.index') }}" class="btn btn-success w-100">
                        <i class="fas fa-seedling"></i> Cari Varietas
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center">
                    <i class="fas fa-search fa-4x text-warning mb-3"></i>
                    <h5 class="card-title">Deteksi Hama & Penyakit</h5>
                    <p class="card-text">Sistem cerdas untuk mendiagnosa hama dan penyakit tanaman berdasarkan gejala yang terlihat, lengkap dengan rekomendasi metode pengendalian yang tepat.</p>
                </div>
                <div class="card-footer">
                    <a href="{{ route('deteksi.index') }}" class="btn btn-warning w-100">
                        <i class="fas fa-search"></i> Mulai Deteksi
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Features Section -->
    <div class="row mt-5">
        <div class="col-12">
            <h2 class="text-center mb-4">Fitur Unggulan</h2>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="d-flex">
                <div class="me-3 text-primary">
                    <i class="fas fa-map-marked-alt fa-2x"></i>
                </div>
                <div>
                    <h5 class="mt-0">Peta Interaktif</h5>
                    <p>Visualisasi data geografis dengan teknologi Leaflet.js yang memungkinkan eksplorasi detail setiap wilayah dengan informasi koordinat yang akurat.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="d-flex">
                <div class="me-3 text-success">
                    <i class="fas fa-filter fa-2x"></i>
                </div>
                <div>
                    <h5 class="mt-0">Filter Canggih</h5>
                    <p>Sistem pencarian dan filtering yang fleksibel untuk menemukan varietas tanaman berdasarkan berbagai kriteria spesifik sesuai kebutuhan.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="d-flex">
                <div class="me-3 text-info">
                    <i class="fas fa-chart-line fa-2x"></i>
                </div>
                <div>
                    <h5 class="mt-0">Data Komprehensif</h5>
                    <p>Database lengkap mencakup informasi tanah, cuaca, komoditas unggulan, dan karakteristik detail setiap varietas tanaman.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="d-flex">
                <div class="me-3 text-warning">
                    <i class="fas fa-stethoscope fa-2x"></i>
                </div>
                <div>
                    <h5 class="mt-0">Diagnosa Cerdas</h5>
                    <p>Sistem deteksi hama dan penyakit berbasis gejala dengan tingkat akurasi tinggi dan rekomendasi pengendalian yang tepat sasaran.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection