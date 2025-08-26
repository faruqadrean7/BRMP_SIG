<?php

namespace App\Filament\Widgets;

use App\Models\DeteksiHama;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Carbon\Carbon;

class DeteksiHamaStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $today = DeteksiHama::whereDate('created_at', today())->count();
        $thisMonth = DeteksiHama::whereMonth('created_at', now()->month)->count();
        $completed = DeteksiHama::where('status', 'completed')->count();
        $pending = DeteksiHama::where('status', 'pending')->count();

        return [
            Stat::make('Deteksi Hari Ini', $today)
                ->description('Deteksi hama hari ini')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('success'),
            
            Stat::make('Deteksi Bulan Ini', $thisMonth)
                ->description('Total deteksi bulan ini')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('info'),
            
            Stat::make('Deteksi Selesai', $completed)
                ->description('Deteksi yang selesai')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
            
            Stat::make('Deteksi Pending', $pending)
                ->description('Menunggu pemrosesan')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
        ];
    }
}