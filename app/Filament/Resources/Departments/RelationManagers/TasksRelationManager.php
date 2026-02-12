<?php

namespace App\Filament\Resources\Departments\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Forms;
use Filament\Tables\Table;
use Filament\Tables;

class TasksRelationManager extends RelationManager
{
    protected static string $relationship = 'tasks'; // Department::tasks()

    public function form(Schema $schema): Schema
    {
        // On ne permet pas la création/édition complète ici, juste une base si besoin
        return $schema->components([
            Forms\Components\TextInput::make('title')
                ->label('Titre')
                ->required(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Titre')
                    ->searchable()
                    ->limit(40),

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
            ->headerActions([
                \Filament\Actions\CreateAction::make(),
            ])
            ->actions([
                \Filament\Actions\ViewAction::make(),
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }
}

