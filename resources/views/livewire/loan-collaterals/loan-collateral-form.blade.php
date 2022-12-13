<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                @if ($collateral->id)
                    Edit
                @else
                    Add
                @endif Collateral
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Collateral Type
            </label>

            @if ($collateral->id)
                <span id="collateral-type" class="form-control">
                    {{ $collateral->collateral_type }}
                </span>
            @else
                <div wire:ignore>
                    <select id="collateral-type" class="form-control">
                        @foreach ($collateralTypes as $collateralType)
                            <option value=""></option>
                            <option value="{{ $collateralType }}">
                                {{ ucwords($collateralType) }}
                            </option>
                        @endforeach
                    </select>

                    @error('collateral.collateral_type')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>
            @endif
        </div>

        @switch($collateral->collateral_type)
            @case(App\Enums\CollateralTypeEnum::OTHERS)
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Product Name:
                    </label>

                    <input wire:model.lazy="collateral.product_name" type="input" autofocus
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    @error('collateral.product_name')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Value:
                    </label>

                    <input wire:model.lazy="collateral.value" type="input"
                        class="text-right appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    @error('collateral.value')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Serial Number:
                    </label>

                    <input wire:model.lazy="collateral.serial_number" type="input"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    @error('collateral.serial_number')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Model Name:
                    </label>

                    <input wire:model.lazy="collateral.model_name" type="input"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    @error('collateral.model_name')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Model Number:
                    </label>

                    <input wire:model.lazy="collateral.model_number" type="input"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    @error('collateral.model_number')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Manufactured Date:
                    </label>

                    <div class="input-group date">
                        <input id="collateral-manufactured-date" wire:model="collateral.manufactured_date" type="text"
                            class="form-control datepicker" name="collateral.manufactured_date" readonly
                            placeholder="Select date" />
                        <div class="input-group-append">
                            <span class="input-group-text">
                                <i class="la la-calendar-check-o"></i>
                            </span>
                        </div>
                    </div>

                    @error('collateral.manufactured_date')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Condition:
                    </label>

                    <div wire:ignore>
                        <select id="collateral-condition" class="form-control">
                            <option value=""></option>
                            @foreach ($conditions as $condition)
                                <option value="{{ $condition }}">
                                    {{ ucwords($condition) }}
                                </option>
                            @endforeach
                        </select>

                        @error('collateral.condition')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Description:
                    </label>

                    <textarea wire:model.lazy="collateral.description" placeholder="Enter description." class="form-control" rows="3"></textarea>

                    @error('collateral.description')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>
            @break

            @case(App\Enums\CollateralTypeEnum::ATM)
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Bank:
                    </label>

                    <input wire:model.lazy="collateralAtm.bank" type="input" autofocus
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    @error('collateralAtm.bank')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Account Name:
                    </label>

                    <input wire:model.lazy="collateralAtm.account_name" type="input"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    @error('collateralAtm.account_name')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Account Number:
                    </label>

                    <input wire:model.lazy="collateralAtm.account_number" type="input"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    @error('collateralAtm.account_number')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Account Type:
                    </label>

                    <input wire:model.lazy="collateralAtm.account_type" type="input"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    @error('collateralAtm.account_type')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Card Number:
                    </label>

                    <input wire:model.lazy="collateralAtm.card_number" type="input"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    @error('collateralAtm.card_number')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Expiration Date:
                    </label>

                    <div class="input-group date">
                        <input wire:model="collateralAtm.expiration_date" id="collateral-atm-expiration-date" type="text"
                            class="form-control datepicker" name="collateralAtm.expiration_date" readonly
                            placeholder="Select date" />
                        <div class="input-group-append">
                            <span class="input-group-text">
                                <i class="la la-calendar-check-o"></i>
                            </span>
                        </div>

                        @error('collateralAtm.expiration_date')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        PIN:
                    </label>

                    <input wire:model.lazy="collateralAtm.pin" type="input"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    @error('collateralAtm.pin')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>


                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Value:
                    </label>

                    <input wire:model.lazy="collateral.value" type="input"
                        class="text-right appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    @error('collateral.value')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>
            @break

            @case(App\Enums\CollateralTypeEnum::PDC)
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Bank:
                    </label>

                    <input wire:model.lazy="collateralPdc.bank" type="input"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    @error('collateralPdc.bank')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Account Name:
                    </label>

                    <input wire:model.lazy="collateralPdc.account_name" type="input"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    @error('collateralPdc.account_name')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Account Number:
                    </label>

                    <input wire:model.lazy="collateralPdc.account_number" type="input"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    @error('collateralPdc.account_number')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Check Number:
                    </label>

                    <input wire:model.lazy="collateralPdc.check_number" type="input"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    @error('collateralPdc.check_number')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Value:
                    </label>

                    <input wire:model.lazy="collateral.value" type="input"
                        class="text-right appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    @error('collateral.value')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>
            @break

            @case(App\Enums\CollateralTypeEnum::LAND_TITLE)
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Owner:
                    </label>

                    <input wire:model.lazy="collateralLandTitle.owner" type="input"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    @error('collateralLandTitle.owner')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Title Number:
                    </label>

                    <input wire:model.lazy="collateralLandTitle.title_number" type="input"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    @error('collateralLandTitle.title_number')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Lot Area:
                    </label>

                    <input wire:model.lazy="collateralLandTitle.lot_area" type="input"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    @error('collateralLandTitle.lot_area')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Location:
                    </label>

                    <textarea wire:model.lazy="collateralLandTitle.location" class="form-control" rows="3"></textarea>

                    @error('collateralLandTitle.location')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Zonal Valuation:
                    </label>

                    <input wire:model.lazy="collateralLandTitle.zonal_valuation" type="input"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    @error('collateralLandTitle.zonal_valuation')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">
                        Value:
                    </label>

                    <input wire:model.lazy="collateral.value" type="input"
                        class="text-right appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    @error('collateral.value')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>
            @break

        @endswitch

        <div class="bg-white-50 flex justify-end">
            <span class="flex w-full rounded-md mt-0 w-auto">
                <button wire:click="$emit('closeModal')" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>

            <span class="flex w-full rounded-md ml-3 w-auto">
                <button wire:click.prevent="saveCollateral" wire:loading.attr="disabled" type="button"
                    class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Save
                </button>
            </span>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        renderCollateralTypeSelect();
        renderConditionSelect();
        renderDatePicker();

        window.addEventListener('render-datepicker', event => {
            renderConditionSelect();
            renderDatePicker();
        });
    });

    function renderCollateralTypeSelect() {
        $('#collateral-type').select2({
            placeholder: 'Select a collateral type.',
            width: "100%",
            disabled: @this.collateral.id ? true : false,
        });

        let selected = $("<option selected='selected'></option>")
            .val(@this.collateral.collateral_type)
            .text("{{ Str::upper($collateral->collateral_type) }}");
        $("#collateral-type").append(selected).trigger('change');

        $('#collateral-type').on('change', function(e) {
            @this.set('collateral.collateral_type', e.target.value);
        });
    }

    function renderConditionSelect() {
        $('#collateral-condition').select2({
            placeholder: 'Select a condition.',
            width: "100%"
        });

        let selected = $("<option selected='selected'></option>")
            .val(@this.collateral.condition)
            .text("{{ Str::upper($collateral->condition) }}");
        $("#collateral-condition").prepend(selected).trigger('change');

        $('#collateral-condition').on('change', function(e) {
            @this.set('collateral.condition', e.target.value);
        });
    }

    function renderDatePicker() {
        var arrows;
        arrows = {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        }
        $(function() {
            $('.datepicker').datepicker({
                todayHighlight: true,
                orientation: "top left",
                templates: arrows
            });
        });

        $('#collateral-manufactured-date').on('change', function(e) {
            @this.set('collateral.manufactured_date', e.target.value);
        });

        $('#collateral-atm-expiration-date').on('change', function(e) {
            @this.set('collateralAtm.expiration_date', e.target.value);
        });
    }
</script>
