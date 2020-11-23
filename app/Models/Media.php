<?php

namespace App\Models;
use Optix\Media\Models\Media as BaseMedia;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'file_name', 'disk', 'mime_type', 'size',
    ];

    public function waybills()
    {
        return $this->morphToMany(Waybill::class, 'mediable');
    }

    public function customers()
    {
        return $this->morphToMany(Customer::class, 'mediable');
    }
    
    public function medicines()
    {
        return $this->morphToMany(Medicine::class, 'mediable');
    }

    public function suppliers()
    {
        return $this->morphToMany(Supplier::class, 'mediable');
    }
    
    public function shelves()
    {
        return $this->morphToMany(Shelve::class, 'mediable');
    }
    
    public function agencyProjects()
    {
        return $this->morphToMany(AgencyProject::class, 'mediable');
    }

    public function expenses()
    {
        return $this->morphToMany(Expense::class, 'mediable');
    }

    public function carts()
    {
        return $this->morphToMany(Cart::class, 'mediable');
    }
}
