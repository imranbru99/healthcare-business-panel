<?php

namespace App\Filament\DeskWidgets;

use App\Models\HealthcareBusinessPanelRecord;
use App\Models\HealthcareBusinessPanelParty;
use App\Models\HealthcareBusinessPanelCash;
use App\Models\HealthcareBusinessPanelCrew;
use App\Models\HealthcareBusinessPanelSupply;
use App\Models\HealthcareBusinessPanelDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Healthcare Business Panel', (string) HealthcareBusinessPanelRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Healthcare Business Panel', (string) HealthcareBusinessPanelParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Nimbusandco', (string) HealthcareBusinessPanelCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Lisbon', (string) HealthcareBusinessPanelCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Healthcare Business Panel', (string) HealthcareBusinessPanelSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Nimbusandco', (string) HealthcareBusinessPanelDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
