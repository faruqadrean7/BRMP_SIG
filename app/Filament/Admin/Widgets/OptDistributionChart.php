<?php
namespace App\Filament\Widgets;

use App\Models\OrgPenTan;
use Filament\Widgets\ChartWidget;

class OptDistributionChart extends ChartWidget
{
    protected static ?string $heading = 'Distribusi OPT berdasarkan Jenis';
    protected static string $color = 'info';
    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $data = OrgPenTan::selectRaw('jenis, COUNT(*) as count')
            ->groupBy('jenis')
            ->pluck('count', 'jenis')
            ->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah OPT',
                    'data' => array_values($data),
                    'backgroundColor' => [
                        '#ef4444', // red for Hama
                        '#f59e0b', // amber for Penyakit
                        '#10b981', // emerald for Gulma
                        '#3b82f6', // blue for Vertebrata
                    ],
                ],
            ],
            'labels' => array_keys($data),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}