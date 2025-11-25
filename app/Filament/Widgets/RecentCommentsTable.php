<?php

namespace App\Filament\Widgets;

use App\Models\TaskComment;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

// ✅ actions unifiées (v4)
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;

class RecentCommentsTable extends BaseWidget
{
    protected static ?string $heading = 'Commentaires récents';
    protected int|string|array $pollingInterval = '30s'; // refresh auto (optionnel)

    public function table(Table $table): Table
    {
        return $table
            ->query(
                TaskComment::query()
                    ->with(['task', 'user'])
                    ->latest()
            )
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('task.title')
                    ->label('Tâche')
                    ->searchable()
                    ->limit(40),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Auteur')
                    ->badge(),

                Tables\Columns\TextColumn::make('comment')
                    ->label('Commentaire')
                    ->wrap()
                    ->limit(80),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Ajouté')
                    ->since(),
            ])
            ->actions([
                
                ViewAction::make(),
                EditAction::make(),
            ])
            ->paginated([10, 25, 50])
            ->defaultPaginationPageOption(10);
    }
}
