<?php

namespace App\Http\Livewire\ManualJournals;

use App\Models\Customer;
use App\Models\Employee;
use App\Models\ManualJournal;
use App\Models\ManualJournalEntry;
use App\Models\Supplier;
use App\Services\Accounting\AccountingTransactionService;
use App\Traits\CustomWithPagination;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Form extends Component
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;
    public $url;
    public $index = 1;
    public $inputs = [];
    public $journalDate, $isAdjustingJournalEntry = 0, $memo;
    public $account, $debit, $credit, $description, $partnerType, $partnerId;

	protected $listeners = ['newFieldAdded' => 'initializeSelect2'];

    public function initializeSelect2()
    {
        $this->dispatchBrowserEvent('initialize-select2');
    }

	public function mount()
	{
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
    
    public function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    protected function rules()
    {
        return [
            'journalDate' => 'required|date',
            'memo' => 'required',
            'account.*' => 'required|exists:chart_of_accounts,id',
            'debit.*' => 'required|numeric',
            'credit.*' => 'required|numeric',
            'description.*' => 'required',
            'partnerType.*' => 'required',
            'partnerId.*' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'journalDate.required' => 'The journal date field is required.',
            'journalDate.date' => 'The journal date must be a valid date.',
            'memo.required' => 'The fucking memo field is required.',
            'account.*.required' => 'The account field is required for all rows.',
            'account.*.exists' => 'One or more selected accounts in the rows are invalid.',
            'debit.*.required' => 'The debit field is required for all rows.',
            'debit.*.numeric' => 'The debit field must be a number for all rows.',
            'credit.*.required' => 'The credit field is required for all rows.',
            'credit.*.numeric' => 'The credit field must be a number for all rows.',
            'description.*.required' => 'The description field is required for all rows.',
            'partnerType.*.required' => 'The partner type field is required for all rows.',
            'partnerId.*.required' => 'The partner ID field is required for all rows.',
        ];
    }

    protected function resetForm()
    {
        $this->account = '';
        $this->credit = '';
        $this->debit = '';
        $this->description = '';
        $this->partnerId = '';
        $this->partnerType = '';
        $this->partnerId = '';
        $this->journalDate = null;
        $this->isAdjustingJournalEntry = 0;
        $this->memo = '';
        $this->inputs[] = null;
        $this->inputs[] = 1;
    }

    public function create()
    {
        $this->validate();

        $data = [];

        $data['journalDate'] = $this->journalDate;
        $data['isAdjustingJournalEntry'] = $this->isAdjustingJournalEntry;
        $data['memo'] = $this->memo;

        $rows = [];
        foreach ($this->inputs as $key => $value) {
            $row = [];
            $row['account'] = intval($this->account[$key + 1]);
            $row['debit'] = $this->debit[$key + 1];
            $row['credit'] = $this->credit[$key + 1];
            $row['description'] = $this->description[$key + 1];
            $row['partnerType'] = $this->partnerType[$key + 1];
            $row['partnerId'] = intval($this->partnerId[$key + 1]);

            $rows[] = $row;
        }
        $data['rows'] = $rows;

        $debitSum = array_sum(array_column($rows, 'debit'));
        $creditSum = array_sum(array_column($rows, 'credit'));

        if ($debitSum == $creditSum) {
            $manualJournal = new ManualJournal();
            $manualJournal->journal_date = Carbon::parse($data['journalDate'])->format('Y-m-d');
            $manualJournal->is_adjusting_journal_entry = $data['isAdjustingJournalEntry'];
            $manualJournal->memo = $data['memo'];
            $manualJournal->save();

            $accountingTransactionService = new AccountingTransactionService;
            $accountingTransactionService->create($manualJournal, $manualJournal->journal_date);
    
            foreach ($data['rows'] as $row) {
                $manualJournalEntry = new ManualJournalEntry();
                $manualJournalEntry->manual_journal_id = $manualJournal->id;
                $manualJournalEntry->chart_of_account_id = intval($row['account']);
                $manualJournalEntry->debit = $row['debit'];
                $manualJournalEntry->credit = $row['credit'];
                $manualJournalEntry->description = $row['description'];

                switch ($row['partnerType']) {
                    case 'customers':
                            $partnerType = Customer::class;
                        break;
                    case 'suppliers':
                            $partnerType = Supplier::class;
                        break;
                    case 'employees':
                            $partnerType = Employee::class;
                        break;
                }

                $manualJournalEntry->partner_type = $partnerType;
                $manualJournalEntry->partner_id = intval($row['partnerId']);
                $manualJournalEntry->save();
            } 

            $this->resetForm();
            
            $this->emitTo('manual-journals.index', 'refresh');
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'Manual journal entries was successfully created.',
            ]);

            return redirect()->route('manualJournals.index');
        } else {
            $this->alert('error', '', [
                'position' => 'center',
                'timer' => null,
                'toast' => false,
                'confirmButtonText' => 'Ok',
                'showConfirmButton' => true,
                'text' => 'The sum of the \'debit\' values and the sum of the \'credit\' values must be equal to ensure balance.',
            ]);
        }
    }

    public function render()
    {
        return view('livewire.manual-journals.form');
    }
}
