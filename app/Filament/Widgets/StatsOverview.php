<?php

namespace App\Filament\Widgets;

use App\Models\Patient;
use App\Models\Rendezvous;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;


class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Patients', Patient::count())
                ->description('Patients enregistrés')
                ->color('success')
                ->icon('heroicon-o-users'),

            Stat::make('Rendez-vous aujourd\'hui', Rendezvous::whereDate('date', today())->count())
                ->description('RDV du jour')
                ->color('warning')
                ->icon('heroicon-o-calendar')
                ->chart(
        Rendezvous::query()
            ->selectRaw('DATE(date) as date, COUNT(*) as count')
            // It's highly recommended to limit this to a recent timeframe (e.g., last 7 or 14 days) 
            // so the sparkline doesn't try to render years of data in a tiny card.
            ->where('date', '>=', now()->subDays(14)) 
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->pluck('count') // Pluck extracts just the 'count' column
            ->toArray()      // Converts it to the simple array Filament expects
    ),

            Stat::make('Total Utilisateurs', User::count())
                ->description('Utilisateurs du système')
                ->color('info')
                ->icon('heroicon-o-user-group'),
            
        ];
    }
}