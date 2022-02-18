<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserDevice extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'access_token_id',
        'device_id',
        'model',
        'state'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
