<?php

namespace App\Http\Livewire\Loans;

use App\Models\Loan;
use App\Models\LoanFile as ModelsLoanFile;
use Livewire\Component;
use Livewire\WithPagination;

class Loanfile extends Component
{
    use WithPagination;

    public $isModal = false;

    public $loanId;

    public $loanFileId;

    public $loan_id, $filename, $link;

    public $isButtonEnabled = true;

    protected function rules()
    {
        return [
            'filename' => ['bail', 'required'],
            'link' => ['bail', 'required']
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }
    
    public function updatedSearch()
    {
        $this->resetPage();
    }

    private function resetForm()
    {
        $this->reset([
            'loan_id',
            'filename',
            'link',
            'loanFileId',
            'isButtonEnabled',
        ]);
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        $this->isModal = false;    
    }

    public function openEditModal($loanFileId)
    {
        $this->reset('isButtonEnabled');

        $loanFile = ModelsLoanFile::find($loanFileId);
        $this->loanFileId = $loanFileId;

        $this->filename = $loanFile->filename;
        $this->link = $loanFile->link;

        $this->isModal = true;
    }
    
    public function confirm($loanFileId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['loanFileId' => $loanFileId]);
    }

    public function confirmDelete($loanFileId)
    {
        session()->flash('message', 'Loan File was deleted!');

        ModelsLoanFile::find($loanFileId)->delete();
    }

    public function store()
    {
        $validated = $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

        ModelsLoanFile::updateOrCreate(['id' => $this->loanFileId], [
            'loan_id' => $this->loanId,
            'filename' => $validated['filename'],
            'link' => $validated['link']
        ]);

        session()->flash('message', $this->loanFileId ? 'Loan File was updated.' : 'Loan File was created.');
        
        $this->isButtonEnabled = false;
        
        $this->closeCreateModal();
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function mount($loanId)
    {
        $this->loanId = $loanId;
    }

    public function render()
    {
        $loan = Loan::find($this->loanId);
        
        $loanFiles = $loan->loanFiles()->paginate(5);
       
        return view('livewire.loans.loanfile', compact('loanFiles'));
    }
}
