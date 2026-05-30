<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Rendezvous;

class RendezvousChart extends ChartWidget
{
    
    protected static ?int $sort = 2;
    protected static ?string $heading = 'Nombre de rendez-vous par jour';
    
    // Optional: make it span the full width of the dashboard
    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        // 1. Fetch the data using your custom query
        $rendezvousData = Rendezvous::query()
            ->selectRaw('DATE(date) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // 2. Pass the data into the chart structure
        return [
            'datasets' => [
                [
                    'label' => 'Rendez-vous',
                    'data' => $rendezvousData->pluck('count')->toArray(),
                    'borderColor' => '#3b82f6', // Primary color (blue)
                    'backgroundColor' => 'rgba(59, 130, 246, 0.5)',
                ],
            ],
            // Extract just the dates for the X-axis labels
            'labels' => $rendezvousData->pluck('date')->toArray(), 
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
