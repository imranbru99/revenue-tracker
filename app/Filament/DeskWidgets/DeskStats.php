<?php

namespace App\Filament\DeskWidgets;

use App\Models\RevenueDay;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Revenue', (string) RevenueDay::query()->count())
                ->description('Revenueline records')
                ->color('primary'),
        ];
    }
}
