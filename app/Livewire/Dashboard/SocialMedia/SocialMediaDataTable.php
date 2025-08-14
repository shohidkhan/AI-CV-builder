<?php

namespace App\Livewire\Dashboard\SocialMedia;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\SocialMedia;
use Carbon\Carbon;
use Rappasoft\LaravelLivewireTables\Views\Actions\Action;

class SocialMediaDataTable extends DataTableComponent
{

    public $primaryName = 'Social Media', $primaryKeyLowercase = 'social-media', $primaryKeyPlural = 'Social Media';
    public $itemId;
       protected $listeners = ['confirmedStatusChange' => 'status', 'confirmedDeleted' => 'delete'];
    protected $model = SocialMedia::class;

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

            Column::make("Social Media", "social_media")
                ->sortable()
                ->searchable(),
            Column::make("Link", "link")
                ->sortable()
                ->searchable(),

            Column::make("Status", "status")

                ->format(function ($value, $row) {
                    return $value === 'active' ? '<span class="badge bg-success" wire:click="statusAlert(' . $row->id . ')">Active</span>' : '<span class="badge bg-danger" wire:click="statusAlert(' . $row->id . ')">Inactive</span>';
                })
                ->html(),

            Column::make("CreatedAt", "created_at")

                ->format(fn($value) => Carbon::parse($value)->diffForHumans()),

            Column::make('Action')
                ->label(
                    fn($row, Column $column) => view('livewire.component.action-buttons')->with(
                        [
                            // 'viewLink' => route('socialMedia.create.edit', ['id' => $row->id, 'action' => 'view']),
                            'editLink' => route('socialMedia.create.edit', ['id' => $row->id, 'action' => 'edit']),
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
        return SocialMedia::query();
    }


    public function statusAlert($id)
    {
        $this->itemId = $id;
        $this->dispatch('showStatusChangeAlert');
    }

    public function status()
    {
        $data = SocialMedia::find($this->itemId);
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
        $data = SocialMedia::find($this->itemId);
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
