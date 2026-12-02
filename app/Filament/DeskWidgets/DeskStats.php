<?php

namespace App\Filament\DeskWidgets;

use App\Models\RivalNote;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Rivals', (string) RivalNote::query()->count())
                ->description('Rivalnote records')
                ->color('primary'),
        ];
    }
}
