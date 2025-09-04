@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div class="row text-center mb-4">
                        <div class="col-md-3 mb-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <i class="fas fa-map fa-2x mb-2"></i>
                                    <h4>{{ $stats['provinsi_count'] }}</h4>
                                    <p class="mb-0">Provinsi</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <i class="fas fa-map-pin fa-2x mb-2"></i>
                                    <h4>{{ $stats['kecamatan_count'] }}</h4>
                                    <p class="mb-0">Kecamatan</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <i class="fas fa-seedling fa-2x mb-2"></i>
                                    <h4>{{ $stats['varietas_kedelai_count'] + $stats['varietas_kacang_tanah_count'] + $stats['varietas_kacang_hijau_count'] }}</h4>
                                    <p class="mb-0">Total Varietas</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <i class="fas fa-file-alt fa-2x mb-2"></i>
                                    <h4>{{ $stats['laporan_count'] }}</h4>
                                    <p class="mb-0">Laporan Deteksi</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5><i class="fas fa-rocket"></i> Akses Cepat</h5>
                                </div>
                                <div class="card-body">
                                    <div class="list-group list-group-flush">
                                        <a href="{{ route('map.index') }}" class="list-group-item list-group-item-action d-flex align-items-center">
                                            <i class="fas fa-map me-3 text-primary"></i>
                                            <div>
                                                <h6 class="mb-1">Buka Peta Tematik</h6>
                                                <p class="mb-0 text-muted small">Jelajahi peta interaktif komoditas unggulan</p>
                                            </div>
                                        </a>
                                        <a href="{{ route('varietas.index') }}" class="list-group-item list-group-item-action d-flex align-items-center">
                                            <i class="fas fa-seedling me-3 text-success"></i>
                                            <div>
                                                <h6 class="mb-1">Cari Varietas</h6>
                                                <p class="mb-0 text-muted small">Filter dan bandingkan varietas tanaman</p>
                                            </div>
                                        </a>
                                        <a href="{{ route('deteksi.index') }}" class="list-group-item list-group-item-action d-flex align-items-center">
                                            <i class="fas fa-search me-3 text-warning"></i>
                                            <div>
                                                <h6 class="mb-1">Deteksi Hama</h6>
                                                <p class="mb-0 text-muted small">Diagnosa hama dan penyakit tanaman</p>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5><i class="fas fa-chart-bar"></i> Statistik Database</h5>
                                </div>
                                <div class="card-body">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <div>
                                                <i class="fas fa-leaf text-success me-2"></i>
                                                Varietas Kedelai
                                            </div>
                                            <span class="badge bg-success rounded-pill">{{ $stats['varietas_kedelai_count'] }}</span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <div>
                                                <i class="fas fa-seedling text-warning me-2"></i>
                                                Varietas Kacang Tanah
                                            </div>
                                            <span class="badge bg-warning rounded-pill">{{ $stats['varietas_kacang_tanah_count'] }}</span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <div>
                                                <i class="fas fa-spa text-info me-2"></i>
                                                Varietas Kacang Hijau
                                            </div>
                                            <span class="badge bg-info rounded-pill">{{ $stats['varietas_kacang_hijau_count'] }}</span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <div>
                                                <i class="fas fa-exclamation-triangle text-danger me-2"></i>
                                                Laporan Deteksi
                                            </div>
                                            <span class="badge bg-danger rounded-pill">{{ $stats['laporan_count'] }}</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Recent Activity Section -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5><i class="fas fa-clock"></i> Informasi Sistem</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6>Fitur Tersedia</h6>
                                            <ul class="list-unstyled">
                                                <li><i class="fas fa-check text-success me-2"></i>Peta Interaktif dengan Leaflet.js</li>
                                                <li><i class="fas fa-check text-success me-2"></i>Filter Varietas Min-Max</li>
                                                <li><i class="fas fa-check text-success me-2"></i>Sistem Deteksi Hama Cerdas</li>
                                                <li><i class="fas fa-check text-success me-2"></i>Database Komoditas Lengkap</li>
                                            </ul>
                                        </div>
                                        <div class="col-md-6">
                                            <h6>Status Sistem</h6>
                                            <ul class="list-unstyled">
                                                <li><i class="fas fa-circle text-success me-2"></i>Database: Online</li>
                                                <li><i class="fas fa-circle text-success me-2"></i>API: Aktif</li>
                                                <li><i class="fas fa-circle text-success me-2"></i>Maps: Tersedia</li>
                                                <li><i class="fas fa-circle text-success me-2"></i>Upload: Berfungsi</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection