<?php

namespace App\Filament\Resources\Actions;

use App\Models\Action;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Forms;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use BackedEnum;
use UnitEnum;
use Illuminate\Support\Facades\Auth;
use App\Filament\Resources\Actions\Pages;

class ActionResource extends Resource
{
    protected static ?string $model = Action::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-bolt';
    protected static string|UnitEnum|null $navigationGroup = 'Gestion des Actions';

    protected static ?string $navigationLabel = 'Actions';
    protected static ?string $modelLabel = 'Action';
    protected static ?string $pluralModelLabel = 'Actions';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Forms\Components\TextInput::make('title')
                ->label('Titre')
                ->required()
                ->minLength(3)
                ->maxLength(150),

            Forms\Components\Textarea::make('description')
                ->label('Description')
                ->maxLength(2000),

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
                ->multiple(),

            Forms\Components\Hidden::make('creator_id')
                ->default(fn () => Auth::id()),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Titre')
                    ->searchable()
                    ->limit(40),

                Tables\Columns\TextColumn::make('department.name')
                    ->label('Département')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('priority')
                    ->label('Priorité')
                    ->badge()
                    ->colors([
                        'success' => 'low',
                        'primary' => 'normal',
                        'warning' => 'high',
                        'danger'  => 'critical',
                    ])
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->colors([
                        'gray'    => 'not_started',
                        'info'    => 'in_progress',
                        'warning' => 'paused',
                        'danger'  => 'late',
                        'success' => 'completed',
                    ])
                    ->sortable(),

                Tables\Columns\TextColumn::make('deadline')
                    ->label('Deadline')
                    ->date('d/m/Y')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('department_id')
                    ->label('Département')
                    ->relationship('department', 'name'),

                SelectFilter::make('priority')
                    ->label('Priorité')
                    ->options([
                        'low' => 'Faible',
                        'normal' => 'Normale',
                        'high' => 'Élevée',
                        'critical' => 'Critique',
                    ]),

                SelectFilter::make('status')
                    ->label('Statut')
                    ->options([
                        'not_started' => 'Non commencée',
                        'in_progress' => 'En cours',
                        'paused' => 'En pause',
                        'late' => 'En retard',
                        'completed' => 'Terminée',
                    ]),

                Filter::make('deadline_range')
                    ->form([
                        Forms\Components\DatePicker::make('from')->label('Du'),
                        Forms\Components\DatePicker::make('to')->label('Au'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['from'] ?? null, fn ($q, $date) => $q->whereDate('deadline', '>=', $date))
                            ->when($data['to'] ?? null, fn ($q, $date) => $q->whereDate('deadline', '<=', $date));
                    }),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListActions::route('/'),
            'create' => Pages\CreateAction::route('/create'),
            'view' => Pages\ViewAction::route('/{record}'),
            'edit' => Pages\EditAction::route('/{record}/edit'),
        ];
    }
}

