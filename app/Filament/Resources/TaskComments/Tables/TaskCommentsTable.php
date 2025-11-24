<?php

namespace App\Filament\Resources\TaskComments\Tables;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;


use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;

class TaskCommentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('task.title')
                    ->label('Tâche')
                    ->searchable(),

                TextColumn::make('user.name')
                    ->label('Auteur')
                    ->badge(),

                TextColumn::make('comment')
                    ->label('Commentaire')
                    ->wrap()
                    ->limit(80),

                TextColumn::make('created_at')
                    ->label('Créé')
                    ->since(),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
