<?php

namespace App\Http\Livewire\Borrowers;

use App\Enums\CollateralTypeEnum;
use App\Enums\Condition;
use App\Models\Borrower;
use App\Models\Collateral;
use App\Models\CollateralLandTitle;
use Livewire\Component;
use Livewire\WithPagination;

class CollateralForm extends Component
{
	use WithPagination;

	// OTHERS
	public $borrower, $collateral_type, $product_type, $value,
			$serial_number, $model_name, $model_number, $manufactured_date,
			$condition, $description;

	// ATM
	public $bank, $account_name, $account_number, $account_type, $card_number,
			$expiration_date, $pin;

	// LAND TITLE
	public $owner, $title_number, $lot_area, $location, $zonal_valuation, $market_value;


	// PDC
	public $pdc_bank, $pdc_account_name, $pdc_account_number, $check_number;


	public function mount($borrowerId)
	{
		$this->borrower = Borrower::find($borrowerId);
	}

	public function store()
	{
		if ($this->collateral_type = 'Land Title')
		{
			$collateralLandTitle = CollateralLandTitle::updateOrCreate([
				'owner' => $this->owner,
				'title_number' => $this->title_number,
				'lot_area' => $this->lot_area,
				'location' => $this->location,
				'zonal_valuation' => $this->zonal_valuation,
				'market_value' => $this->market_value
			]);

			Collateral::updateOrCreate([
				'borrower_id' => $this->borrower->id,
				'collateral_type' => $this->collateral_type,
				'source_id' => $collateralLandTitle->id,
				'source_type' => 'App\Models\CollateralLandTitle'
			]);
		}


		if ($this->collateral_type = 'ATM')
		{
			$collateralLandTitle = CollateralLandTitle::updateOrCreate([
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
				'source_id' => $collateralLandTitle->id,
				'source_type' => 'App\Models\CollateralLandTitle'
			]);
		}


		if ($this->collateral_type = 'PDC')
		{
			$collateralLandTitle = CollateralLandTitle::updateOrCreate([
				'bank' => $this->pdc_bank,
				'account_name' => $this->pdc_account_name,
				'account_number' => $this->pdc_account_number,
				'check_number' => $this->check_number
			]);

			Collateral::updateOrCreate([
				'borrower_id' => $this->borrower->id,
				'collateral_type' => $this->collateral_type,
				'source_id' => $collateralLandTitle->id,
				'source_type' => 'App\Models\CollateralLandTitle'
			]);
		}


		if ($this->collateral_type = 'Others')
		{
			$collateralLandTitle = CollateralLandTitle::updateOrCreate([
				'product_type' => $this->product_type,
				'value' => $this->value,
				'serial_number' => $this->serial_number,
				'model_name' => $this->model_name,
				'model_number' => $this->model_number,
				'manufactured_date' => $this->manufactured_date,
				'condition' => $this->condition,
				'description' => $this->description
			]);

			Collateral::updateOrCreate([
				'borrower_id' => $this->borrower->id,
				'collateral_type' => $this->collateral_type,
				'source_id' => $collateralLandTitle->id,
				'source_type' => 'App\Models\CollateralLandTitle'
			]);
		}
	}

    public function render()
    {
		$collateralTypes = CollateralTypeEnum::getValues();
		$conditions = Condition::getValues();
		$others = CollateralTypeEnum::OTHERS;

        return view('livewire.borrowers.collateral-form', compact('collateralTypes', 'conditions', 'others'));
    }
}
