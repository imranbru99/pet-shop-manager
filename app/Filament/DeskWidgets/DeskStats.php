<?php

namespace App\Filament\DeskWidgets;

use App\Models\PetShopManagerRecord;
use App\Models\PetShopManagerParty;
use App\Models\PetShopManagerCash;
use App\Models\PetShopManagerCrew;
use App\Models\PetShopManagerSupply;
use App\Models\PetShopManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Pet Shop Manager', (string) PetShopManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Pet Shop Manager', (string) PetShopManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live party rows')->color('primary'),            Stat::make('Money · Keeldock', (string) PetShopManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Sao Paulo', (string) PetShopManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Pet Shop Manager', (string) PetShopManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Keeldock', (string) PetShopManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'BRL') . ' · live diary rows')->color('primary'),
        ];
    }
}
