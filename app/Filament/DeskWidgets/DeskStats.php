<?php

namespace App\Filament\DeskWidgets;

use App\Models\EducationMarketingRecord;
use App\Models\EducationMarketingParty;
use App\Models\EducationMarketingCash;
use App\Models\EducationMarketingCrew;
use App\Models\EducationMarketingSupply;
use App\Models\EducationMarketingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Education Marketing', (string) EducationMarketingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Education Marketing', (string) EducationMarketingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live party rows')->color('primary'),            Stat::make('Money · Orchardroom', (string) EducationMarketingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Warsaw', (string) EducationMarketingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Education Marketing', (string) EducationMarketingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Orchardroom', (string) EducationMarketingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live diary rows')->color('primary'),
        ];
    }
}
