<?php

namespace App\Livewire\Dashboard\FAQ;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\FAQ;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Actions\Action;

class FAQsDataTable extends DataTableComponent
{
    public $primaryName = 'FAQ', $primaryKeyLowercase = 'faq', $primaryKeyPlural = 'Faqs';
    public $itemId;
    protected $listeners = ['confirmedStatusChange' => 'status', 'confirmedDeleted' => 'delete'];
    protected $model = FAQ::class;

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setLoadingPlaceholderStatus(true);
        $this->setEmptyMessage('No users found');
        $this->setDefaultSort('created_at', 'desc');
        $this->setSearchEnabled();
        $this->setActionsInToolbarEnabled();
    }

    public function columns(): array
    {
        return [
            Column::make("Id", "id")
                ->sortable(),

            Column::make("Question", "question")
                ->sortable()
                ->searchable(),

            Column::make("Answer", "answer")
                ->sortable()
                ->searchable(),

            Column::make("Status", "status")
                ->sortable()
                ->format(function ($value, $row) {
                    return $value === 'active' ? '<span class="badge bg-success" wire:click="statusAlert(' . $row->id . ')">Active</span>' : '<span class="badge bg-danger" wire:click="statusAlert(' . $row->id . ')">Inactive</span>';
                })
                ->html(),

            Column::make("CreatedAt", "created_at")
                ->sortable()
                ->format(fn($value) => Carbon::parse($value)->diffForHumans()),

            Column::make('Action')
                ->label(
                    fn($row, Column $column) => view('livewire.component.action-buttons')->with(
                        [
                            'viewLink' => route('faqs.create.edit', ['id' => $row->id, 'action' => 'view']),
                            'editLink' => route('faqs.create.edit', ['id' => $row->id, 'action' => 'edit']),
                            'deleteLink' => $row->id,
                        ]
                    )
                )->html(),

        ];
    }

    public function actions(): array
    {
        return [
            Action::make("Add $this->primaryName")
                ->setActionAttributes([
                    'class' => 'btn btn-primary',
                    'default-colors' => false,
                    'default-styling' => true,
                ])->setRoute($this->primaryKeyLowercase),
        ];
    }

    public function builder(): Builder
    {
        return FAQ::query();
    }

    public function statusAlert($id)
    {
        $this->itemId = $id;
        $this->dispatch('showStatusChangeAlert');
    }

    public function status()
    {
        $data = FAQ::find($this->itemId);
        if ($data) {
            $data->status = $data->status === 'active' ? 'inactive' : 'active';
            $data->save();
            $this->reset('itemId');
            $this->dispatch('successfulStatusChanged', [
                'title' => 'Status Updated',
                'type' => "success",
            ]);
        } else {
            $this->reset('itemId');
            $this->dispatch('swal', [
                'title' => "$this->primaryName not found",
                'type' => "error",
            ]);
        }
    }

    public function deleteAlert($id)
    {
        $this->itemId = $id;
        $this->dispatch('showDeleteAlert');
    }

    public function delete()
    {
        $data = FAQ::find($this->itemId);
        if ($data) {
            $data->delete();
            $this->reset('itemId');
            $this->dispatch('successfulDeleted', [
                'title' => 'Data Deleted',
                'type' => "success",
            ]);
        } else {
            $this->reset('itemId');
            $this->dispatch('swal', [
                'title' => "$this->primaryName not found",
                'type' => "error",
            ]);
        }
    }
}
