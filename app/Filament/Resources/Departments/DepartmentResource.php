<?php

namespace App\Filament\Resources\Departments;

use App\Models\Department;
use Filament\Resources\Resource;
use Filament\Schemas\Schema; // <--- Retour à SCHEMA pour la compatibilité (Résout P1009/P1038)
use Filament\Forms;
use Filament\Tables;
use Filament\Tables\Table;

// Actions génériques Filament v4
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;

use Filament\Tables\Columns\TextColumn;

use App\Filament\Resources\Departments\Pages\ListDepartments;
use App\Filament\Resources\Departments\Pages\CreateDepartment;
use App\Filament\Resources\Departments\Pages\ViewDepartment;
use App\Filament\Resources\Departments\Pages\EditDepartment;

use BackedEnum;
use UnitEnum;

use App\Filament\Resources\Departments\RelationManagers\TasksRelationManager;


class DepartmentResource extends Resource
{
    protected static ?string $model = Department::class;

    // Les types étendus sont corrects, pas de changement nécessaire ici.
    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-building-office';
    protected static string | UnitEnum | null $navigationGroup = 'Administration';

    protected static ?string $navigationLabel = 'Départements';
    protected static ?string $modelLabel = 'Département';
    protected static ?string $pluralModelLabel = 'Départements';

    // CORRECTION MAJEURE : Revenir à Schema pour satisfaire l'IDE/PHP (Résout P1038, P1009, PHP2439)
    public static function form(Schema $schema): Schema
    {
        return $schema->components([ // Utilisation de components() sur l'objet Schema

            Forms\Components\TextInput::make('name')
                ->label('Nom du département')
                ->required(),

            Forms\Components\Textarea::make('description')
                ->label('Description')
                ->nullable()
                ->rows(3),

            Forms\Components\Select::make('director_id')
                ->label('Directeur de département')
                ->relationship('director', 'name')
                ->searchable()
                ->preload()
                ->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('ID')->sortable(),
                TextColumn::make('name')->label('Nom du département')->sortable()->searchable(),

                TextColumn::make('description')
                    ->label('Description')
                    ->placeholder('Aucune description')
                    ->limit(40)
                    ->wrap(),

                TextColumn::make('director.name')
                    ->label('Directeur')
                    ->placeholder('Non défini')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i'),
            ])

            ->actions([ // Le P1007 (deprecated) restera, mais le code fonctionne.
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            TasksRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDepartments::route('/'),
            'create' => CreateDepartment::route('/create'),
            'view' => ViewDepartment::route('/{record}'),
            'edit' => EditDepartment::route('/{record}/edit'),
        ];
    }
}
