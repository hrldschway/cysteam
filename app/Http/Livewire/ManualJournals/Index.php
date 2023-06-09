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
    public $account, $debit, $credit, $description, $partnerType, $partnerId;

	protected $listeners = ['newFieldAdded' => 'initializeSelect2'];

    public function initializeSelect2()
    {
        $this->dispatchBrowserEvent('initialize-select2');
    }

	public function mount()
	{
		// Add the first index
		$this->inputs[] = 1;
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

		// dd($this->inputs);
		$data = [];

		// Collect data from form fields
		$data['journalDate'] = $this->journalDate;
		$data['isAdjustingJournalEntry'] = $this->isAdjustingJournalEntry;
		$data['memo'] = $this->memo;

		// Collect data from table rows
		$rows = [];
		foreach ($this->inputs as $key => $value) {
			$row = [];
			$row['account'] = $this->account[$key+1];
			$row['debit'] = $this->debit[$key+1];
			$row['credit'] = $this->credit[$key+1];
			$row['description'] = $this->description[$key+1];
			$row['partnerType'] = $this->partnerType[$key+1];
			$row['partnerId'] = $this->partnerId[$key+1];

			$rows[] = $row;
		}
		$data['rows'] = $rows;

		dd($data);
        // $messages = [
        //     'account.0.required' => 'The account field is required.',
        //     'account.0.exists' => 'The selected account is invalid.',
        //     'debit.0.required' => 'The debit field is required.',
        //     'debit.0.numeric' => 'The debit field must be a number.',
        //     'credit.0.required' => 'The credit field is required.',
        //     'credit.0.numeric' => 'The credit field must be a number.',
        //     'description.0.required' => 'The description field is required.',
        //     'partnerType.0.required' => 'The partner type field is required.',
        //     'partnerId.0.required' => 'The partner ID field is required.',
        //     'account.*.required' => 'The account field is required.',
        //     'account.*.exists' => 'One or more selected accounts are invalid.',
        //     'debit.*.required' => 'The debit field is required.',
        //     'debit.*.numeric' => 'The debit field must be a number.',
        //     'credit.*.required' => 'The credit field is required.',
        //     'credit.*.numeric' => 'The credit field must be a number.',
        //     'description.*.required' => 'The description field is required.',
        //     'partnerType.*.required' => 'The partner type field is required.',
        //     'partnerId.*.required' => 'The partner ID field is required.',
        //     'journalDate.required' => 'The journal date field is required.',
        //     'journalDate.date' => 'The journal date must be a valid date.',
        //     'isAdjustingJournalEntry.boolean' => 'The adjusting journal entry field must be a boolean value.',
        //     'memo.required' => 'The memo field is required.',
        // ];

        // $validator = Validator::make($this->all(), [
        //     'account.0' => ['bail', 'required', 'exists:chart_of_accounts,id'],
        //     'debit.0' => ['bail', 'required', 'numeric'],
        //     'credit.0' => ['bail', 'required', 'numeric'],
        //     'description.0' => ['bail', 'required'],
        //     'partnerType.0' => ['bail', 'required'],
        //     'partnerId.0' => ['bail', 'required'],
        //     'account.*' => ['bail', 'required', 'exists:chart_of_accounts,id'],
        //     'debit.*' => ['bail', 'required', 'numeric'],
        //     'credit.*' => ['bail', 'required', 'numeric'],
        //     'description.*' => ['bail', 'required'],
        //     'partnerType.*' => ['bail', 'required'],
        //     'partnerId.*' => ['bail', 'required'],
        //     'journalDate' => ['bail', 'required', 'date'],
        //     'isAdjustingJournalEntry' => ['bail', 'boolean'],
        //     'memo' => ['bail', 'required'],
        // ], $messages);
    
        // if ($validator->fails()) {
        //     $errorMessages = '';

        //     foreach ($validator->errors()->all() as $message) {
        //         $errorMessages .= $message . '<br>';
        //     }
        
        //     $this->alert('error', '', [
        //         'position' => 'center',
        //         'timer' => 3000,
        //         'toast' => false,
        //         'text' => 'Validation failed. Please check the form again.<br>' . $errorMessages,
        //     ]);
        
        //     // return;
        // }
    
        // DB::beginTransaction();
    
        // try {
            // $manualJournal = new ManualJournal();
            // $manualJournal->journal_date = Carbon::parse($this->journalDate)->format('Y-m-d');
            // $manualJournal->is_adjusting_journal_entry = $this->isAdjustingJournalEntry;
            // $manualJournal->memo = $this->memo;
            // $manualJournal->save();
            
            // switch ($this->partnerType) {
            //     case 'customers':
            //         $this->partnerType = 'App\Models\Customer';
            //         break;
            //     case 'suppliers':
            //         $this->partnerType = 'App\Models\Supplier';
            //         break;
            //     case 'employees':
            //         $this->partnerType = 'App\Models\Employee';
            //         break;
            // }

            // $manualJournalEntry = new ManualJournalEntry();
            // $manualJournalEntry->manual_journal_id = $manualJournal->id;
            // $manualJournalEntry->chart_of_account_id = $this->account;
            // $manualJournalEntry->partner_id = $this->partnerId;
            // $manualJournalEntry->partner_type = $this->partnerType;
            // $manualJournalEntry->debit = $this->debit;
            // $manualJournalEntry->credit = $this->credit;
            // $manualJournalEntry->description = $this->description;
            // dd($manualJournalEntry);
            // $manualJournalEntry->save();
    
            // foreach ($this->inputs as $key => $value) {
            //     dd($key);
            //     ManualJournalEntry::create([
            //         'manual_journal_id' => $manualJournal->id,
            //         'partner_id' => $this->partnerId[$key],
            //         'partner_type' => $this->partnerType[$key],
            //         'chart_of_account_id' => $this->account[$key],
            //         'debit' => $this->debit[$key],
            //         'credit' => $this->credit[$key],
            //         'description' => $this->description[$key]
            //     ]);
            // }
    
        //     DB::commit();
    
        //     $this->alert('success', '', [
        //         'position' => 'center',
        //         'timer' => 3000,
        //         'toast' => false,
        //         'text' => 'The manual journal entry has been created.',
        //     ]);
        // } catch (\Exception $e) {
        //     DB::rollBack();
    
        //     $this->alert('error', '', [
        //         'position' => 'center',
        //         'timer' => 3000,
        //         'toast' => false,
        //         'text' => 'An error occurred while'
        //     ]);
        // }
    }

    public function render()
    {
        return view('livewire.manual-journals.index');
    }
}
