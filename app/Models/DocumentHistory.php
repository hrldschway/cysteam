<?php

namespace App\Models;

use App\Models\Presenters\DocumentHistoryPresenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentHistory extends Model
{
    use DocumentHistoryPresenter;
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'file_path',
        'is_done',
    ];
}
