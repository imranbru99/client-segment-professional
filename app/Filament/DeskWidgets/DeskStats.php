<?php

namespace App\Filament\DeskWidgets;

use App\Models\ClientSegmentProfessionalRecord;
use App\Models\ClientSegmentProfessionalParty;
use App\Models\ClientSegmentProfessionalCash;
use App\Models\ClientSegmentProfessionalCrew;
use App\Models\ClientSegmentProfessionalSupply;
use App\Models\ClientSegmentProfessionalDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Client Segment Professional', (string) ClientSegmentProfessionalRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Client Segment Professional', (string) ClientSegmentProfessionalParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live party rows')->color('primary'),            Stat::make('Money · Marrowgate', (string) ClientSegmentProfessionalCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Jakarta', (string) ClientSegmentProfessionalCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Client Segment Professional', (string) ClientSegmentProfessionalSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Marrowgate', (string) ClientSegmentProfessionalDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live diary rows')->color('primary'),
        ];
    }
}
