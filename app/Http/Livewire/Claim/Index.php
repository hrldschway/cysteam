<?php

namespace App\Http\Livewire\Claim;

use App\Models\Claim;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $search;

    public $isModal = false;

    public $claimId;

    public $partner, $claim_type_id, $amount;

    public $isButtonEnabled = true;

    protected $validationAttributes = [
        'partner' => 'partner',
        'claim_type_id' => 'claim type',
    ];

    public function getPartners()
    {
        $this->dispatchBrowserEvent('load-partners');
    }

    public function getClaimTypes()
    {
        $this->dispatchBrowserEvent('load-claim-types');
    }

    protected function rules()
    {
        return [
            'partner' => ['bail', 'required'],
            'claim_type_id' => ['bail', 'required'],
            'amount' => ['bail', 'numeric', 'required']
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->partner = '';
        $this->claim_type_id = '';
        $this->amount = '';
        $this->claimId = '';
        $this->isButtonEnabled = '';
    }

    public function store()
    {
        $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }
        
        $partner = explode('-', $this->validate()['partner']);
        $partnerId = $partner[0];
        $partnerType = $partner[1];

        Claim::updateOrCreate(['id' => $this->claimId], [
            'partner_id' => $partnerId,
            'partner_type' => $partnerType,
            'claim_type_id' => $this->claim_type_id,
            'amount' => $this->amount,
        ]);

        session()->flash('message', $this->claimId ? 'Claim was updated.' : 'Claim was created.');

        $this->isButtonEnabled = false;

        $this->resetForm();
        
        $this->closeCreateModal();

    }

    public function openCreateModal()
    {
        $this->getPartners();
        $this->getClaimTypes();

        $this->reset(['isModal', 'claimId']);
        $this->isModal = true;
    }

    public function closeCreateModal()
    {
        if ($this->claim_type_id) {
            $this->dispatchBrowserEvent('reset-selected-claim-type');
        }

        $this->resetForm();

        $this->isModal = false;    
    }

    public function openEditModal($claimId)
    {
        $this->reset('isButtonEnabled');

        $claim = Claim::find($claimId);
        $this->claimId = $claimId;

        $this->partner = [$claim->partner_id, $claim->partner_type];
        $this->claim_type_id = $claim->claim_type_id;
        $this->amount = $claim->amount;

        $this->isModal = true;
    }

    public function confirmDelete($claimId)
    {
        session()->flash('message', 'Claim was deleted!');

        Claim::find($claimId)->delete();
    }

    public function confirm($claimId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['claimId' => $claimId]);
    }

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        $claims = Claim::searchClaims($this->search)->latest()->paginate();

        return view('livewire.claim.index', compact('claims'));
    }
}
