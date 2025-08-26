<?php

// 1. Stats Overview Widget
namespace App\Filament\Widgets;

use App\Models\TabProvinsi;
use App\Models\TabKabupaten;
use App\Models\TabKecamatan;
use App\Models\OrgPenTan;
use App\Models\VarietasKedelai;
use App\Models\VarietasKacangTanah;
use App\Models\VarietasKacangHijau;
use App\Models\DeteksiHama;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Provinsi', TabProvinsi::count())
                ->description('Provinsi terdaftar')
                ->descriptionIcon('heroicon-m-map')
                ->color('success'),
            
            Stat::make('Total Kabupaten', TabKabupaten::count())
                ->description('Kabupaten terdaftar')
                ->descriptionIcon('heroicon-m-building-office-2')
                ->color('info'),
            
            Stat::make('Total Kecamatan', TabKecamatan::count())
                ->description('Kecamatan terdaftar')
                ->descriptionIcon('heroicon-m-map-pin')
                ->color('warning'),
            
            Stat::make('Total OPT', OrgPenTan::count())
                ->description('Organisme Pengganggu Tanaman')
                ->descriptionIcon('heroicon-m-bug-ant')
                ->color('danger'),
        ];
    }
}