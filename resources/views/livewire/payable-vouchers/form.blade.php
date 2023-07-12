<div>
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap d-flex justify-content-between align-items-center">
            <div class="card-title">
                <h3 class="card-label">
                    @if ($payableVoucherId)
                        Update
                    @else
                        Create
                    @endif
                    Payable Voucher
                </h3>
            </div>
        </div>

        <div class="card-body">
            <div class="col-md-12 d-flex justify-content-between align-items-center">
                <div class="col-md-4 d-flex flex-col">
                    <div class="mb-2">
                        <label class="block text-gray-700 text-sm font-bold mb-0">
                            Check Number:
                        </label>

                        <input wire:model.lazy="check_number" type="text" placeholder="Enter check number (OPTIONAL)"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                        @error('check_number')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                    <div class="mb-2">
                        <label class="block text-gray-700 text-sm font-bold mb-0">
                            Partner:
                        </label>

                        <div wire:ignore>
                            <select class="form-control" id="partner-select">
                            </select>
                        </div>

                        @error('partner_id')
                            <span class="text-danger">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                    <div class="mb-2">
                        <label class="block text-gray-700 text-sm font-bold mb-0">
                            Bank Name:
                        </label>

                        <input wire:model.lazy="bank_name" type="text" placeholder="Enter bank name"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                        @error('bank_name')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-4 d-flex flex-col">
                    <div class="mb-2">
                        <label class="block text-gray-700 text-sm font-bold mb-0">
                            Date:
                        </label>

                        <div wire:ignore class="input-group date">
                            <input id="voucher-date" type="text" class="form-control datepicker field" name="date"
                                readonly placeholder="Select date" />
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    <i class="la la-calendar-check-o"></i>
                                </span>
                            </div>
                        </div>

                        @error('date')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                    <div class="mb-2">
                        <label class="block text-gray-700 text-sm font-bold mb-0">
                            Reference:
                        </label>

                        <input wire:model.lazy="reference" type="text" placeholder="Enter reference"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                        @error('reference')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                    <div class="mb-2">
                        <label class="block text-gray-700 text-sm font-bold mb-0">
                            Particulars:
                        </label>

                        <input wire:model.lazy="particulars" type="text" placeholder="Enter particulars"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                        @error('particulars')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 overflow-x-auto">
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th class="whitespace-no-wrap">No</th>
                                    @if (env('ACCOUNTING'))
                                        <th class="whitespace-no-wrap">Account</th>
                                    @else
                                        <th class="whitespace-no-wrap">Account ID</th>
                                        <th class="whitespace-no-wrap">Account Name</th>
                                    @endif
                                    <th class="whitespace-no-wrap">Debit</th>
                                    <th class="whitespace-no-wrap">Credit</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @for ($inputNo = 0; $inputNo < $totalInput; $inputNo++)
                                    <tr class="item-row">
                                        <td class="align-middle">
                                            <span class="font-bold">
                                                {{ $inputNo + 1 }}
                                            </span>
                                        </td>
                                        @if (env('ACCOUNTING'))
                                            <td>
                                                <div wire:ignore>
                                                    <select wire:model="account.{{ $inputNo }}"
                                                        class="form-control coa-select coa-select-{{ $inputNo }}"
                                                        wire:key="coa-select-{{ $inputNo }}">
                                                    </select>
                                                </div>
                                                @error('account.' . $inputNo)
                                                    <span class="text-danger text-right">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </td>
                                        @else
                                            <td class="text-right">
                                                <input wire:model="account_id.{{ $inputNo }}" type="text"
                                                    class="form-control">
                                                @error('account_id.' . $inputNo)
                                                    <span class="text-danger">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </td>
                                            <td class="text-right">
                                                <input wire:model="account_name.{{ $inputNo }}" type="text"
                                                    class="form-control">
                                                @error('account_name.' . $inputNo)
                                                    <span class="text-danger">
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                            </td>
                                        @endif

                                        <td class="text-right">
                                            <input wire:model="debit.{{ $inputNo }}" type="text"
                                                class="form-control text-right">
                                            @error('debit.' . $inputNo)
                                                <span class="text-danger">
                                                    {{ $message }}
                                                </span>
                                            @enderror
                                        </td>

                                        <td class="text-right">
                                            <input wire:model="credit.{{ $inputNo }}" type="text"
                                                class="form-control text-right">
                                            @error('credit.' . $inputNo)
                                                <span class="text-danger">
                                                    {{ $message }}
                                                </span>
                                            @enderror
                                        </td>

                                        <td class="align-middle text-right">
                                            <button wire:click="removeInput({{ $inputNo }})"
                                                class="btn btn-icon btn-light btn-hover-danger remove-row btn-sm mx-1"
                                                title="Remove row">
                                                <span class="svg-icon svg-icon-danger svg-icon-sm">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                        height="24px" viewBox="0 0 24 24" version="1.1">
                                                        <g stroke="none" stroke-width="1" fill="none"
                                                            fill-rule="evenodd">
                                                            <rect x="0" y="0" width="24"
                                                                height="24" />
                                                            <path
                                                                d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z"
                                                                fill="#000000" fill-rule="nonzero" />
                                                            <path
                                                                d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z"
                                                                fill="#000000" opacity="0.3" />
                                                        </g>
                                                    </svg>
                                                </span>
                                            </button>
                                        </td>
                                    </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>
                    <div class="w-100 d-flex pl-4">
                        <button wire:click="addInput({{ $totalInput }})" class="btn btn-sm btn-light"
                            wire:loading.attr="disabled" wire:loading.target="addInput({{ $totalInput }})">
                            <div class="d-flex align-items-center">
                                <i class="la la-plus icon-nm"></i>
                                <div class="d-flex align-items-center">
                                    <span wire:loading wire:target="add" class="spinner-border spinner-border-sm mr-2"
                                        role="status" aria-hidden="true"></span>
                                    <span wire:loading wire:target="addInput({{ $totalInput }})">
                                        Adding...
                                    </span>
                                </div>
                                <span wire:loading.remove wire:target="addInput({{ $totalInput }})">
                                    Add Row
                                </span>
                            </div>
                        </button>
                    </div>
                    <div class="w-100 d-flex justify-content-end">
                        <div class="col-md-12 d-flex flex-col align-items-end">
                            <div class="col-md-6 mb-4 p-0">
                                <label for="exampleFormControlInput1"
                                    class="block text-left text-gray-700 text-sm font-bold mb-2">Remarks</label>
                                <textarea wire:model="remarks"
                                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                                    id="exampleFormControlInput1" placeholder="Enter remarks (OPTIONAL)"></textarea>
                                @error('remarks')
                                    <span class="text-red-500">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="text-right">
                                <button wire:click.prevent="create"
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                                    wire:loading.attr="disabled" wire:target="create">
                                    <div class="d-flex align-items-center">
                                        <span wire:loading wire:target="create"
                                            class="spinner-border spinner-border-sm mr-2" role="status"
                                            aria-hidden="true"></span>
                                        <span wire:loading wire:target="create">
                                            @if ($payableVoucherId)
                                                Updating...
                                            @else
                                                Creating...
                                            @endif
                                        </span>
                                    </div>
                                    <span wire:loading.remove wire:target="create">
                                        @if ($payableVoucherId)
                                            Update
                                        @else
                                            Create
                                        @endif
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        renderPartnersSelect();
        renderVoucherDatePicker();
        @this.initializeChartOfAccountSelect();

        window.livewire.on('newFieldAdded', (index) => {
            initializeSelect2(index);
        });

        window.addEventListener('reset-select', event => {
            const index = event.detail.inputIndex;
            const selectedAccountId = event.detail.selectedAccountId;
            const selectedAccountText = event.detail.selectedAccountText;
            renderChartOfAccountsSelect(index, selectedAccountId, selectedAccountText)
        })
    });

    function initializeSelect2(index) {
        renderChartOfAccountsSelect(index);
    }

    function renderVoucherDatePicker() {
        const arrows = {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        }
        $(function() {
            $('#voucher-date').datepicker({
                todayHighlight: true,
                orientation: "top left",
                templates: arrows
            });
        });

        if (@this.date) {
            $('#voucher-date').datepicker(
                'setUTCDate', new Date(@this.date)
            );
        }

        $('#voucher-date').on('change', function(e) {
            @this.set('date', e.target.value);
        });
    }

    function renderStartDatePicker() {
        var arrows;
        arrows = {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        }
        $(function() {
            $('.datepicker').datepicker({
                todayHighlight: true,
                orientation: "top left",
                templates: arrows,
                width: "150px"
            });
        });

        $('#start-date').on('change', function(e) {
            @this.set('start_date', e.target.value);
        });
    }

    function renderEndDatePicker() {
        var arrows;
        arrows = {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        }
        $(function() {
            $('.datepicker').datepicker({
                todayHighlight: true,
                orientation: "top left",
                templates: arrows,
                width: "150px"
            });
        });

        $('#end-date').on('change', function(e) {
            @this.set('end_date', e.target.value);
        });
    }

    function renderChartOfAccountsSelect(index, selectedAccountId = null, selectedAccountText = null) {
        $('.coa-select-' + index).html('').select2({
            placeholder: 'Select an account.',
            width: "100%",
            allowClear: true,
            ajax: {
                url: "{{ route('chartOfAccounts.childlessChartOfAccounts') }}",
                data: function(params) {
                    var query = {
                        source_type: @this.employeeCommission.source_type,
                        search: params.term,
                        page: params.page || 1,
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data.results,
                        pagination: {
                            more: data.hasMorePages,
                        },
                    };
                }
            },
        });

        $('.coa-select-' + index).on('change', function(e) {
            @this.set('account.' + index, e.target.value);
        });

        if (selectedAccountId) {
            const selectedOption = $("<option selected='selected'></option>")
                .val(selectedAccountId)
                .text(selectedAccountText);
            $('.coa-select-' + index).append(selectedOption).trigger('change');
        }
    }

    function renderPartnersSelect() {
        $('#partner-select').select2({
            placeholder: 'Select a partner.',
            width: "100%",
            allowClear: true,
            ajax: {
                url: "{{ route('manualJournals.partners') }}",
                data: function(params) {
                    var query = {
                        source_type: @this.employeeCommission.source_type,
                        search: params.term,
                        page: params.page || 1,
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data.results,
                        pagination: {
                            more: data.hasMorePages,
                        },
                    };
                }
            },
        });

        $('#partner-select').on('change', function(e) {
            const data = e.target.value;
            const partnerId = data.split(' ')[0];
            const partnerType = data.split(' ')[1];
            @this.set('partner_type', partnerType);
            @this.set('partner_id', partnerId);
        });

        if (@this.partner_id) {
            const selectedOption = $("<option selected='selected'></option>")
                .val(@this.partner_id + ' ' + "{{ class_basename($partner_type) }}")
                .text(@this.partner_name);
            $('#partner-select').append(selectedOption).trigger('change');
        }
    }
</script>
