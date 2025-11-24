<?php

namespace App\Filament\Resources\Tasks;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;          
use Filament\Forms;                   
use Filament\Tables;                  
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Facades\Auth; 

class TaskCommentsRelationManager extends RelationManager
{
    /** nom de la relation sur le modèle Task */
    protected static string $relationship = 'comments';

    protected static ?string $title = 'Commentaires';
    protected static ?string $recordTitleAttribute = 'comment';

    // ✅ NON-STATIC
    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Forms\Components\Textarea::make('comment')
                ->label('Commentaire')
                ->rows(4)
                ->required(),
            Forms\Components\Hidden::make('user_id')
                ->default(fn () => Auth::id()), 
        ]);
    }

    // ✅ NON-STATIC
    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')->label('Auteur')->badge(),
                TextColumn::make('comment')->label('Commentaire')->wrap()->limit(120),
                TextColumn::make('created_at')->label('Ajouté')->since(),
            ])
            ->headerActions([
                \Filament\Actions\CreateAction::make()->label('Ajouter'),
            ])
            ->actions([
                \Filament\Actions\EditAction::make()->label('Modifier'),
                \Filament\Actions\DeleteAction::make()->label('Supprimer'),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
