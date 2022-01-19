<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Document extends Model
{
    use HasFactory, Loggable;

    protected $fillable = ['user_id','name', 'type', 'location'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function waybills()
    {
        return $this->morphToMany(Waybill::class, 'documentable');
    }
}
