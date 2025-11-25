<?php

namespace App\Filament\Resources\TaskComments;

use App\Models\TaskComment;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Forms;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Support\Icons\Heroicon;
use App\Filament\Resources\TaskComments\Pages;


// 👉 types exacts exigés par Resource en v4
use BackedEnum;
use UnitEnum;

// Actions v4
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;

class TaskCommentResource extends Resource
{
    protected static ?string $model = TaskComment::class;

    // v4: BackedEnum|string|null
    protected static BackedEnum|string|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    // v4: UnitEnum|string|null (type doit matcher exactement)
    protected static string|UnitEnum|null $navigationGroup = 'Gestion des Tâches';

    protected static ?string $recordTitleAttribute = 'comment';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Forms\Components\Select::make('task_id')
            ->label('Tâche')
            ->relationship('task', 'title')
            ->searchable()
            ->preload()      // <—
            ->required(),


                Forms\Components\Select::make('user_id')
                ->label('Auteur')
                ->relationship('user', 'name')
                ->default(fn () => auth()->id())
                ->disabled()          // l’utilisateur ne peut pas changer
                ->dehydrated(true)    // mais la valeur est bien postée
                ->required(),

            Forms\Components\Textarea::make('comment')
                ->label('Commentaire')
                ->rows(4)
                ->required(),

            // Si tu veux gérer des pièces jointes (colonne JSON `files`)
            // Forms\Components\FileUpload::make('files')->multiple(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('task.title')->label('Tâche')->searchable(),
                Tables\Columns\TextColumn::make('user.name')->label('Auteur')->badge(),
                Tables\Columns\TextColumn::make('comment')->label('Commentaire')->wrap()->limit(100),
                Tables\Columns\TextColumn::make('created_at')->label('Créé')->since(),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListTaskComments::route('/'),
            'create' => Pages\CreateTaskComment::route('/create'),
            'edit'   => Pages\EditTaskComment::route('/{record}/edit'),
        ];
    }
}
