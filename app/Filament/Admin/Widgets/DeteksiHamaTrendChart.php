<?php

namespace App\Filament\Widgets;

use App\Models\DeteksiHama;
use Filament\Widgets\ChartWidget;
use Carbon\Carbon;

class DeteksiHamaTrendChart extends ChartWidget
{
    protected static ?string $heading = 'Trend Deteksi Hama (30 Hari Terakhir)';
    protected static string $color = 'success';
    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $data = collect();
        
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $count = DeteksiHama::whereDate('created_at', $date->toDateString())->count();
            
            $data->push([
                'date' => $date->format('M d'),
                'count' => $count,
            ]);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Deteksi',
                    'data' => $data->pluck('count')->toArray(),
                    'borderColor' => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'fill' => true,
                ],
            ],
            'labels' => $data->pluck('date')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
