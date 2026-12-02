<?php

namespace App\Filament\DeskWidgets;

use App\Models\PlateLog;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Plate', (string) PlateLog::query()->count())
                ->description('Plate records')
                ->color('primary'),
        ];
    }
}
