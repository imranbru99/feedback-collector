<?php

namespace App\Filament\DeskWidgets;

use App\Models\VoiceCard;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Voices', (string) VoiceCard::query()->count())
                ->description('Voicecard records')
                ->color('primary'),
        ];
    }
}
