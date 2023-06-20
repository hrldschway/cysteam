<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ManualJournal extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'journal_date',
        'is_adjusting_journal_entry',
        'memo',
        'template_name',
        'type',
        'days_in_advance',
        'interval',
        'recurring_type',
        'recurring_day',
        'recurring_month',
        'start_date',
        'end_date',
    ];


    public function scopeSearchManualJournals($query, $search = '')
    {
        if ($search) {
            $query->whereNotNull('memo')
                ->where('memo', 'LIKE', '%' . $search . '%');
        }
    
        return $query;
    }

    public function manualJournalEntries()
    {
        return $this->hasMany(ManualJournalEntry::class);
    }
}
