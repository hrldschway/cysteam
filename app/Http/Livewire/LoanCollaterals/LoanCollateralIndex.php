<?php

namespace App\Http\Livewire\LoanCollaterals;

use App\Enums\CollateralTypeEnum;
use App\Models\Collateral;
use App\Traits\CustomWithPagination;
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
            'refresh'
        ];
    }

    protected function getCollaterals()
    {
        $collaterals = Collateral::where('loan_id', $this->loanId);
        if (in_array($this->collateralType, CollateralTypeEnum::getValues())) {
            $collaterals = $collaterals->where('collateral_type', $this->collateralType);
        }
        return $collaterals->paginate();
    }

    public function refresh()
    {
        $refresh;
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
