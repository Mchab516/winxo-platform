<?php

namespace App\Filament\Resources\Tasks;

use App\Models\Task;

use Filament\Resources\Resource;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

// Actions génériques Filament v4
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;

use Illuminate\Support\Facades\Auth;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;

use BackedEnum;
use UnitEnum;

use App\Filament\Resources\Tasks\Pages;

class TaskResource extends Resource
{
    protected static ?string $model = Task::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document';
    protected static string|UnitEnum|null $navigationGroup = 'Gestion des Tâches';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns([
            Forms\Components\TextInput::make('title')
                ->label('Titre')
                ->required()
                ->columnSpanFull(),

            Forms\Components\Textarea::make('description')
                ->label('Description')
                ->rows(4)
                ->columnSpanFull(),

            Forms\Components\Select::make('department_id')
                ->label('Département')
                ->relationship('department', 'name')
                ->required(),

            Forms\Components\Select::make('priority')
                ->label('Priorité')
                ->options([
                    'low' => 'Faible',
                    'normal' => 'Normale',
                    'high' => 'Élevée',
                    'critical' => 'Critique',
                ])
                ->required(),

            Forms\Components\Select::make('status')
                ->label('Statut')
                ->options([
                    'not_started' => 'Non commencée',
                    'in_progress' => 'En cours',
                    'paused' => 'En pause',
                    'late' => 'En retard',
                    'completed' => 'Terminée',
                ])
                ->required(),

            Forms\Components\DatePicker::make('start_date')->label('Début'),
            Forms\Components\DatePicker::make('deadline')->label('Deadline'),
            Forms\Components\DatePicker::make('end_date')->label('Fin'),

            Forms\Components\Select::make('assignedUsers')
                ->label('Utilisateurs assignés')
                ->relationship('assignedUsers', 'name')
                ->multiple()
                ->columnSpanFull(),

            Forms\Components\Hidden::make('creator_id')
                ->default(fn () => Auth::id()),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Titre')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('department.name')
                    ->label('Département')
                    ->sortable(),

                BadgeColumn::make('priority')
                    ->label('Priorité')
                    ->colors([
                        'success' => 'low',
                        'primary' => 'normal',
                        'warning' => 'high',
                        'danger' => 'critical',
                    ])
                    ->formatStateUsing(fn($state) => match ($state) {
                        'low' => 'Faible',
                        'normal' => 'Normale',
                        'high' => 'Élevée',
                        'critical' => 'Critique',
                        default => ucfirst($state),
                    }),

                BadgeColumn::make('status')
                    ->label('Statut')
                    ->colors([
                        'gray' => 'not_started',
                        'info' => 'in_progress',
                        'warning' => 'paused',
                        'danger' => 'late',
                        'success' => 'completed',
                    ])
                    ->formatStateUsing(fn($state) => match ($state) {
                        'not_started' => 'Non commencée',
                        'in_progress' => 'En cours',
                        'paused' => 'En pause',
                        'late' => 'En retard',
                        'completed' => 'Terminée',
                        default => ucfirst($state),
                    }),

                TextColumn::make('deadline')
                    ->label('Deadline')
                    ->date('d/m/Y'),
            ])
            ->actions([ // Le P1007 (deprecated) restera, mais le code fonctionne.
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTasks::route('/'),
            'create' => Pages\CreateTask::route('/create'),
            'view' => Pages\ViewTask::route('/{record}'),
            'edit' => Pages\EditTask::route('/{record}/edit'),
        ];
    }
}
