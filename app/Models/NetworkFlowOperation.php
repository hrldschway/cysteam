<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NetworkFlowOperation extends Model
{
	use HasFactory;

    protected $fillable = ['source_id', 'source_type', 'type', 'user_id', 'state'];

    public function source()
    {
        return $this->morphTo();
    }
}
