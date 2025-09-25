<?php

namespace App\Filament\Resources\LendingResource\Pages;

use App\Filament\Resources\LendingResource;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Illuminate\Database\Eloquent\Builder;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\DB;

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
            'active' => Tab::make()
                ->label(__('Active'))
                ->modifyQueryUsing(fn (Builder $query) => $query->whereNull('tanggal_pengembalian')),
            'late' => Tab::make()
                ->label(__('Late'))
                ->modifyQueryUsing(function (Builder $query) {
                    $days   = 3;
                    $driver = DB::getDriverName();

                    // end_date = tanggal_pengembalian kalau ada, kalau tidak pakai tanggal hari ini
                    if ($driver === 'sqlite') {
                        // julianday() → selisih hari (float), CAST ... AS INTEGER → buang pecahan (hari penuh)
                        $expr = "CAST(julianday(COALESCE(tanggal_pengembalian, date('now'))) - julianday(tanggal_peminjaman) AS INTEGER)";
                    } else {
                        // MySQL/MariaDB
                        $expr = "DATEDIFF(COALESCE(tanggal_pengembalian, CURDATE()), tanggal_peminjaman)";
                    }

                    $query->whereRaw("$expr > ?", [$days]);
                }),
            'done' => Tab::make()
                ->label(__('Done'))
                ->modifyQueryUsing(fn (Builder $query) => $query->whereNotNull('tanggal_pengembalian')),
            'rejected' => Tab::make()
                ->label(__('Rejected'))
                ->modifyQueryUsing(fn (Builder $query) => $query->whereHas('workflow_histories', function ($query) {
                    $query->whereHas('state', function ($query) {
                        $query->where('state_name', 'like', 'rejected\_%');
                    });
                })),
        ];
    }
}
