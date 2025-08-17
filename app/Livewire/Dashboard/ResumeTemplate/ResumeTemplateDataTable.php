<?php

namespace App\Livewire\Dashboard\ResumeTemplate;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\ResumeTemplate;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Rappasoft\LaravelLivewireTables\Views\Actions\Action;

class ResumeTemplateDataTable extends DataTableComponent
{
    public $primaryName = 'Resume Template', $primaryKeyLowercase = 'resume-template', $primaryKeyPlural = 'Resume Templates';
    public $itemId;
    protected $listeners = ['confirmedStatusChange' => 'status', 'confirmedDeleted' => 'delete'];
    protected $model = ResumeTemplate::class;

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

            Column::make("Template Name", "template_name")
                ->sortable()
                ->searchable(),
            Column::make("Title", "title")
                ->sortable()
                ->searchable(),
            Column::make("Html Structure", "html_structure")
                ->sortable()
                ->searchable(),

            // i want to show the image in the table
            Column::make("Image", "template_thumbnail_image")
                ->format(function ($value, $row) {
                    return '<img src="' . asset( $row->template_thumbnail_image) . '" width="50" height="50" />';
                })
                ->html(),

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
                            'editLink' => route('resumeTemplate.create.edit', ['id' => $row->id, 'action' => 'edit']),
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
        return ResumeTemplate::query();
    }


    public function statusAlert($id)
    {
        $this->itemId = $id;
        $this->dispatch('showStatusChangeAlert');
    }

    public function status()
    {
        $data = ResumeTemplate::find($this->itemId);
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
        $data = ResumeTemplate::find($this->itemId);
        if ($data) {
            //image delete
            $imagePath  = public_path($data->template_thumbnail_image);


            if (File::exists($imagePath)) {

                // dd('yes');
                File::delete($imagePath);
            }
            // dd('no');

            $fullImagePath = public_path($data->template_full_image);
            if (File::exists(path: $fullImagePath)) {
                File::delete($fullImagePath);
            }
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
