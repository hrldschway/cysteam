<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InventoryTransaction extends Model
{
  use HasFactory;

  /**
   * Mass assignable attributes
   */
  protected $fillable = [
    'source_type',
    'source_id',
    'user_id',
    'item_id',
    'inventory_id',
    'transaction_type',
    'quantity',
    'unit_price',
    'total_value',
    'transaction_date',
    'remarks',
  ];

  /**
   * Casts attributes to native types
   */
  protected $casts = [
    'quantity'          => 'integer',
    'unit_price'        => 'decimal:2',
    'total_value'       => 'decimal:2',
    'transaction_date'  => 'datetime',
  ];


  public function getDebitAttribute($value)
  {
    if (preg_match('/^[0-9]+(\.[0-9]{1,2})?$/', $value)) {
      $whole = (int) $value;
      $fraction = $value - $whole;
      if ($fraction == '.0') {
        return round($whole, 3);
      }
    }

    if ($value) {
      return round($value, 3);
    }
  }

  public function getCreditAttribute($value)
  {
    if (preg_match('/^[0-9]+(\.[0-9]{1,2})?$/', $value)) {
      $whole = (int) $value;
      $fraction = $value - $whole;
      if ($fraction == '.0') {
        return round($whole, 3);
      }
    }

    if ($value) {
      return round($value, 3);
    }
  }

  /**
   * Relationship: Polymorphic source model
   *
   * @return MorphTo
   */
  public function source(): MorphTo
  {
    return $this->morphTo();
  }

  /**
   * Relationship: User who performed the transaction
   *
   * @return BelongsTo
   */
  public function user(): BelongsTo
  {
    return $this->belongsTo(User::class);
  }

  /**
   * Relationship: Item related to the transaction
   *
   * @return BelongsTo
   */
  public function item(): BelongsTo
  {
    return $this->belongsTo(Item::class);
  }

  /**
   * Relationship: Inventory affected by the transaction
   *
   * @return BelongsTo
   */
  public function inventory(): BelongsTo
  {
    return $this->belongsTo(Inventory::class);
  }

  /**
   * Relationship: Related transactions (if applicable)
   *
   * @return HasMany
   */
  public function relatedTransactions(): HasMany
  {
    return $this->hasMany(InventoryTransaction::class, 'source_id');
  }
}
