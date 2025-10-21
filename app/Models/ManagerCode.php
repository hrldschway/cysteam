<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManagerCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'created_by',
        'expires_at',
        'is_used'
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function managerCodeUsage()
    {
        return $this->hasOne(ManagerCodeUsage::class);
    }
}
