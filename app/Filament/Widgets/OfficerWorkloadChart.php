<?php

namespace App\Filament\Widgets;

use App\Models\Ticket;
use App\Models\User;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class OfficerWorkloadChart extends ApexChartWidget
{
    protected static ?string $chartId = 'officerWorkloadChart';

    protected static ?string $heading = 'Beban Kerja & Penugasan Tim IT';

    protected static ?int $sort = 2;

    protected function getOptions(): array
    {
        $officers = User::whereNotNull('identity')
            ->where('email', '!=', 'superadmin@example.com')
            ->get();

        if ($officers->isEmpty()) {
            $officers = User::take(4)->get();
        }

        $categories = [];
        $activeSeries = [];
        $doneSeries = [];

        foreach ($officers as $user) {
            $shortName = explode(' ', $user->name)[0];
            $categories[] = $shortName;

            $activeSeries[] = Ticket::where('responsible_id', $user->id)
                ->whereIn('ticket_statuses_id', [1, 2, 3, 4])
                ->count();

            $doneSeries[] = Ticket::where('responsible_id', $user->id)
                ->whereIn('ticket_statuses_id', [5, 6])
                ->count();
        }

        return [
            'chart' => [
                'type' => 'bar',
                'height' => 300,
                'toolbar' => ['show' => false],
            ],
            'series' => [
                [
                    'name' => 'Sedang Ditangani (Aktif)',
                    'data' => $activeSeries,
                ],
                [
                    'name' => 'Tuntas Diselesaikan',
                    'data' => $doneSeries,
                ],
            ],
            'xaxis' => [
                'categories' => $categories,
                'labels' => [
                    'style' => [
                        'fontWeight' => 600,
                    ],
                ],
            ],
            'colors' => ['#f59e0b', '#10b981'],
            'plotOptions' => [
                'bar' => [
                    'horizontal' => false,
                    'columnWidth' => '50%',
                    'borderRadius' => 6,
                ],
            ],
            'dataLabels' => [
                'enabled' => true,
            ],
            'legend' => [
                'position' => 'top',
                'fontWeight' => 600,
            ],
        ];
    }
}
