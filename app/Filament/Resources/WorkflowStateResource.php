<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WorkflowStateResource\Pages;
use App\Filament\Resources\WorkflowStateResource\RelationManagers;
use App\Models\Employee;
use App\Models\WorkflowState;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class WorkflowStateResource extends Resource
{
    protected static ?string $model = WorkflowState::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Workflow';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('state_name')
                    ->label(__('State Name'))
                    ->required(),
                Forms\Components\TextInput::make('state_label')
                    ->label(__('State Label'))
                    ->nullable(),
                Forms\Components\ColorPicker::make('color')
                    ->label(__('Color'))
                    ->nullable(),
                Forms\Components\ColorPicker::make('button_color')
                    ->label(__('Button Color'))
                    ->nullable(),
                Forms\Components\TextInput::make('icon')
                    ->label(__('Icon'))
                    ->nullable(),
                Forms\Components\Select::make('signatory_id')
                    ->label(__('Signatory'))
                    // Tetap gunakan relationship ke model Employee (kolom id ada di tabel employees)
                    ->relationship('signatory', 'id')
                    // Tampilkan label dari relasi turunan: employees->person->name
                    ->getOptionLabelFromRecordUsing(fn (Employee $record) => $record->person?->name ?? '—')
                    ->searchable()
                    // Pencarian pakai join ke people agar bisa search & order by nama
                    ->getSearchResultsUsing(function (string $search) {
                        return Employee::query()
                            ->join('people', 'people.id', '=', 'employees.person_id')
                            ->where('people.name', 'like', "%{$search}%")
                            ->orderBy('people.name')
                            ->limit(50)
                            ->pluck('people.name', 'employees.id'); // ['id' => 'label']
                    })
                    ->preload()   // opsional
                    ->nullable()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('state_label')
                    ->label(__('Label'))
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('state_name')
                    ->label(__('Name'))
                    ->sortable()
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWorkflowStates::route('/'),
            'create' => Pages\CreateWorkflowState::route('/create'),
            'edit' => Pages\EditWorkflowState::route('/{record}/edit'),
        ];
    }
}
