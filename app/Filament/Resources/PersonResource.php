<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PersonResource\Pages;
use App\Filament\Resources\PersonResource\RelationManagers;
use App\Models\Person;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PersonResource extends Resource
{
    protected static ?string $model = Person::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required(false)
                    ->maxLength(255),
                Forms\Components\Select::make('gender')
                    ->options([
                        'male'=>__('Male'),
                        'female' => __('Female'),
                    ])
                    ->required(false),
                Forms\Components\TextInput::make('birth_place')
                    ->maxLength(255)
                    ->required(false),
                Forms\Components\TextInput::make('birth_date')
                    ->type('date')
                    ->required(false),
                Forms\Components\Textarea::make('address')
                    ->maxLength(65535),
                Forms\Components\FileUpload::make('signature_image')
                    ->label(__('Signature Image'))
                    ->required()
                    ->disk('s3')
                    ->directory('signature_image')
                    ->acceptedFileTypes(['image/jpeg', 'image/jpg', 'image/png']),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label(__('Name'))->searchable()->sortable(),
                Tables\Columns\TextColumn::make('gender')->label(__('Gender'))->searchable()->sortable(),
                Tables\Columns\TextColumn::make('birth_place')->label(__('Birth Place'))->searchable()->sortable(),
                Tables\Columns\TextColumn::make('birth_date')->label(__('Birth Date'))->searchable()->sortable(),
                Tables\Columns\TextColumn::make('address')->label(__('Address'))->searchable()->sortable(),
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
            RelationManagers\EmployeeRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPeople::route('/'),
            'create' => Pages\CreatePerson::route('/create'),
            'edit' => Pages\EditPerson::route('/{record}/edit'),
        ];
    }
}
