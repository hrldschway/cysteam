<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BadOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_item_id',
        'quantity',
        'amount',
        'is_returned',
    ];

    public function cartItem()
    {
        return $this->belongsTo(CartItem::class);
    }
    
    public function generalInventory()
    {
        return $this->morphOne(GeneralInventory::class, 'source');
    }

    public function scopeFilterByDate($query, $filter = null)
    {
        switch($filter) {
            case "today":
                $query->whereDate('created_at', Carbon::now());
                break;
            case "range":
                $query->whereDate('created_at', '>=' , request()->start)
                      ->whereDate('created_at', '<=' , request()->end);
                break;
            default:
                $query->whereDate('created_at', Carbon::now());
                break;
        }
    }

    public function creditMemo()
    {
        return $this->morphOne(CreditMemo::class, 'source');
    }
}
