<?php

namespace App\Filament\DeskWidgets;

use App\Models\ApiCall;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('API log', (string) ApiCall::query()->count())
                ->description('Apilog records')
                ->color('primary'),
        ];
    }
}
