<?php

namespace App\Filament\DeskWidgets;

use App\Models\RetailMarketingPlannerRecord;
use App\Models\RetailMarketingPlannerParty;
use App\Models\RetailMarketingPlannerCash;
use App\Models\RetailMarketingPlannerCrew;
use App\Models\RetailMarketingPlannerSupply;
use App\Models\RetailMarketingPlannerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Retail Marketing Planner', (string) RetailMarketingPlannerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Retail Marketing Planner', (string) RetailMarketingPlannerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live party rows')->color('primary'),            Stat::make('Money · Marrowlane', (string) RetailMarketingPlannerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Singapore', (string) RetailMarketingPlannerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Retail Marketing Planner', (string) RetailMarketingPlannerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Marrowlane', (string) RetailMarketingPlannerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'SGD') . ' · live diary rows')->color('primary'),
        ];
    }
}
