<?php

namespace App\Filament\Widgets;

use App\Models\VarietasKedelai;
use App\Models\VarietasKacangTanah;
use App\Models\VarietasKacangHijau;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class VarietasStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Varietas Kedelai', VarietasKedelai::count())
                ->description('Total varietas kedelai')
                ->descriptionIcon('heroicon-m-beaker')
                ->color('success'),
            
            Stat::make('Varietas Kacang Tanah', VarietasKacangTanah::count())
                ->description('Total varietas kacang tanah')
                ->descriptionIcon('heroicon-m-beaker')
                ->color('warning'),
            
            Stat::make('Varietas Kacang Hijau', VarietasKacangHijau::count())
                ->description('Total varietas kacang hijau')
                ->descriptionIcon('heroicon-m-beaker')
                ->color('info'),
        ];
    }
}