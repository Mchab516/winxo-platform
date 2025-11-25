<?php

namespace App\Filament\Widgets;

use App\Models\Task;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

// ✅ Actions unifiées (v4)
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;

class MyTasksTable extends BaseWidget
{
    protected static ?string $heading = 'Mes tâches';

    // (optionnel) auto-refresh
    protected int|string|array $pollingInterval = '30s';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Task::query()
                    ->latest()
                    // ->whereHas('assignedUsers', fn ($q) => $q->where('users.id', auth()->id())) // si tu veux "assignées à moi"
            )
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Titre')
                    ->searchable()
                    ->limit(40),

                Tables\Columns\TextColumn::make('department.name')
                    ->label('Département')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('priority')
                    ->label('Priorité')
                    ->badge()
                    ->colors([
                        'success' => 'low',
                        'primary' => 'normal',
                        'warning' => 'high',
                        'danger'  => 'critical',
                    ]),

                Tables\Columns\TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->colors([
                        'gray'    => 'not_started',
                        'info'    => 'in_progress',
                        'warning' => 'paused',
                        'danger'  => 'late',
                        'success' => 'completed',
                    ]),

                Tables\Columns\TextColumn::make('deadline')
                    ->label('Deadline')
                    ->date('d/m/Y'),
            ])
            ->actions([
                
                ViewAction::make(),
                EditAction::make(),
            ]);
    }
}
