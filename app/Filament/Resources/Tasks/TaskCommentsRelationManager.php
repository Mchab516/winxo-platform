<?php

// app/Filament/Resources/Tasks/TaskCommentsRelationManager.php
namespace App\Filament\Resources\Tasks;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Forms;
use Filament\Tables\Table;

class TaskCommentsRelationManager extends RelationManager
{
    protected static string $relationship = 'comments'; // Task::comments()

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Forms\Components\Textarea::make('comment')
                ->label('Commentaire')
                ->required()
                ->rows(4),

            Forms\Components\FileUpload::make('files')
                ->label('Pièces jointes')
                ->multiple()
                ->directory('task-comments')    // storage/app/task-comments
                ->visibility('private')          // ou 'public' si tu préfères
                ->preserveFilenames(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('user.name')->label('Auteur')->badge(),
                \Filament\Tables\Columns\TextColumn::make('comment')->label('Commentaire')->wrap()->limit(120),
                \Filament\Tables\Columns\TextColumn::make('created_at')->label('Ajouté')->since(),
            ])
            ->headerActions([
                \Filament\Actions\CreateAction::make()
                    // injecte l'auteur connecté à la création
                    ->mutateFormDataUsing(fn ($data) => $data + ['user_id' => auth()->id()]),
            ])
            ->actions([
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
