<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemMedia extends Model
{
    use HasFactory;

    protected $table = "item_medias";

    protected $fillable = [
        'item_id',
        'media',
        'is_cover',
        'document_id',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
