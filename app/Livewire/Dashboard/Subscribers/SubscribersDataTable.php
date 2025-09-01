<?php

namespace App\Livewire\Dashboard\Subscribers;

use Carbon\Carbon;
use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\Subscription;

class SubscribersDataTable extends DataTableComponent
{
     public $primaryName = 'Subscribers', $primaryKeyLowercase = 'subscribers', $primaryKeyPlural = 'Subscribers';
    public $itemId;
    protected $listeners = ['confirmedStatusChange' => 'status', 'confirmedDeleted' => 'delete'];
    protected $model = Subscription::class;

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
            Column::make("User Name", "user.name")
                ->sortable(),
            Column::make("Email", "email")
                ->sortable(),
            Column::make("Subscription Type", "subscription_type")
                ->sortable(),
            Column::make("SubscriptionValue", "price")
                ->sortable(),
            Column::make("Payment Gateway", "payment_gateway")
                ->sortable(),
            Column::make('Active Status','end_at')

                ->format(function ($value, $row) {
                    // return dd(Carbon::parse($value)->format('Y-m-d'),Carbon::parse(now())->format('Y-m-d'));
                    return Carbon::parse($value)->format('Y-m-d') > Carbon::parse(now())->format('Y-m-d') ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Expired</span>';
                })->html(),
            Column::make("Cancelled At", "cancel_at")
                ->format(function ($value, $row) {
                    return $value ? Carbon::parse($value)->diffForHumans() : 'N/A';
                })
                ->sortable(),
        ];
    }
}
