<?php

namespace App\Filament\DeskWidgets;

use App\Models\VendorCard;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Vendors', (string) VendorCard::query()->count())
                ->description('Vendordesk records')
                ->color('primary'),
        ];
    }
}
