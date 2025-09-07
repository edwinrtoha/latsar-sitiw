<?php

namespace App\Filament\Actions;

use App\Models\Workflow;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\Concerns\CanCustomizeProcess;
use Filament\Support\Facades\FilamentIcon;
use Filament\Forms;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Filament\Support\Colors\Color;

class WorkflowAction extends ActionGroup
{
    use CanCustomizeProcess;

    public function __construct(array $actions)
    {
        $actions = array_map(function ($action) {
            return Action::make($action['state_name'])
                ->label($action['state_label'] ?? $action['state_name'])
                ->action(fn (Model $record) => $this->process(fn () => $record->{$action['state_name']}()))
                ->color($action['color'] ? Color::hex($action['color']) : 'primary')
                ->icon($action['icon'] ?? '')
                ->form([
                    Forms\Components\TextInput::make('notes')
                        ->label(__('Notes')),
                ])
                ->action(function (array $data, $record) use ($action): void {
                    // try {
                        DB::beginTransaction();
                        $workflow = Workflow::where('model_type', get_class($record))->first();
                        $className = get_class($record);
                        $instance = new $className();
                        $instance = $instance->findOrFail($record->id);
                        $instance->workflow_histories()->create([
                            'workflow_id' => $workflow['id'],
                            'state_id' => $action['id'],
                            'notes' => $data['notes'],
                        ]);
                        DB::commit();
                        Notification::make()
                            ->title(__('Workflow Updated'))
                            ->success()
                            ->send();
                    // } catch (\Exception $e) {
                    //     DB::rollBack();
                    //     Notification::make()
                    //         ->title(__('Workflow Update Failed ('.$e->getMessage().')'))
                    //         ->danger()
                    //         ->send();
                    //     return;
                    // }
                })
                ->requiresConfirmation();
        }, $actions);
        $this->actions($actions);
    }

    public static function getDefaultName(): ?string
    {
        return 'Update Workflow';
    }

    protected function setUp(): void
    {
        parent::setUp();

        // $this->actions([
        //     Action::make('approve')
        //         ->label('Approve')
        //         ->action(fn (Model $record) => $this->process(fn () => $record->approve()))
        //         ->requiresConfirmation()
        //         ->color('success'),
        //     Action::make('reject')
        //         ->label('Reject')
        //         ->action(fn (Model $record) => $this->process(fn () => $record->reject()))
        //         ->requiresConfirmation()
        //         ->color('danger'),
        // ]);
    }
}
