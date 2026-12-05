<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class TicketCategoryChart extends ApexChartWidget
{
    protected static ?string $chartId = 'ticketCategoryChart';

    protected static ?string $heading = 'Kategori Kendala Terbanyak';

    protected static ?int $sort = 4;

    protected function getOptions(): array
    {
        $categories = Category::withCount('tickets')
            ->having('tickets_count', '>', 0)
            ->orderByDesc('tickets_count')
            ->limit(6)
            ->get();

        $labels = $categories->map(function ($cat) {
            // Shorten label for neat chart display
            $name = $cat->name;
            if (str_contains($name, '(')) {
                $name = trim(explode('(', $name)[0]);
            }
            return $name;
        })->toArray();

        $series = $categories->pluck('tickets_count')->toArray();

        return [
            'chart' => [
                'type' => 'donut',
                'height' => 300,
            ],
            'series' => $series,
            'labels' => $labels,
            'colors' => ['#0d9488', '#06b6d4', '#10b981', '#f59e0b', '#8b5cf6', '#6366f1'],
            'legend' => [
                'position' => 'bottom',
                'fontWeight' => 600,
            ],
            'dataLabels' => [
                'enabled' => true,
            ],
        ];
    }
}

