<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Comment extends Model
{
    use HasFactory, Loggable;

    /**
     * Set the fillable columns.
     *
     * @var array
     */
    protected $fillable = [
        'comment',
        'user_id'
    ];

    /**
     * Get the owning commentable model.
     * 
     * @return void
     */
    public function commentable()
    {
        return $this->morphTo();
    }
}
