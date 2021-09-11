<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CancelTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
      'source_id',
      'source_type'
    ];

    public function source()
    {
        return $this->morphTo('source');
    }

    public function user()
    {
      return $this->belongsTo(User::class);
    }
}
