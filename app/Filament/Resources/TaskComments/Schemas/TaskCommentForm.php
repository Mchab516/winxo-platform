<?php

namespace App\Filament\Resources\TaskComments\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms;

class TaskCommentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Forms\Components\Select::make('task_id')
                ->label('Tâche')
                ->relationship('task', 'title')
                ->searchable()
                ->preload()
                ->required(),

            Forms\Components\Textarea::make('comment')
                ->label('Commentaire')
                ->rows(4)
                ->required(),

            Forms\Components\FileUpload::make('files')
                ->label('Fichiers')
                ->multiple()
                ->directory('task-comments')
                ->reorderable()
                ->downloadable(),

            Forms\Components\Hidden::make('user_id')
                ->default(fn () => auth()->id()),
        ]);
    }
}
