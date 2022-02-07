<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemMedia extends Model
{
    use HasFactory;

    protected $table = "item_medias";

    protected $fillable = [
        'document_id',
        'item_id',
        'media',
        'media_thumbnail',
        'is_cover',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
