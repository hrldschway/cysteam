<?php

namespace App\Http\Livewire\LoanCollaterals;

use App\Enums\CollateralTypeEnum;
use App\Models\Collateral;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class LoanCollateralIndex extends Component
{
    use CustomWithPagination, LivewireAlert;

    protected $paginationTheme = 'bootstrap';

    protected $pageName = 'collateralsPage';

    public $loanId;

    public $search, $collateralType, $collateralTypes;

    protected function getListeners()
    {
        return [
            'refresh',
            'deleteCollateral'
        ];
    }

    protected function getCollaterals()
    {
        $collaterals = Collateral::where('loan_id', $this->loanId)->latest();
        if (in_array($this->collateralType, CollateralTypeEnum::getValues())) {
            $collaterals = $collaterals->where('collateral_type', $this->collateralType);
        }
        return $collaterals->paginate(10);
    }

    public function refresh()
    {
        $refresh;
    }

    public function confirmDeleteCollateral(Collateral $collateral)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'Remove Collateral?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteCollateral',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Remove',
            'data' => ['collateral' => $collateral->id]
        ]);
    }

    public function deleteCollateral($data)
    {
        if ($collateral = Collateral::find(Arr::get($data, 'data.collateral'))) {
            if ($collateral->source) {
                $collateral->source->delete();
            }
            $collateral->delete();
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The collateral has been removed.',
            ]);
        }
    }

    public function mount($loanId)
    {
        $this->loanId = $loanId;
    }

    public function render()
    {
        $collaterals = $this->getCollaterals();
        return view('livewire.loan-collaterals.loan-collateral-index', compact('collaterals'));
    }
}
