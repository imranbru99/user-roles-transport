<?php

namespace App\Filament\DeskWidgets;

use App\Models\UserRolesTransportRecord;
use App\Models\UserRolesTransportParty;
use App\Models\UserRolesTransportCash;
use App\Models\UserRolesTransportCrew;
use App\Models\UserRolesTransportSupply;
use App\Models\UserRolesTransportDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('User Roles Transport', (string) UserRolesTransportRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · User Roles Transport', (string) UserRolesTransportParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live party rows')->color('primary'),            Stat::make('Money · Juniperline', (string) UserRolesTransportCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Riyadh', (string) UserRolesTransportCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · User Roles Transport', (string) UserRolesTransportSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Juniperline', (string) UserRolesTransportDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live diary rows')->color('primary'),
        ];
    }
}
