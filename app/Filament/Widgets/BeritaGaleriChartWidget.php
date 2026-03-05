<?php

namespace App\Filament\Widgets;

use App\Models\Berita;
use App\Models\Galeri;
use Filament\Widgets\BarChartWidget;

class BeritaGaleriChartWidget extends BarChartWidget
{
    protected ?string $heading = 'Berita & Galeri per Bulan';

    protected ?string $description = 'Statistik konten 6 bulan terakhir';

    protected string $color = 'success';

    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 1;

    protected function getData(): array
    {
        $labels = [];
        $beritaData = [];
        $galeriData = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $labels[] = $date->translatedFormat('M Y');

            $beritaData[] = Berita::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();

            $galeriData[] = Galeri::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Berita',
                    'data' => $beritaData,
                    'backgroundColor' => 'rgba(34, 197, 94, 0.7)',
                    'borderColor' => 'rgb(34, 197, 94)',
                    'borderWidth' => 2,
                    'borderRadius' => 6,
                ],
                [
                    'label' => 'Galeri',
                    'data' => $galeriData,
                    'backgroundColor' => 'rgba(59, 130, 246, 0.7)',
                    'borderColor' => 'rgb(59, 130, 246)',
                    'borderWidth' => 2,
                    'borderRadius' => 6,
                ],
            ],
            'labels' => $labels,
        ];
    }
}
