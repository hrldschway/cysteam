<?php

namespace App\Http\Livewire\Item;

use App\Enums\ItemType;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Item;
use App\Models\Section;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;
use Throwable;

class Index extends Component
{
  use WithPagination, LivewireAlert;

  protected $paginationTheme  = 'bootstrap';

  public $search;
  public $category = 'All';
  public $section = 'All';
  public $brand = 'All';
  public $selectedType = 'All';
  public $selectedItemStatus = 'active';
  public $itemTypes;

  public $exportStatus = null;
  public $exportDownloadUrl = null;
  public $exportFileName = null;
  public $exportError = null;

  protected function queryString()
  {
    return [
      'search' => ['except' => ''],
      'category' => ['except' => 'All'],
      'section' => ['except' => 'All'],
      'brand' => ['except' => 'All'],
      'selectedType' => ['except' => 'All', 'as' => 'type'],
      'selectedItemStatus' => ['except' => '', 'as' => 'item_status']
    ];
  }

  protected function getListeners()
  {
    return [
      'refresh' => '$refresh',
      'deleteItem',
      // Export notifications (queued + completed) from JS via Livewire.emit
      'exportQueued',
      'exportCompleted',
      'exportFailed'
    ];
  }

  protected function rules()
  {
    return [
      'name' => ['required'],
    ];
  }

  protected function getItemStatuses()
  {
    return [
      'active' => 'Active',
      'inactive' => 'Inactive',
      'all' => 'All Items'
    ];
  }

  public function updated($propertyName)
  {
    if (in_array($propertyName, [
      'search',
      'category',
      'section',
      'brand',
      'selectedType'
    ])) {
      $this->resetPage();
    }
  }

  public function hydrate()
  {
    $this->resetErrorBag();
    $this->resetValidation();
  }

  public function applyFilters($key, $value)
  {
    $this->$key = $value;
  }

  public function updatedSearch()
  {
    $this->resetPage();
  }

  /**
   * Confirm before deleting the item
   */
  public function confirmDelete(Item $item)
  {
    $this->alert('warning', '', [
      'position' => 'center',
      'timer' => 3000,
      'timer' => null,
      'toast' => false,
      'title' => 'Delete Item?',
      'text' => 'Are you sure you want to delete ' . $item->name . '? This action cannot be undone.',
      'showConfirmButton' => true,
      'onConfirmed' => 'deleteItem',
      'showCancelButton' => true,
      'onDismissed' => '',
      'confirmButtonText' => 'Delete',
      'reverseButtons' => true,
      'data' => ['item' => $item->id]
    ]);
  }

  /**
   * Delete the item after confirmation
   */
  public function deleteItem($data)
  {
    if ($item = Item::find(Arr::get($data, 'data.item'))) {
      try {
        $item->delete();
      } catch (Throwable $th) {
        info($th);
      }
      $this->alert('success', '', [
        'position' => 'center',
        'timer' => 3000,
        'toast' => false,
        'text' => 'Item was successfully deleted.',
      ]);
    }
  }

  /**
   * Handle queued export notification (triggered from JS after initiating export request)
   */
  public function exportQueued()
  {
    $this->exportStatus = 'queued';
    $this->exportDownloadUrl = null;
    $this->exportFileName = null;
    $this->exportError = null;
  }

  /**
   * Handle completed export notification (triggered from JS Echo listener)
   * @param array $payload Broadcast event payload (expects file_name or fileName and download_url/file_url)
   */
  public function exportCompleted($payload = [])
  {
    $fileName = $payload['file_name'] ?? $payload['fileName'] ?? 'items.xlsx';
    $downloadUrl = $payload['download_url'] ?? $payload['file_url'] ?? $payload['downloadUrl'] ?? null;

    $this->exportStatus = 'success';
    $this->exportDownloadUrl = $downloadUrl;
    $this->exportFileName = $fileName;
    $this->exportError = null;
  }

  /**
   * Handle failed export (triggered from JS Echo listener)
   */
  public function exportFailed($payload = [])
  {
    $this->exportStatus = 'failed';
    $this->exportDownloadUrl = null;
    $this->exportFileName = $payload['file_name'] ?? $payload['fileName'] ?? null;
    $this->exportError = $payload['error'] ?? ($payload['message'] ?? 'Export failed unexpectedly.');
  }

  /**
   * Dismiss any export notification in the Blade partial
   */
  public function dismissExportStatus()
  {
    $this->exportStatus = null;
    $this->exportDownloadUrl = null;
    $this->exportFileName = null;
    $this->exportError = null;
  }

  public function mount()
  {
    $this->itemTypes = ItemType::getValues();
  }

  public function render()
  {
    $itemsStats = Item::select('item_type', DB::raw('COUNT(*) as total'))
      ->groupBy('item_type')
      ->pluck('total', 'item_type');
    $itemGoods    = $itemsStats[ItemType::GOODS]    ?? 0;
    $itemServices = $itemsStats[ItemType::SERVICES] ?? 0;
    $itemRentals  = $itemsStats[ItemType::RENTAL]   ?? 0;

    $categories = Category::select('id', 'name')->whereHas('items')->get();
    $brands = Brand::select('id', 'name')->whereHas('items')->get();
    $sections = Section::select('id', 'name')->whereHas('items')->get();
    $itemStatuses = $this->getItemStatuses();

    $items = Item::searchItems($this->search)
      ->when($this->category != 'All', fn($query) => $query->where('category_id', $this->category))
      ->when($this->brand != 'All', fn($query) => $query->where('brand_id', $this->brand))
      ->when($this->section != 'All', fn($query) => $query->where('section_id', $this->section))
      ->when($this->selectedType != 'All', fn($query) => $query->where('item_type', $this->selectedType))
      ->when(array_key_exists($this->selectedItemStatus, $itemStatuses), function ($query) {
        switch ($this->selectedItemStatus) {
          case 'active':
            $query->active();
            break;
          case 'inactive':
            $query->active(false);
            break;
          default:
            $query;
            break;
        }
        return $query;
      })
      ->orderBy('name')
      ->paginate();

    return view('livewire.item.index', compact(
      'itemStatuses',
      'items',
      'categories',
      'brands',
      'sections',
      'itemGoods',
      'itemServices',
      'itemRentals'
    ));
  }
}
