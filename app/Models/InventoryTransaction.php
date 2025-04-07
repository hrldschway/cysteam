<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class InventoryTransaction extends Model
{
  use HasFactory;

  /**
   * Mass assignable attributes.
   *
   * @var array
   */
  protected $fillable = [
    'user_id',
    'item_id',
    'source_type',
    'source_id',
    'transaction_code',
    'date',
    'reference_number',
    'remarks',
    'transaction_type',
    'quantity',
    'unit_price',
    'total_value',
    'transaction_date',
  ];

  /**
   * Attribute casting.
   *
   * @var array
   */
  protected $casts = [
    'quantity'         => 'integer',
    'unit_price'       => 'decimal:2',
    'total_value'      => 'decimal:2',
    'transaction_date' => 'datetime',
  ];

  /**
   * Format numeric attributes to have a maximum of 3 decimal places.
   *
   * @param float|null $value
   * @return float|null
   */
  public function getDebitAttribute(?float $value): ?float
  {
    return $this->formatDecimal($value);
  }

  /**
   * Format numeric attributes to have a maximum of 3 decimal places.
   *
   * @param float|null $value
   * @return float|null
   */
  public function getCreditAttribute(?float $value): ?float
  {
    return $this->formatDecimal($value);
  }

  /**
   * Format a given decimal value to 3 decimal places.
   *
   * @param float|null $value
   * @return float|null
   */
  private function formatDecimal(?float $value): ?float
  {
    return $value !== null ? round($value, 3) : null;
  }

  /**
   * Get the URL for the transaction source.
   *
   * @return string|null
   */
  public function getSourceUrlAttribute(): ?string
  {
    if (!$this->source) {
      return null;
    }

    $routes = [
      \App\Models\CartItem::class                 => fn() => route('cart.details', $this->source->cart->id),
      \App\Models\ReceiptEntry::class             => fn() => route('purchaseOrders.show', $this->source->purchaseOrderItem->purchaseOrder->id),
      \App\Models\InventoryCountDiscrepancy::class => fn() => route('inventoryCountDiscrepancies.index', ['id' => $this->source_id]),
      \App\Models\TruckingItem::class             => fn() => route('truckings.endingInventory', $this->source->trucking->id),
      \App\Models\Refund::class                   => fn() => route('reports.refunds', ['id' => $this->source->id]),
      \App\Models\AdjustmentRequestItem::class    => fn() => route('adjustments.show', $this->source->adjustmentRequest->adjustment->id),
      \App\Models\InventoryWithdrawalItem::class  => fn() => route('inventoryWithdrawals.show', $this->source->inventoryWithdrawal->id),
    ];

    return $routes[$this->source_type] ?? $this->dynamicSourceRoute();
  }

  /**
   * Dynamically generate source URL if a standard route exists.
   *
   * @return string|null
   */
  private function dynamicSourceRoute(): ?string
  {
    $modelName = lcfirst(Str::plural(class_basename($this->source)));
    return Route::has("$modelName.show") ? route("$modelName.show", $this->source->id) : null;
  }

  /**
   * Get a human-readable label for the transaction source.
   *
   * @return string
   */
  public function getSourceLabelAttribute(): string
  {
    return preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($this->source_type));
  }

  /**
   * Relationship: Polymorphic source model.
   *
   * @return MorphTo
   */
  public function source(): MorphTo
  {
    return $this->morphTo();
  }

  /**
   * Relationship: User who performed the transaction.
   *
   * @return BelongsTo
   */
  public function user(): BelongsTo
  {
    return $this->belongsTo(User::class);
  }

  /**
   * Relationship: Item related to the transaction.
   *
   * @return BelongsTo
   */
  public function item(): BelongsTo
  {
    return $this->belongsTo(Item::class);
  }

  /**
   * Relationship: Inventory affected by the transaction.
   *
   * @return BelongsTo
   */
  public function inventory(): BelongsTo
  {
    return $this->belongsTo(Inventory::class);
  }

  /**
   * Relationship: Related transactions (if applicable).
   *
   * @return HasMany
   */
  public function relatedTransactions(): HasMany
  {
    return $this->hasMany(InventoryTransaction::class, 'source_id');
  }
}
