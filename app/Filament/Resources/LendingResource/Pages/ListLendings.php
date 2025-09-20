<?php

namespace App\Filament\Resources\LendingResource\Pages;

use App\Filament\Resources\LendingResource;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Illuminate\Database\Eloquent\Builder;
use Filament\Resources\Pages\ListRecords;

class ListLendings extends ListRecords
{
    protected static string $resource = LendingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make()
                ->label(__('All')),
            'late' => Tab::make()
                ->label(__('Late'))
                ->modifyQueryUsing(fn (Builder $query) =>
                    $query->whereRaw("(tanggal_pengembalian IS NULL AND CAST(julianday(tanggal_pengembalian) - julianday(tanggal_peminjaman) AS INTEGER) > 3)
                    OR (tanggal_pengembalian IS NULL AND CAST(julianday() - julianday(tanggal_peminjaman) AS INTEGER) > 3)")
                ),
            'done' => Tab::make()
                ->label(__('Done'))
                ->modifyQueryUsing(fn (Builder $query) => $query->whereNotNull('tanggal_pengembalian'))
        ];
    }
}
