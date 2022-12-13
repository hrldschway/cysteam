<?php

namespace App\Http\Livewire\LoanCollaterals;

use App\Enums\CollateralTypeEnum;
use App\Enums\Condition;
use App\Models\Collateral;
use App\Models\CollateralAtm;
use App\Models\CollateralLandTitle;
use App\Models\CollateralPdc;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class LoanCollateralForm extends ModalComponent
{
    use LivewireAlert;

    public $loanId;

    public Collateral $collateral;

    public $collateralLandTitle;

    public $collateralAtm;

    public $collateralPdc;

    public $collateralTypes, $conditions;

    protected function rules()
    {
        return [
            'collateral.id' => ['bail', 'nullable'],
            'collateral.collateral_type' => ['bail', 'required'],
            'collateral.product_name' => ['bail', 'required_if:collateral.collateral_type,' . CollateralTypeEnum::OTHERS],
            'collateral.value' => ['required_if:collateral.collateral_type,' . CollateralTypeEnum::OTHERS],
            'collateral.serial_number' => ['bail', 'required_if:collateral.collateral_type,' . CollateralTypeEnum::OTHERS],
            'collateral.model_name' => ['bail', 'required_if:collateral.collateral_type,' . CollateralTypeEnum::OTHERS],
            'collateral.model_number' => ['bail', 'required_if:collateral.collateral_type,' . CollateralTypeEnum::OTHERS],
            'collateral.manufactured_date' => ['bail', 'nullable', 'required_if:collateral.collateral_type,' . CollateralTypeEnum::OTHERS, 'date'],
            'collateral.condition' => ['bail', 'required_if:collateral.collateral_type,' . CollateralTypeEnum::OTHERS],
            'collateral.description' => ['bail', 'required_if:collateral.collateral_type,' . CollateralTypeEnum::OTHERS],

            'collateralLandTitle.owner' => ['bail', 'required_if:collateral.collateral_type,' . CollateralTypeEnum::LAND_TITLE],
            'collateralLandTitle.title_number' => ['bail', 'required_if:collateral.collateral_type,' . CollateralTypeEnum::LAND_TITLE, 'numeric'],
            'collateralLandTitle.lot_area' => ['bail', 'required_if:collateral.collateral_type,' . CollateralTypeEnum::LAND_TITLE],
            'collateralLandTitle.location' => ['bail', 'required_if:collateral.collateral_type,' . CollateralTypeEnum::LAND_TITLE],
            'collateralLandTitle.zonal_valuation' => ['bail', 'required_if:collateral.collateral_type,' . CollateralTypeEnum::LAND_TITLE],

            'collateralAtm.bank' => ['bail', 'required_if:collateral.collateral_type,' . CollateralTypeEnum::ATM],
            'collateralAtm.account_name' => ['bail', 'required_if:collateral.collateral_type,' . CollateralTypeEnum::ATM],
            'collateralAtm.account_number' => ['bail', 'required_if:collateral.collateral_type,' . CollateralTypeEnum::ATM, 'numeric'],
            'collateralAtm.account_type' => ['bail', 'required_if:collateral.collateral_type,' . CollateralTypeEnum::ATM],
            'collateralAtm.card_number' => ['bail', 'required_if:collateral.collateral_type,' . CollateralTypeEnum::ATM, 'numeric'],
            'collateralAtm.expiration_date' => ['bail', 'nullable', 'required_if:collateral.collateral_type,' . CollateralTypeEnum::ATM, 'date'],
            'collateralAtm.pin' => ['bail', 'required_if:collateral.collateral_type,' . CollateralTypeEnum::ATM],

            'collateralPdc.bank' => ['bail', 'required_if:collateral.collateral_type,' . CollateralTypeEnum::PDC],
            'collateralPdc.account_name' => ['bail', 'required_if:collateral.collateral_type,' . CollateralTypeEnum::PDC],
            'collateralPdc.account_number' => ['bail', 'required_if:collateral.collateral_type,' . CollateralTypeEnum::PDC, 'numeric'],
            'collateralPdc.check_number' => ['bail', 'required_if:collateral.collateral_type,' . CollateralTypeEnum::PDC, 'numeric'],
        ];
    }


    protected function messages()
    {
        return [
            'collateral.collateral_type.required' => 'Select a collateral type.',
            'collateral.product_name.required_if' => 'Provide the product name.',
            'collateral.value.required_if' => 'Provide the value.',
            'collateral.value.numeric' => 'A value must be numeric.',
            'collateral.serial_number.required_if' => 'Provide the serial number.',
            'collateral.model_name.required_if' => 'Provide the model name.',
            'collateral.model_number.required_if' => 'Provide the model number.',
            'collateral.manufactured_date.required_if' => 'Provide the manufacture date.',
            'collateral.manufactured_date.date' => 'Provide a valid date.',
            'collateral.condition.required_if' => 'Provide the condition.',
            'collateral.description.required_if' => 'Provide the description.',

            'collateralLandTitle.owner.required_if' => 'Provide the owner.',
            'collateralLandTitle.title_number.required_if' => 'Provide the title number.',
            'collateralLandTitle.title_number.numeric' => 'Provide a valid title number.',
            'collateralLandTitle.lot_area.required_if' => 'Provide the lot area.',
            'collateralLandTitle.location.required_if' => 'Provide the location.',
            'collateralLandTitle.zonal_valuation.required_if' => 'Provide the zonal valuation.',

            'collateralAtm.bank.required_if' => 'Provide the bank.',
            'collateralAtm.account_name.required_if' => 'Provide the account name.',
            'collateralAtm.account_number.required_if' => 'Provide the account number.',
            'collateralAtm.account_number.numeric' => 'The account number must be numeric.',
            'collateralAtm.account_type.required_if' => 'Provide the account type.',
            'collateralAtm.card_number.required_if' => 'Provide the card number.',
            'collateralAtm.card_number.numeric' => 'The card number must be numeric.',
            'collateralAtm.expiration_date.required_if' => 'Provide the expiration date.',
            'collateralAtm.expiration_date.date' => 'Provide a valid date.',
            'collateralAtm.pin.required_if' => 'Provide the PIN.',

            'collateralPdc.bank.required_if' => 'Provide the bank.',
            'collateralPdc.account_name.required_if' => 'Provide the account name.',
            'collateralPdc.account_number.required_if' => 'Provide the account number.',
            'collateralPdc.account_number.numeric' => 'The account number must be numeric.',
            'collateralPdc.check_number.required_if' => 'Provide the check number.',
            'collateralPdc.check_number.numeric' => 'The check number must be numeric.',
        ];
    }

    public function updatedCollateralCollateralType()
    {
        $this->dispatchBrowserEvent('render-datepicker');
    }

    public function saveCollateral()
    {
        $this->validate();

        $statusMessage = 'Collateral has been created.';
        if ($this->collateral->id) {
            $statusMessage = 'Collateral has been updated.';
        }

        switch ($this->collateral->collateral_type) {
            case CollateralTypeEnum::ATM:
                $this->collateralAtm['expiration_date'] = Carbon::parse($this->collateralAtm['expiration_date'])->format('Y-m-d');
                $sourceCollateral = new CollateralAtm($this->collateralAtm);
                if (Arr::get($this->collateralAtm, 'id')) {
                    $sourceCollateral = $this->collateral->source;
                    $sourceCollateral->fill($this->collateralAtm);
                }
                $sourceCollateral->save();
                break;
            case CollateralTypeEnum::LAND_TITLE:
                $sourceCollateral = new CollateralLandTitle($this->collateralLandTitle);
                if (Arr::get($this->collateralLandTitle, 'id')) {
                    $sourceCollateral = $this->collateral->source;
                    $sourceCollateral->fill($this->collateralLandTitle);
                }
                $sourceCollateral->save();
                break;
            case CollateralTypeEnum::PDC:
                $sourceCollateral = new CollateralPdc($this->collateralPdc);
                if (Arr::get($this->collateralPdc, 'id')) {
                    $sourceCollateral = $this->collateral->source;
                    $sourceCollateral->fill($this->collateralPdc);
                }
                $sourceCollateral->save();
                break;
            case CollateralTypeEnum::OTHERS:
                $sourceCollateral = $this->collateral;
                break;
        }

        if (get_class($sourceCollateral) !== Collateral::class) {
            $this->collateral->source_id = $sourceCollateral->id;
            $this->collateral->source_type = get_class($sourceCollateral);
        }
        $this->collateral->loan_id = $this->loanId;
        $this->collateral->manufactured_date = $this->collateral->manufactured_date
            ? Carbon::parse($this->collateral->manufactured_date)->format('Y-m-d') : null;
        $this->collateral->save();

        $this->closeModal();
        $this->emitTo('loan-collaterals.loan-collateral-index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function mount($loanId, $collateralId = null)
    {
        $this->loanId = $loanId;
        $this->collateralTypes = CollateralTypeEnum::getValues();
        $this->collateral = Collateral::findOrNew($collateralId);
        $this->collateral->manufactured_date = $this->collateral->manufactured_date
            ? Carbon::parse($this->collateral->manufactured_date)->format('m/d/Y') : null;
        $this->collateral->value = number_format($this->collateral->value, 2, '.', '');
        $this->conditions = array_diff(Condition::getValues(), [$this->collateral->condition]);

        switch ($this->collateral->collateral_type) {
            case CollateralTypeEnum::ATM:
                $this->collateralAtm = collect($this->collateral->source)->toArray();
                $this->collateralAtm['expiration_date'] = Carbon::parse(Arr::get($this->collateralAtm, 'expiration_date'))->format('m/d/Y');
                break;
            case CollateralTypeEnum::LAND_TITLE:
                $this->collateralLandTitle = collect($this->collateral->source)->toArray();
                break;
            case CollateralTypeEnum::PDC:
                $this->collateralPdc = collect($this->collateral->source)->toArray();
                break;
        }
    }

    public function render()
    {
        return view('livewire.loan-collaterals.loan-collateral-form');
    }
}
