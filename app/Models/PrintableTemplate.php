<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrintableTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'content',
        'paper_size',
        'orientation'
    ];

    public function scopeSearchPrintableTemplates($query, $search = '')
    {
        $query->where('name', 'LIKE', '%' . $search . '%');
    }
}
