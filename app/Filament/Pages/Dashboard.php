<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use App\Filament\Widgets\StatsOverview;
use App\Filament\Widgets\MyTasksTable;
use App\Filament\Widgets\RecentCommentsTable;

class Dashboard extends BaseDashboard
{
    public function getWidgets(): array
    {
        return [
            StatsOverview::class,
            // (on ajoutera ces deux-là après les avoir créés)
            // MyTasksTable::class,
            // RecentCommentsTable::class,
        ];
    }
}
