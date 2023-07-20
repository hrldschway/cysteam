<?php

namespace App\Http\Livewire\ManualJournals;

use App\Enums\RecurringTypeEnum;
use App\Models\File;
use App\Models\ManualJournal;
use App\Models\ManualJournalEntry;
use App\Services\Accounting\AccountingTransactionService;
use App\Traits\CustomWithPagination;
use Carbon\Carbon;
use Illuminate\Support\Arr;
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
    public $template_name, $type, $days_in_advance;
    public $interval, $recurring_type, $recurring_day, $recurring_month, $start_date, $end_date;
    public $displayRecurringForm = false;
    public $manualJournal;
    public $partnerName, $accountName; 
    public $files = [];

	protected $listeners = ['newFieldAdded' => 'initializeSelect2'];

    public function initializeSelect2()
    {
        $this->dispatchBrowserEvent('initialize-select2');
    }

	public function mount($manualJournalId = null)
	{
		$this->inputs[] = 1;
        $this->initializeRowValues(1);

        $this->manualJournal = ManualJournal::findOrNew($manualJournalId);
        if ($this->manualJournal->id) {
            $this->index = $this->manualJournal->manualJournalEntries->count();
            $this->displayRecurringForm = $this->manualJournal->template_name ? true : false;
            $this->journalDate = Carbon::parse($this->manualJournal->journal_date)->format('F j, Y');
            $this->isAdjustingJournalEntry = $this->manualJournal->is_adjusting_journal_entry;
            $this->memo = $this->manualJournal->memo;
            $this->template_name = $this->manualJournal->template_name;
            $this->type = $this->manualJournal->type;
            $this->days_in_advance = $this->manualJournal->days_in_advance;
            $this->interval = $this->manualJournal->interval;
            $this->recurring_day = $this->manualJournal->recurring_day;
            $this->recurring_month = $this->manualJournal->recurring_month;
            $this->recurring_type = $this->manualJournal->recurring_type;
            $this->start_date = Carbon::parse($this->manualJournal->start_date)->format('Y-m-d');
            $this->end_date = Carbon::parse($this->manualJournal->end_date)->format('Y-m-d');

            $this->inputs = [];

            foreach ($this->manualJournal->manualJournalEntries as $manualJournalEntry) {
                $this->manualJournal->manualJournalEntries->map(function ($manualJournalEntry, $index) {
                    $manualJournalEntry->number = $index + 1;
                    return $manualJournalEntry;
                });
                
                $this->inputs[] = $manualJournalEntry->number;

                $key = $manualJournalEntry->number;
                $this->account[$key] = $manualJournalEntry->chart_of_account_id;
                $this->debit[$key] = $manualJournalEntry->debit;
                $this->credit[$key] = $manualJournalEntry->credit;
                $this->description[$key] = $manualJournalEntry->description;
                $this->partnerType[$key] = $manualJournalEntry->partner_type;
                $this->partnerId[$key] = $manualJournalEntry->partner_id;
                $this->partnerName[$key] = $manualJournalEntry->partner_name;
                $this->accountName[$key] = $manualJournalEntry->chartOfAccount->name;
            }
        }
	}

    public function toggleRecurringForm()
    {
        $this->displayRecurringForm = !$this->displayRecurringForm;
        if ($this->displayRecurringForm == true) {
            $this->dispatchBrowserEvent('render-type-select');
            $this->dispatchBrowserEvent('render-recurring-type-select');
        }
    }

    public function updatedType($value)
    {
        if ($value == 'Scheduled') {
            $this->dispatchBrowserEvent('render-recurring-type-select');
        }
    }

    public function add($index)
    {
        $index = $index + 1;
        $this->index = $index;
        array_push($this->inputs, $index);
        $this->initializeRowValues($index);
		$this->emit('newFieldAdded', $index);
    }

    protected function initializeRowValues($index)
    {
        $this->debit[$index] = 0;
        $this->credit[$index] = 0;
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
        $rules = [
            'journalDate' => ['bail', 'required', 'date'],
            'memo' => ['bail', 'nullable'],
            'account.*' => ['bail', 'required', 'exists:chart_of_accounts,id'],
            'debit.*' => ['bail', 'required', 'numeric'],
            'credit.*' => ['bail', 'required', 'numeric'],
            'description.*' => ['bail', 'nullable'],
            'partnerType.*' => ['bail', 'nullable'],
            'partnerId.*' => ['bail', 'nullable'],
        ];
    
        if ($this->displayRecurringForm) {
            $rules['template_name'] = ['bail', 'required'];
            $rules['type'] = ['bail', 'required'];
            $rules['days_in_advance'] = ['bail', 'nullable'];

            if ($this->type == RecurringTypeEnum::SCHEDULED) {
                $rules['interval'] = ['bail', 'required'];
                $rules['recurring_type'] = ['bail', 'required'];
                $rules['recurring_day'] = ['bail', 'required'];
                $rules['recurring_month'] = ['bail', 'required', 'numeric'];
                $rules['start_date'] = ['bail', 'required', 'date'];
                $rules['end_date'] = ['bail', 'nullable', 'date', 'after:start_date'];
            }
        }
    
        return $rules;
    }

    public function messages()
    {
        return [
            'journalDate.required' => 'The journal date field is required.',
            'journalDate.date' => 'The journal date must be a valid date.',
            'template_name.required' => 'The template name field is required.',
            'type.required' => 'The type field is required.',
            'days_in_advance' => 'The days in advance field must be a number.',
            'interval.required' => 'The interval field is required.',
            'recurring_type.required' => 'The recurring type field is required.',
            'recurring_day.required' => 'The recurring day field is required.',
            'recurring_month.required' => 'The recurring month field is required.',
            'recurring_month.numeric' => 'The recurring month field must be a number.',
            'start_date.required' => 'The start date field is required.',
            'start_date.date' => 'The start date must be a valid date.',
            'end_date.date' => 'The end date must be a valid date.',
            'end_date.after' => 'The end date must be greater than the start date.',
            'account.*.required' => 'The account field is required for all rows.',
            'account.*.exists' => 'One or more selected accounts in the rows are invalid.',
            'debit.*.required' => 'The debit field is required for all rows.',
            'debit.*.numeric' => 'The debit field must be a number for all rows.',
            'credit.*.required' => 'The credit field is required for all rows.',
            'credit.*.numeric' => 'The credit field must be a number for all rows.',
            'partnerType.*.required' => 'The partner type field is required for all rows.',
            'partnerId.*.required' => 'The partner ID field is required for all rows.'
        ];
    }

    public function save()
    {
        $this->validate();

        $data = [];

        $data['journalDate'] = $this->journalDate;
        $data['isAdjustingJournalEntry'] = $this->isAdjustingJournalEntry;
        $data['memo'] = $this->memo;
        $data['template_name'] = $this->template_name;
        $data['type'] = $this->type;
        $data['days_in_advance'] = $this->days_in_advance;
        $data['interval'] = $this->interval;
        $data['recurring_type'] = $this->recurring_type;
        $data['recurring_day'] = $this->recurring_day;
        $data['recurring_month'] = $this->recurring_month;
        $data['start_date'] = $this->start_date;
        $data['end_date'] = $this->end_date;

        $rows = [];
        foreach ($this->inputs as $key => $value) {
            $row = [];
            $row['account'] = intval($this->account[$key + 1]);
            $row['debit'] = $this->debit[$key + 1];
            $row['credit'] = $this->credit[$key + 1];
            $row['description'] = isset($this->description[$key + 1]) ? $this->description[$key + 1] : null;
            $row['partnerType'] = isset($this->partnerType[$key + 1]) ? $this->partnerType[$key + 1] : null;
            $row['partnerId'] =  isset($this->partnerId[$key + 1]) ? intval($this->partnerId[$key + 1]) : null;

            $rows[] = $row;
        }
        $data['rows'] = $rows;

        $debitSum = array_sum(array_column($rows, 'debit'));
        $creditSum = array_sum(array_column($rows, 'credit'));

        if ($debitSum == $creditSum) {
            $manualJournal = ManualJournal::updateOrCreate(['id' => $this->manualJournal->id], [
                'journal_date' => Carbon::parse($data['journalDate'])->format('Y-m-d'),
                'is_adjusting_journal_entry' => $data['isAdjustingJournalEntry'],
                'memo' => $data['memo'],
                'template_name' => $data['template_name'],
                'type' => $data['type'],
                'days_in_advance' => $data['days_in_advance'],
                'interval' => $data['interval'],
                'recurring_type' => $data['recurring_type'],
                'recurring_day' => $data['recurring_day'],
                'recurring_month' => $data['recurring_month'],
                'start_date' => isset($data['start_date']) ? Carbon::parse($data['start_date'])->format('Y-m-d') : null,
                'end_date' => isset($data['end_date']) ? Carbon::parse($data['end_date'])->format('Y-m-d') : null,
            ]);

    
            if ($this->manualJournal->id) {
                $accountingTransactionService = new AccountingTransactionService;
                $accountingTransactionService->create($manualJournal, 'update', $manualJournal->journal_date);

                $statusMessage = 'Manual journal entries was successfully updated.';

                foreach ($data['rows'] as $key => $row) {
                    foreach ($this->manualJournal->manualJournalEntries as $index => $manualJournalEntry) {
                        if ($key === $index) {
                            $manualJournalEntry->debit = $row['debit'];
                            $manualJournalEntry->credit = $row['credit'];
                            $manualJournalEntry->description = $row['description'];
                            $manualJournalEntry->save();
                        }
                    }
                }
            } else {
                $accountingTransactionService = new AccountingTransactionService;
                $accountingTransactionService->create($manualJournal, 'create', $manualJournal->journal_date);

                $statusMessage = 'Manual journal entries was successfully created.';

                foreach ($data['rows'] as $row) {
                    $manualJournalEntry = new ManualJournalEntry();
                    $manualJournalEntry->manual_journal_id = $manualJournal->id;
                    $manualJournalEntry->chart_of_account_id = intval($row['account']);
                    $manualJournalEntry->debit = $row['debit'];
                    $manualJournalEntry->credit = $row['credit'];
                    $manualJournalEntry->description = isset($row['description']) ? $row['description'] : null;
                    $manualJournalEntry->partner_type = isset($row['partnerType']) ? 'App\Models\\' . $row['partnerType'] : null;
                    $manualJournalEntry->partner_id = isset($row['partnerId']) ? intval($row['partnerId']) : null;
                    $manualJournalEntry->save();
                } 
            }

            foreach($this->files as $file) {
                $newFile = new File([
                    'user_id' => auth()->user()->id,
                    'file_id' => $manualJournal->id,
                    'file_type' => get_class($manualJournal),
                    'name' => $file['name'],
                    'url' => $file['url'],
                    'size' => $file['size'],
                    'data' => $file['data']
                ]);
                $newFile->save();
            }
            
            $this->emitTo('manual-journals.index', 'refresh');
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => $statusMessage,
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

    public function uploadFileInfo(array $fileInfo)
    {   
        $file = [
            'name' => Arr::get($fileInfo, 'name'),
            'url' => Arr::get($fileInfo, 'cdnUrl'),
            'size' => Arr::get($fileInfo, 'size'),
            'data' => json_encode($fileInfo)
        ];

        array_push($this->files, $file);
    }

    public function removeFile($index)
    {
        array_splice($this->files, $index, 1);
    }

    public function render()
    {
        $recurringTypes = RecurringTypeEnum::getValues();
        $recurringDays = collect(range(1, 31));

        return view('livewire.manual-journals.form', 
            compact('recurringTypes', 'recurringDays'));
    }
}
