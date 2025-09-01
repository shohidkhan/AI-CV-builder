<?php

namespace App\Livewire\Dashboard\User;

use Carbon\Carbon;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class UsersDataTable extends DataTableComponent
{
    protected $model = User::class;
     protected $listeners = ['confirmedStatusChange' => 'status', 'confirmedDeleted' => 'delete'];
    public $itemId;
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
                ->sortable()->searchable(),
            Column::make("Email", "email")
                ->sortable()->searchable(),
            Column::make("Subscribed", "is_subscribed")
            ->format(function ($value, $row) {
                return $value === 1 ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-danger">No</span>';
            })->html(),



            Column::make("Status", "status")
                ->sortable()
                ->format(function ($value, $row) {
                    return $value === 'active' ? '<span class="badge bg-success" wire:click="statusAlert(' . $row->id . ')">Active</span>' : '<span class="badge bg-danger" wire:click="statusAlert(' . $row->id . ')">Blocked</span>';
                })->html(),
            Column::make("Created at", "created_at")
            ->format(function ($value, $row) {
                return Carbon::parse($value)->diffForHumans();
            })->sortable(),
            Column::make('Action')
                ->label(
                    fn($row, Column $column) => view('livewire.component.action-buttons')->with(
                        [
                            'deleteLink' => $row->id,
                        ]
                    )
                )->html(),

        ];
    }

    public function builder(): Builder
    {
        return User::query()
            ->where('role', 'user');
    }


    public function deleteAlert($id)
    {
        $this->itemId = $id;
        // dd($this->itemId);
        $this->dispatch('showDeleteAlert');
    }

    public function delete(){
        $data = User::find($this->itemId);
        // dd($data);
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


    public function statusAlert($id)
    {
        $this->itemId = $id;
        $this->dispatch('showStatusChangeAlert');
    }

    public function status()
    {
        $data = User::find($this->itemId);
        if ($data) {
            $data->status = $data->status === 'active' ? 'block' : 'active';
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
}
