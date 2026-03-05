<?php

namespace App\Filament\Widgets;

use App\Models\ProgramKerja;
use Filament\Widgets\DoughnutChartWidget;

class ProgramKerjaChartWidget extends DoughnutChartWidget
{
    protected ?string $heading = 'Status Program Kerja';

    protected ?string $description = 'Distribusi status program kerja saat ini';

    protected string $color = 'warning';

    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 1;

    protected function getData(): array
    {
        $perencanaan = ProgramKerja::where('status', 'perencanaan')->count();
        $berjalan = ProgramKerja::where('status', 'berjalan')->count();
        $selesai = ProgramKerja::where('status', 'selesai')->count();
        $dibatalkan = ProgramKerja::where('status', 'dibatalkan')->count();

        return [
            'datasets' => [
                [
                    'label' => 'Program Kerja',
                    'data' => [$perencanaan, $berjalan, $selesai, $dibatalkan],
                    'backgroundColor' => [
                        'rgba(156, 163, 175, 0.8)',  // gray - perencanaan
                        'rgba(59, 130, 246, 0.8)',   // blue - berjalan
                        'rgba(34, 197, 94, 0.8)',    // green - selesai
                        'rgba(239, 68, 68, 0.8)',    // red - dibatalkan
                    ],
                    'borderColor' => [
                        'rgb(156, 163, 175)',
                        'rgb(59, 130, 246)',
                        'rgb(34, 197, 94)',
                        'rgb(239, 68, 68)',
                    ],
                    'borderWidth' => 2,
                ],
            ],
            'labels' => ['Perencanaan', 'Berjalan', 'Selesai', 'Dibatalkan'],
        ];
    }
}
