<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ManualJournalEntry extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'manual_journal_id',
        'chart_of_account_id',
        'partner_id',
        'partner_type',
        'debit',
        'credit',
        'description'
    ];

    public function manualJournal()
    {
        return $this->belongsTo(ManualJournal::class);
    }

    public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class);
    }
}
