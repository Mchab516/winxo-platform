<?php

namespace App\Filament\Resources\Departments\Tables;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions\Action; // ✅ IMPORT CORRECT POUR FILAMENT V3

class DepartmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Nom du département')
                    ->searchable()
                    ->sortable()
                    ->url(fn($record) => route('filament.admin.resources.departments.view', $record), true),

                Tables\Columns\TextColumn::make('description')
                    ->label('Description')
                    ->limit(40),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i'),
            ])

            ->recordUrl(fn($record) => route(
                'filament.admin.resources.departments.view',
                $record
            ))

            ->emptyStateHeading('Aucun département')
            ->emptyStateDescription('Ajoutez un département pour commencer.')

            ->emptyStateActions([
                Action::make('create')
                    ->label('Créer un département')
                    ->icon('heroicon-o-plus')
                    ->url(route('filament.admin.resources.departments.create'))
                    ->color('primary')
                    ->button(),
            ]);
    }
}
