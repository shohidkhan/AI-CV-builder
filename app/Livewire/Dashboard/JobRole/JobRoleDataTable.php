<?php

namespace App\Livewire\Dashboard\JobRole;

use Carbon\Carbon;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\JobRole;
use Rappasoft\LaravelLivewireTables\Views\Actions\Action;

class JobRoleDataTable extends DataTableComponent
{
    public $primaryName = 'Job Role', $primaryKeyLowercase = 'job-role', $primaryKeyPlural = 'Job Role';
    public $itemId;
    protected $listeners = ['confirmedStatusChange' => 'status', 'confirmedDeleted' => 'delete'];
    protected $model = JobRole::class;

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
            Column::make("Role", "name")
                ->sortable()
                ->searchable(),
            Column::make("CreatedAt", "created_at")

                ->format(fn($value) => Carbon::parse($value)->diffForHumans()),

            Column::make('Action')
                ->label(
                    fn($row, Column $column) => view('livewire.component.action-buttons')->with(
                        [
                            // 'viewLink' => route('socialMedia.create.edit', ['id' => $row->id, 'action' => 'view']),
                            'editLink' => route('job-role.create.edit', ['id' => $row->id, 'action' => 'edit']),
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
        return JobRole::query();
    }


    public function statusAlert($id)
    {
        $this->itemId = $id;
        $this->dispatch('showStatusChangeAlert');
    }

    public function status()
    {
        $data = JobRole::find($this->itemId);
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
        $data = JobRole::find($this->itemId);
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
