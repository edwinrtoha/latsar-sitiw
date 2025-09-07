<?php

namespace App\Filament\Resources\WorkflowStateResource\Pages;

use App\Filament\Resources\WorkflowStateResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditWorkflowState extends EditRecord
{
    protected static string $resource = WorkflowStateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
