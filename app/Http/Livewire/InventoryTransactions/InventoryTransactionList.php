<?php

namespace App\Http\Livewire\InventoryTransactions;

use App\Models\InventoryTransaction;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class InventoryTransactionList extends Component
{
  use WithPagination;

  protected $paginationTheme = 'bootstrap';
  protected $queryString = [
    'source' => ['except' => 'all'],
    'user' => ['except' => 'all'],
    'item' => ['except' => 'all'],
    'brand' => ['except' => 'all'],
    'startDateRange' => ['except' => null],
    'endDateRange' => ['except' => null]
  ];

  public $hasInventoryTransaction = false;
  public $source = 'all';
  public $user = 'all';
  public $item = 'all';
  public $brands;
  public $brand = 'all';
  public $startDateRange;
  public $endDateRange;

  protected function getInventoryTransactions()
  {
    return InventoryTransaction::whereDate('created_at', '>=', $this->startDateRange)
      ->whereDate('created_at', '<=', $this->endDateRange)
      ->when($this->user != 'all', function ($query) {
        $query->where('user_id', $this->user);
      })->when($this->source != 'all', function ($query) {
        $query->where('source_type', $this->source);
      })->when($this->item != 'all', function ($query) {
        $query->where('item_id', $this->item);
      })->when($this->brand != 'all', function ($query) {
        $query->whereHas('item', function ($query) {
          $query->where('brand_id', $this->brand);
        });
      })->orderByDesc('id')->paginate();
  }

  public function updated($propertyName)
  {
    if (in_array($propertyName, [
      'source',
      'user',
      'item',
      'brand',
      'startDateRange',
      'endDateRange'
    ])) {
      $this->resetPage();
    }
  }

  public function mount()
  {
    $this->hasInventoryTransaction = InventoryTransaction::exists();
    $this->startDateRange = Carbon::parse($this->startDateRange)->startOfMonth()
      ->format('Y-m-d') ?? Carbon::parse(now()->startOfMonth())->format('Y-m-d');
    $this->endDateRange = Carbon::parse($this->endDateRange)->endOfMonth()
      ->format('Y-m-d') ?? Carbon::parse(now()->endOfMonth())->format('Y-m-d');
  }

  public function render()
  {
    $inventoryTransactions = $this->getInventoryTransactions();

    return view('livewire.inventory-transactions.inventory-transaction-list', compact(
      'inventoryTransactions'
    ));
  }
}
