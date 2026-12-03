<?php

namespace App\Filament\DeskWidgets;

use App\Models\BusinessOperationsRecord;
use App\Models\BusinessOperationsParty;
use App\Models\BusinessOperationsCash;
use App\Models\BusinessOperationsCrew;
use App\Models\BusinessOperationsSupply;
use App\Models\BusinessOperationsDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Business Operations', (string) BusinessOperationsRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Business Operations', (string) BusinessOperationsParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live party rows')->color('primary'),            Stat::make('Money · Goldenpoint', (string) BusinessOperationsCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Karachi', (string) BusinessOperationsCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Business Operations', (string) BusinessOperationsSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Goldenpoint', (string) BusinessOperationsDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live diary rows')->color('primary'),
        ];
    }
}
