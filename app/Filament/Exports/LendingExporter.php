<?php

namespace App\Filament\Exports;

use App\Models\Lending;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class LendingExporter extends Exporter
{
    protected static ?string $model = Lending::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')
                ->label('ID'),
            ExportColumn::make('user.name')
                ->label(__('User')),
            ExportColumn::make('division.name')
                ->label(__('Division')),
            ExportColumn::make('nomor_perkara')
                ->label(__('Case Number')),
            ExportColumn::make('last_state.state_label')
                ->label(__('Last State')),
            ExportColumn::make('tujuan_peminjaman')
                ->label(__('Purpose of Loan')),
            ExportColumn::make('durasi_peminjaman')
                ->label(__('Loan Duration')),
            ExportColumn::make('tanggal_peminjaman')
                ->label(__('Loan Date')),
            ExportColumn::make('tanggal_pengembalian')
                ->label(__('Return Date')),
            ExportColumn::make('created_at'),
            ExportColumn::make('updated_at'),
            ExportColumn::make('creator.name')
                ->label(__('Creator')),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your lending export has completed and ' . number_format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to export.';
        }

        return $body;
    }
}
