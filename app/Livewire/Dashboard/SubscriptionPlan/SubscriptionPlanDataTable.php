<?php

namespace App\Livewire\Dashboard\SubscriptionPlan;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\SubscriptionPlan;
use Rappasoft\LaravelLivewireTables\Views\Actions\Action;

class SubscriptionPlanDataTable extends DataTableComponent
{
    public $primaryName = 'Subscription Plan', $primaryKeyLowercase = 'subscription-plan', $primaryKeyPlural = 'Subscription Plan';
    public $itemId;
    protected $listeners = ['confirmedStatusChange' => 'status', 'confirmedDeleted' => 'delete'];
    protected $model = SubscriptionPlan::class;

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
            Column::make("Name", "name")
                ->sortable()
                ->searchable(),
            Column::make("Description", "description"),
            Column::make("Price", "price")
                ->sortable(),
            Column::make("Type", "type"),
            Column::make("Interval", "interval"),
            Column::make("Status", "status")

                ->format(function ($value, $row) {
                    return $value === 'active' ? '<span class="badge bg-success" wire:click="statusAlert(' . $row->id . ')">Active</span>' : '<span class="badge bg-danger" wire:click="statusAlert(' . $row->id . ')">Inactive</span>';
                })
                ->html(),
                Column::make('Action')
                ->label(
                    fn($row, Column $column) => view('livewire.component.action-buttons')->with(
                        [
                            // 'viewLink' => route('socialMedia.create.edit', ['id' => $row->id, 'action' => 'view']),
                            'editLink' => route('subscription.plan.create.edit', ['id' => $row->id, 'action' => 'edit']),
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
    public function builder(): \Illuminate\Database\Eloquent\Builder
    {
        return SubscriptionPlan::query();
    }


    public function statusAlert($id)
    {
        $this->itemId = $id;
        $this->dispatch('showStatusChangeAlert');
    }

    public function status()
    {
        $data = SubscriptionPlan::find($this->itemId);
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
        $data = SubscriptionPlan::find($this->itemId);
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
