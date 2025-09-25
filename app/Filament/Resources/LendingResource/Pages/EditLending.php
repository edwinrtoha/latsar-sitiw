<?php

namespace App\Filament\Resources\LendingResource\Pages;

use App\Filament\Actions\PrintLendingAction;
use App\Filament\Actions\WorkflowAction;
use App\Filament\Resources\LendingResource;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditLending extends EditRecord
{
    protected static string $resource = LendingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
            Action::make('print')
                ->label(__('Print'))
                ->icon('heroicon-o-printer')
                ->url(route('lending.print', ['id' => $this->record->id]), true)
                ->color('success')
                ->requiresConfirmation()
                ->visible(fn ($record) => 
                    $record->workflow_histories->where('state.state_name', 'approved_by_panitera')?->first() && (
                        (
                            Auth::user()->id == $record->user_id || Auth::user()->id == $record->created_by
                        ) ||
                        Auth::user()->hasPermissionTo('print_lending')
                    )
                ),
            WorkflowAction::make($this->getModel()::findOrFail($this->record->id)->toArray()['next_states']),
        ];
    }
}
