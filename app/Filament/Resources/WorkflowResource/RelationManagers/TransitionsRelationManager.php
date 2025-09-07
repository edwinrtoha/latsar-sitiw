<?php

namespace App\Filament\Resources\WorkflowResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TransitionsRelationManager extends RelationManager
{
    protected static string $relationship = 'transitions';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('from_state_id')
                    ->relationship('fromState', 'state_name')
                    ->label(__('From State'))
                    ->searchable()
                    ->preload()
                    ->createOptionForm([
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
                    ]),
                Forms\Components\Select::make('to_state_id')
                    ->relationship('fromState', 'state_name')
                    ->label(__('From State'))
                    ->required()
                    ->searchable()
                    ->preload()
                    ->createOptionForm([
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
                    ]),
                Forms\Components\Select::make('permissions')
                    ->relationship('permissions', 'name')
                    ->label(__('Permissions'))
                    ->multiple(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                Tables\Columns\TextColumn::make('fromState.state_name')
                    ->label(__('From State')),
                Tables\Columns\TextColumn::make('toState.state_name')
                    ->label(__('To State')),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->reorderable('idx');
    }
}
