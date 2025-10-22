<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManagerCodeUsage extends Model
{
    use HasFactory;

    protected $fillable = [
        'manager_code_id',
        'user_id',
        'action',
        'description',
    ];

    public function managerCode()
    {
        return $this->belongsTo(ManagerCode::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
