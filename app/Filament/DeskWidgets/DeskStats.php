<?php

namespace App\Filament\DeskWidgets;

use App\Models\PurchaseOrderTransportRecord;
use App\Models\PurchaseOrderTransportParty;
use App\Models\PurchaseOrderTransportCash;
use App\Models\PurchaseOrderTransportCrew;
use App\Models\PurchaseOrderTransportSupply;
use App\Models\PurchaseOrderTransportDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Purchase Order Transport', (string) PurchaseOrderTransportRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Purchase Order Transport', (string) PurchaseOrderTransportParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live party rows')->color('primary'),            Stat::make('Money · Oakline', (string) PurchaseOrderTransportCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Buenos Aires', (string) PurchaseOrderTransportCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Purchase Order Transport', (string) PurchaseOrderTransportSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Oakline', (string) PurchaseOrderTransportDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live diary rows')->color('primary'),
        ];
    }
}
