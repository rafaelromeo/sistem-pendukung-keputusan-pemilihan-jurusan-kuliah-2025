<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\RecommendationLog;
use App\Models\Major;
use Illuminate\Support\Facades\DB;

class RecommendationChart extends ChartWidget
{
    protected static ?string $heading = 'Statistik Rekomendasi Jurusan';

    protected function getData(): array
    {
        // Ambil data jumlah rekomendasi per jurusan
        $data = RecommendationLog::select('recommended_major_id', DB::raw('count(*) as total'))
            ->groupBy('recommended_major_id')
            ->with('major')
            ->get()
            ->map(function ($log) {
                return [
                    'name' => $log->major->name ?? 'Unknown',
                    'total' => $log->total,
                ];
            });

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Rekomendasi',
                    'data' => $data->pluck('total'),
                ],
            ],
            'labels' => $data->pluck('name'),
        ];
    }

    protected function getType(): string
    {
        return 'bar'; // Bisa diganti ke 'pie', 'line', dll
    }
}

