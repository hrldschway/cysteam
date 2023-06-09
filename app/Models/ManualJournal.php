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
        'memo'
    ];


    public function scopeSearchManualJournals($query, $search = '')
    {
        return $query->where('memo', 'LIKE', '%' . $search . '%');
    }

    public function manualJournalEntries()
    {
        return $this->hasMany(ManualJournalEntry::class);
    }
}
