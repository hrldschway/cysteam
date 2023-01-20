<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class CompanyDetail extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'type', 
        'content'
    ];

    protected $appends = [
        'name',
    ];

    public function getNameAttribute()
    {
        return $this->content;
    }
    
    public function payable()
    {
        return $this->morphOne(Payable::class, 'partner');
    }
    
    public function file()
    {
        return $this->morphOne(File::class, 'file');
    }
}
