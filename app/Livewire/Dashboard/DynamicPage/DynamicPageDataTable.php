<?php

namespace App\Livewire\Dashboard\DynamicPage;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\DynamicPage;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Rappasoft\LaravelLivewireTables\Views\Actions\Action;

class DynamicPageDataTable extends DataTableComponent
{
    public $primaryName = 'Dynamic Page', $primaryKeyLowercase = 'dynamic-page', $primaryKeyPlural = 'Dynamic Pages';
    public $itemId;
    protected $listeners = ['confirmedStatusChange' => 'status', 'confirmedDeleted' => 'delete'];
    protected $model = DynamicPage::class;

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setLoadingPlaceholderStatus(true);
        $this->setEmptyMessage('No data found');
        $this->setDefaultSort('created_at', 'desc');
        $this->setSearchEnabled();
        $this->setActionsInToolbarEnabled();
    }

    public function columns(): array
    {
        return [
            Column::make("Id", "id")
                ->sortable(),

            Column::make("Page Title", "page_title")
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
                            'viewLink' => route('dynamicPages.create.edit', ['id' => $row->id, 'action' => 'view']),
                            'editLink' => route('dynamicPages.create.edit', ['id' => $row->id, 'action' => 'edit']),
                            'deleteLink' => $row->id,
                        ]
                    )
                )->html(),

        ];
    }

    // public function actions(): array
    // {
    //     return [
    //         Action::make("Add $this->primaryName")
    //             ->setActionAttributes([
    //                 'class' => 'btn btn-primary',
    //                 'default-colors' => false,
    //                 'default-styling' => true,
    //             ])->setRoute($this->primaryKeyLowercase),
    //     ];
    // }

    public function builder(): Builder
    {
        return DynamicPage::query();
    }

    public function statusAlert($id)
    {
        $this->itemId = $id;
        $this->dispatch('showStatusChangeAlert');
    }

    public function status()
    {
        $data = DynamicPage::find($this->itemId);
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
        $data = DynamicPage::find($this->itemId);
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
