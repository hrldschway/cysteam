<?php

namespace App\Http\Livewire\Borrowers;

use App\Enums\CollateralTypeEnum;
use App\Enums\Condition;
use App\Models\Borrower;
use App\Models\Collateral;
use App\Models\CollateralLandTitle;
use App\Models\CollateralAtm;
use App\Models\CollateralPdc;
use Livewire\Component;
use Livewire\WithPagination;

class CollateralForm extends Component
{
	use WithPagination;

	// OTHERS
	public $borrower, $collateral_type, $product_name, $value,
			$serial_number, $model_name, $model_number, $manufactured_date,
			$condition = 'EXCELLENT', $description;

	// ATM
	public $bank, $account_name, $account_number, $account_type, $card_number,
			$expiration_date, $pin;

	// LAND TITLE
	public $owner, $title_number, $lot_area, $location, $zonal_valuation;


	// PDC
	public $pdc_bank, $pdc_account_name, $pdc_account_number, $check_number;


	public function mount($borrowerId)
	{
		$this->borrower = Borrower::find($borrowerId);
	}

	public function store()
	{
		$this->validate([
			'collateral_type' => ['bail', 'required']
		]);

		switch ($this->collateral_type) {
			case 'Land Title':
				$this->validate([
					'owner' => ['bail', 'required'],
					'title_number' => ['bail', 'required', 'numeric'],
					'lot_area' => ['bail', 'required'],
					'location' => ['bail', 'required'],
					'zonal_valuation' => ['bail', 'required'],
					'value' => ['bail', 'required', 'numeric'],
				]);
	
				$collateralLandTitle = CollateralLandTitle::updateOrCreate([
					'owner' => $this->owner,
					'title_number' => $this->title_number,
					'lot_area' => $this->lot_area,
					'location' => $this->location,
					'zonal_valuation' => $this->zonal_valuation
				]);
	
				Collateral::updateOrCreate([
					'borrower_id' => $this->borrower->id,
					'collateral_type' => $this->collateral_type,
					'source_id' => $collateralLandTitle->id,
					'source_type' => 'App\Models\CollateralLandTitle',
					'value' => $this->value
				]);
				break;
			
			case 'ATM':
				$this->validate([
					'bank' => ['bail', 'required'],
					'account_name' => ['bail', 'required'],
					'account_number' => ['bail', 'required', 'numeric'],
					'account_type' => ['bail', 'required'],
					'card_number' => ['bail', 'required', 'numeric'],
					'expiration_date' => ['bail', 'required', 'date'],
					'pin' => ['bail', 'required'],
					'value' => ['bail', 'required', 'numeric'],
				]);
	
				$collateralAtm = CollateralAtm::updateOrCreate([
					'bank' => $this->bank,
					'account_name' => $this->account_name,
					'account_number' => $this->account_number,
					'account_type' => $this->account_type,
					'card_number' => $this->card_number,
					'expiration_date' => $this->expiration_date,
					'pin' => $this->pin
				]);
	
				Collateral::updateOrCreate([
					'borrower_id' => $this->borrower->id,
					'collateral_type' => $this->collateral_type,
					'source_id' => $collateralAtm->id,
					'source_type' => 'App\Models\CollateralAtm',
					'value' => $this->value
				]);
				break;

			case 'PDC':
				$this->validate([
					'pdc_bank' => ['bail', 'required'],
					'pdc_account_name' => ['bail', 'required'],
					'pdc_account_number' => ['bail', 'required', 'numeric'],
					'check_number' => ['bail', 'required', 'numeric'],
					'value' => ['bail', 'required', 'numeric'],
				]);
	
				$collateralPdc = CollateralPdc::updateOrCreate([
					'bank' => $this->pdc_bank,
					'account_name' => $this->pdc_account_name,
					'account_number' => $this->pdc_account_number,
					'check_number' => $this->check_number
				]);
	
				Collateral::updateOrCreate([
					'borrower_id' => $this->borrower->id,
					'collateral_type' => $this->collateral_type,
					'source_id' => $collateralPdc->id,
					'source_type' => 'App\Models\CollateralPdc',
					'value' => $this->value,
				]);
				break;

			case 'Others':

				$this->validate([
					'product_name' => ['bail', 'required'],
					'value' => ['bail', 'required', 'numeric'],
					'serial_number' => ['bail', 'required'],
					'model_name' => ['bail', 'required'],
					'model_number' => ['bail', 'required'],
					'manufactured_date' => ['bail', 'required', 'date'],
					'condition' => ['bail', 'required'],
					'condition.required' => ['The condition field is required.'],
					'description' => ['bail', 'required'],
				]);

				Collateral::updateOrCreate([
					'borrower_id' => $this->borrower->id,
					'collateral_type' => $this->collateral_type,
					'product_name' => $this->product_name,
					'value' => $this->value,
					'serial_number' => $this->serial_number,
					'model_name' => $this->model_name,
					'model_number' => $this->model_number,
					'manufactured_date' => $this->manufactured_date,
					'condition' => $this->condition,
					'description' => $this->description
				]);

				break;
		}

		return redirect()->route('borrowers.show', $this->borrower->id);
	}

    public function render()
    {
		$collateralTypes = CollateralTypeEnum::getValues();
		$conditions = Condition::getValues();

        return view('livewire.borrowers.collateral-form', compact('collateralTypes', 'conditions'));
    }
}
