<?php

namespace App\Filament\Widgets;

use App\Models\Task;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Builder;

class StatsOverview extends BaseWidget
{
    // ⬅️ NE PAS mettre "static" ici
    protected ?string $heading = 'Aperçu';

    // Si tu as ajouté d’autres propriétés, garde-les non statiques aussi
    // protected ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
        $total = Task::count();

        $inProgress = Task::where('status', 'in_progress')->count();

        $overdue = Task::query()
            ->whereIn('status', ['not_started', 'in_progress', 'paused', 'late'])
            ->whereDate('deadline', '<', now()->toDateString())
            ->count();

        return [
            Stat::make('Tâches totales', (string) $total)
                ->description('Toutes les tâches')
                ->icon('heroicon-o-clipboard-document'),

            Stat::make('En cours', (string) $inProgress)
                ->description('Statut: En cours')
                ->color('info')
                ->icon('heroicon-o-play-circle'),

            Stat::make('En retard', (string) $overdue)
                ->description('Deadline dépassée')
                ->color('danger')
                ->icon('heroicon-o-exclamation-triangle'),
        ];
    }
}
