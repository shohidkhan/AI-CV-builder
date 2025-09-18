<?php

namespace App\Livewire\Dashboard\Category;

use Illuminate\Support\Carbon;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Category;
use Rappasoft\LaravelLivewireTables\Views\Actions\Action;

class CategoryTable extends DataTableComponent
{
    public $primaryName = 'Useful Link', $primaryKeyLowercase = 'useful link', $primaryKeyPlural = 'useful links';
    protected $model = Category::class;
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
            Column::make("Created at", "created_at")
            ->format(function ($value, $row) {
                return Carbon::parse($value)->diffForHumans();
            })->sortable(),
            Column::make('Action')
                ->label(
                    fn($row, Column $column) => view('livewire.component.action-buttons')->with(
                        [
                            // 'viewLink' => route('socialMedia.create.edit', ['id' => $row->id, 'action' => 'view']),
                            'editLink' => route('category.edit', ['id' => $row->id, 'action' => 'edit']),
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
    public function builder(): \Illuminate\Database\Eloquent\Builder
    {
        return Category::query();
    }

    public function statusAlert($id)
    {
        $this->itemId = $id;
        $this->dispatch('showStatusChangeAlert');
    }

}
