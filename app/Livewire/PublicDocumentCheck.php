<?php

namespace App\Livewire;

use App\Models\Lending;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\SimplePage;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Pages\Concerns\InteractsWithFormActions;

class PublicDocumentCheck extends SimplePage
{
    use InteractsWithForms;
    use InteractsWithFormActions;

    protected static string $view = 'document-check';
    protected static ?string $title = '';

    public ?array $data = [];

    public function mount(string $id): void
    {
        $record = Lending::with(['user', 'user.person', 'user.person.employee', 'user.person.employee.division', 'workflow_histories'])->findOrFail($id);

        $this->data = $record->toArray();

        $this->form->fill($this->data);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('user.person.name')
                    ->label(__('Name'))
                    ->dehydrated(true)
                    ->disabled(),
                Forms\Components\TextInput::make('user.person.employee.employee_number')
                    ->label(__('NIP/NRP'))
                    ->dehydrated(true)
                    ->disabled(),
                Forms\Components\TextInput::make('user.person.employee.division.name')
                    ->label(__('Division'))
                    ->dehydrated(true)
                    ->disabled(),
                Forms\Components\TextInput::make('nomor_perkara')
                    ->label(__('Case Number'))
                    ->dehydrated(true)
                    ->disabled(),
                Forms\Components\TextInput::make('tujuan_peminjaman')
                    ->label(__('Purpose of Loan'))
                    ->dehydrated()
                    ->disabled(),
                Forms\Components\TextInput::make('durasi_peminjaman')
                    ->label(__('Loan Duration'))
                    ->type('number')
                    ->maxValue(3)
                    ->minValue(1)
                    ->dehydrated()
                    ->disabled(),
                Forms\Components\Grid::make(2)->schema([
                    Forms\Components\TextInput::make('tanggal_peminjaman')
                        ->label(__('Loan Date'))
                        ->type('date')
                        ->dehydrated()
                        ->disabled(),
                    Forms\Components\TextInput::make('tanggal_pengembalian')
                        ->label(__('Return Date'))
                        ->type('date')
                        ->dehydrated(true)
                        ->disabled(),
                ]),
                Forms\Components\TextInput::make('last_state.state_label')
                    ->label(__('Last State'))
                    ->disabled()
                    ->dehydrated(false)
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [];
    }
}
