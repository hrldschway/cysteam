<?php

namespace App\Http\Livewire\ManualJournals;

use App\Models\ManualJournal;
use App\Models\ManualJournalEntry;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert;

    public $url;
    public $index = 1;
    public $inputs = [];
    public $journalDate, $isAdjustingJournalEntry, $memo;
    public $account, $debit, $credit, $description,
        $partnerType, $partnerId;

	protected $listeners = ['newFieldAdded' => 'initializeSelect2'];

    public function initializeSelect2()
    {
        $this->dispatchBrowserEvent('initialize-select2');
    }

    public function add($index)
    {
        $index = $index + 1;
        $this->index = $index;
        array_push($this->inputs, $index);
		$this->emit('newFieldAdded', $index);
    }

    public function remove($index)
    {
        unset($this->inputs[$index]);
    }

    public function create()
    {
        $validator = Validator::make($this->all(), [
            'account.0' => ['bail', 'required', 'exists:chart_of_accounts,id'],
            'debit.0' => ['bail', 'required', 'numeric'],
            'credit.0' => ['bail', 'required', 'numeric'],
            'description.0' => ['bail', 'required'],
            'partnerType.0' => ['bail', 'required'],
            'partnerId.0' => ['bail', 'required'],
            'account.*' => ['bail', 'required', 'exists:chart_of_accounts,id'],
            'debit.*' => ['bail', 'required', 'numeric'],
            'credit.*' => ['bail', 'required', 'numeric'],
            'description.*' => ['bail', 'required'],
            'partnerType.*' => ['bail', 'required'],
            'partnerId.*' => ['bail', 'required'],
            'journalDate' => ['bail', 'required', 'date'],
            'isAdjustingJournalEntry' => ['bail', 'boolean'],
            'memo' => ['bail', 'required'],
        ]);
    
        if ($validator->fails()) {
            $this->alert('error', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'Validation failed. Please check the form again.',
            ]);
    
            return;
        }
    
        DB::beginTransaction();
    
        try {
            $manualJournal = new ManualJournal();
            $manualJournal->journal_date = Carbon::parse($this->journalDate)->format('Y-m-d');
            $manualJournal->is_adjusting_journal_entry = $this->isAdjustingJournalEntry;
            $manualJournal->memo = $this->memo;
            $manualJournal->save();
    
            foreach ($this->inputs as $key => $value) {
                ManualJournalEntry::create([
                    'manual_journal_id' => $manualJournal->id,
                    'partner_id' => $this->partnerId[$key],
                    'partner_type' => $this->partnerType[$key],
                    'chart_of_account_id' => $this->account[$key],
                    'debit' => $this->debit[$key],
                    'credit' => $this->credit[$key],
                    'description' => $this->description[$key]
                ]);
            }
    
            DB::commit();
    
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The manual journal entry has been created.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
    
            $this->alert('error', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'An error occurred while'
            ]);
        }
    }

    public function updatedPartnerType($value)
    {
        $this->url = "/manual-journals/" . Str::snake(class_basename($value)) . 's';

        $this->dispatchBrowserEvent('render-partner-select');
    }

    public function render()
    {
        return view('livewire.manual-journals.index');
    }
}
