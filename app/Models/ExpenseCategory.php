<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class ExpenseCategory extends Model
{
    use HasFactory, Loggable;

    protected $fillable = ['title'];

    /**
     * Local scope for searching expense categories.
     * 
     * @param  $query
     * @param  string $searchQuery
     * @return void
     */
    public function scopeSearchExpenseCategories($query, $searchQuery = '')
    {
        return $query->where('title', 'LIKE', '%' . $searchQuery . '%');
    }
}
