<?php

namespace App\Filament\Widgets;

use App\Models\Anggota;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\ProgramKerja;
use App\Models\Pesan;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Cache;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = -2;

    protected ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
        // Cache all stats for 5 minutes to reduce query load
        $stats = Cache::remember('dashboard_stats', 300, function () {
            return [
                'totalAnggota' => Anggota::count(),
                'anggotaAktif' => Anggota::where('status_aktif', true)->count(),
                'totalBerita' => Berita::count(),
                'beritaPublished' => Berita::where('status', 'published')->count(),
                'totalProker' => ProgramKerja::count(),
                'prokerBerjalan' => ProgramKerja::where('status', 'berjalan')->count(),
                'prokerSelesai' => ProgramKerja::where('status', 'selesai')->count(),
                'totalGaleri' => Galeri::count(),
                'totalPesan' => Pesan::count(),
                'pesanBaru' => Pesan::whereDate('created_at', today())->count(),
                'pesanBelumBaca' => Pesan::where('is_read', false)->count(),
            ];
        });

        // Cache sparkline data for 5 minutes
        $beritaChart = Cache::remember('dashboard_berita_chart', 300, function () {
            return collect(range(5, 0))->map(function ($monthsAgo) {
                $date = now()->subMonths($monthsAgo);
                return Berita::whereMonth('created_at', $date->month)
                    ->whereYear('created_at', $date->year)
                    ->count();
            })->toArray();
        });

        $anggotaChart = Cache::remember('dashboard_anggota_chart', 300, function () {
            return collect(range(5, 0))->map(function ($monthsAgo) {
                $date = now()->subMonths($monthsAgo);
                return Anggota::whereMonth('created_at', $date->month)
                    ->whereYear('created_at', $date->year)
                    ->count();
            })->toArray();
        });

        return [
            Stat::make('Total Anggota', $stats['totalAnggota'])
                ->description("{$stats['anggotaAktif']} anggota aktif")
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('primary')
                ->chart($anggotaChart),
            Stat::make('Total Berita', $stats['totalBerita'])
                ->description("{$stats['beritaPublished']} sudah dipublish")
                ->descriptionIcon('heroicon-m-newspaper')
                ->color('success')
                ->chart($beritaChart),
            Stat::make('Program Kerja', $stats['totalProker'])
                ->description("{$stats['prokerBerjalan']} berjalan, {$stats['prokerSelesai']} selesai")
                ->descriptionIcon('heroicon-m-clipboard-document-list')
                ->color('warning'),
            Stat::make('Pesan Masuk', $stats['totalPesan'])
                ->description("{$stats['pesanBelumBaca']} belum dibaca")
                ->descriptionIcon('heroicon-m-chat-bubble-left-ellipsis')
                ->color('danger'),
        ];
    }
}
