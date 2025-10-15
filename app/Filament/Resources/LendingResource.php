<?php

namespace App\Filament\Resources;

use App\Filament\Exports\LendingExporter;
use App\Filament\Resources\LendingResource\Pages;
use App\Filament\Resources\LendingResource\RelationManagers;
use App\Models\Lending;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\ExportAction;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class LendingResource extends Resource implements HasShieldPermissions
{
    protected static ?string $model = Lending::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $pluralLabel = 'Lendings';

    public static function getModelLabel(): string
    {
        return __('Lending'); // otomatis ambil dari file lang
    }

    public static function getPluralModelLabel(): string
    {
        return __('Lendings');
    }

    public static function getNavigationLabel(): string
    {
        return __('Lendings');
    }

    public static function getPermissionPrefixes(): array
    {
        return [
            'view',
            'view_any',
            'view_all',
            'create',
            'update',
            'update_all',
            'delete',
            'delete_any',
            'delete_all',
            'approval_panmud_hukum',
            'approval_panitera',
            'approval_ketua_pengadilan',
            'export',
            'print',
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        // Izinkan role tertentu melihat semua (opsional)
        if (auth()->user()?->hasPermissionTo('view_all_lending')) {
            return $query;
        }

        $approval_roles = [
            'approval_panmud_hukum_lending',
            'approval_panitera_pengganti_lending',
            'approval_ketua_pengadilan_lending',
        ];
        foreach ($approval_roles as $approval_role) {
            if (auth()->user()?->hasPermissionTo($approval_role)) {
                return $query;
            }
        }
        return $query->where('created_by', auth()->id())->orWhere('user_id', auth()->id());

        // atau ->where('created_by', auth()->id());
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Forms\Components\Select::make('user_id')->label(__('User'))
                // ->relationship('user', 'name')->required(),
                // Forms\Components\Select::make('division_id')->label(__('Division'))
                // ->relationship('division', 'name')->required(),
                Forms\Components\TextInput::make('nomor_perkara')->label(__('Case Number'))->required(),
                Forms\Components\TextInput::make('tujuan_peminjaman')->label(__('Purpose of Loan'))->required(),
                Forms\Components\TextInput::make('durasi_peminjaman')->label(__('Loan Duration'))->type('number')->maxValue(3)->minValue(1)->required(),
                Forms\Components\TextInput::make('tanggal_peminjaman')->label(__('Loan Date'))->type('date')->required(),
                Forms\Components\TextInput::make('tanggal_pengembalian')->label(__('Return Date'))->type('date')
                    ->visible(fn (string $operation) => $operation === 'edit'),
                Forms\Components\TextInput::make('last_state')
                    ->label(__('Last State'))
                    ->disabled()
                    ->dehydrated(false)
                    ->formatStateUsing(fn ($record) => $record?->last_state?->state_label)
                    ->visible(fn (string $operation) => $operation === 'edit'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nomor_perkara')->label(__('Case Number')),
                Tables\Columns\BadgeColumn::make('last_state.state_label')
                    ->label(__('Last State')),
                Tables\Columns\TextColumn::make('tujuan_peminjaman')->label(__('Purpose of Loan')),
                Tables\Columns\TextColumn::make('durasi_peminjaman')->label(__('Loan Duration')),
                Tables\Columns\TextColumn::make('division.name')->label(__('Division')),
                Tables\Columns\TextColumn::make('created_by')->label(__('Created By'))->getStateUsing(fn ($record) => $record?->creator?->name),
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\ForceDeleteAction::make(),
                Tables\Actions\RestoreAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                ]),
            ])
            ->headerActions([
                ExportAction::make()
                    ->exporter(LendingExporter::class)
                    ->visible(fn () => auth()->user()?->hasPermissionTo('export_lending') ?? false),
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
            'index' => Pages\ListLendings::route('/'),
            'create' => Pages\CreateLending::route('/create'),
            'edit' => Pages\EditLending::route('/{record}/edit'),
        ];
    }
}
