<div>
    <div class="col-md 12 d-flex justify-content-between px-0 mb-3">
        <div>
            @if (
                    $startDateRange != null ||
                    $endDateRange != null ||
                    $beginningBalance != 0 ||
                    $projectedSales != 0 ||
                    $projectedExpenses != 0 ||
                    $hasCarts != true || 
                    $hasAccountReceivables != true ||
                    $hasCollectionTransactions != true ||
                    $hasAdvanceCashInProjections != true ||
                    $hasExpenses != true ||
                    $hasPurchaseOrders != true ||
                    $hasBadOrders != true ||
                    $hasSalesReturns != true ||
                    $hasInventoryWithdrawals != true || 
                    $hasPayables != true ||
                    $hasDisbursements != true ||
                    $hasReleasedLoans != true ||
                    $hasForReleaseLoans != true ||
                    $hasAdvanceCashOutProjections != true ||
                    $hasProjectedSalesDepletedInventory != false ||
                    $daysForProjectedSales != 1 ||
                    $hasProjectedInventoryWithdrawalCreditMemo != true ||
                    $hasProjectedInventoryWithdrawal != true ||
                    $hasInventory != true || 
                    $hasProjectedInventoryPurchases != true
                )
                <div class="d-flex align-items-center">
                    <input wire:model="description" type="text" class="form-control mr-3" placeholder="Enter description">
                    <div class="d-flex align-items-center">
                        <span class="text-dark-50 whitespace-no-wrap text-sm line-height-md mr-2">Save this cashflow <br/> template settings?&nbsp;</span>
                        <button wire:click="save" wire:target="save" wire:loading.attr="disabled" class="btn btn-sm btn-primary mr-2">
                            <div class="d-flex align-items-center">
                                <span wire:loading wire:target="save" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                                <span wire:loading wire:target="save">Saving...</span>
                            </div>
                            <span wire:loading.remove wire:target="save">Save</span>
                        </button>
                        @if($selectedCashflowTemplate != 'Default')
                            <button wire:click="$emit('openModal', 'accounting.cash-flow.templates.duplicate-form', {{ json_encode(['cashflowTemplateId' => $selectedCashflowTemplate]) }})" class="btn btn-sm btn-primary">
                                Duplicate
                            </button>
                        @endif
                    </div>
                </div>
            @endif
        </div>


        <div wire:ignore>
            <div class="input-group d-flex flex-nowrap">
                <select wire:model.lazy="selectedCashflowTemplate" id="cashflow-select"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                </select>
                <div class="input-group-append">
                    <span class="input-group-text" type="submit">Cashflow Template
                        <i class="la la-filter"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12 d-flex px-0">
        <div class="col-md-3 pl-0 pr-0">
            <div class="card card-custom">
                <div class="card-body">
                    <div class="mb-3">
                        <label for="exampleFormControlInput1"
                            class="block text-gray-700 text-sm font-bold mb-1">Cash Flow Daterange</label>
                            
                        <div wire:ignore>
                            <div class="form-control d-flex justify-content-center align-items-center">
                                <a class="btn btn-sm font-weight-bold mr-2" id="kt_dashboard_daterangepicker" data-toggle="tooltip"
                                    title="Select daterange" data-placement="left">
                                    <span class="text-muted font-size-base font-weight-bold mr-2"
                                        id="kt_dashboard_daterangepicker_title">Custom Date</span>
                                    <span class="text-primary font-size-base font-weight-bolder" id="kt_dashboard_daterangepicker_date">
                                        @if(request()->start)
                                            {{ date('M j', strtotime(request()->start)) . ' - ' }}
                                        @endif
                                        
                                        @if(request()->end)
                                            {{ date('M j', strtotime(request()->end)) }}
                                        @endif
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="block text-gray-700 text-sm font-bold mb-1">
                            Beginning Balance
                        </label>

                        <input wire:model.lazy="beginningBalance" type="number" placeholder="Enter beginning balance"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight text-right focus:outline-none text-md">
                    </div>
                    <div class="mb-3">
                        <label class="block text-gray-700 text-sm font-bold mb-1">
                            Projected Sales
                        </label>
                        
                        <input wire:model.lazy="projectedSales" type="number" placeholder="Enter projected sales"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight text-right focus:outline-none text-md">
                        
                        <div class="d-flex align-items-center mt-2">
                            <label class="checkbox checkbox-square checkbox-sm">
                                <input wire:model="hasAdvanceCashInProjections" type="checkbox" name="Checkboxes13_1">
                                <span class="mr-2"></span></label>

                            <span wire:click="$emit('openModal', 'accounting.cash-flow.advance-projections.index', {{ json_encode(['type' => App\Enums\CashflowType::CASH_IN, 'cashflowTemplateId' => $selectedCashflowTemplate, 'start' => $startDateRange, 'end' => $endDateRange]) }})" class="text-muted text-hover-primary cursor-pointer text-sm">
                                Advance Cash In Projection
                            </span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="block text-gray-700 text-sm font-bold mb-1">
                            Projected Expenses
                        </label>
                        
                        <input wire:model.lazy="projectedExpenses" type="number" placeholder="Enter projected sales"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight text-right focus:outline-none text-md">
                        
                        <div class="d-flex align-items-center mt-2">
                            <label class="checkbox checkbox-square checkbox-sm">
                                <input wire:model="hasAdvanceCashOutProjections" type="checkbox" name="Checkboxes13_1">
                                <span class="mr-2"></span></label>

                            <span wire:click="$emit('openModal', 'accounting.cash-flow.advance-projections.index', {{ json_encode(['type' => App\Enums\CashflowType::CASH_OUT, 'cashflowTemplateId' => $selectedCashflowTemplate, 'start' => $startDateRange, 'end' => $endDateRange]) }})" class="text-muted text-hover-primary cursor-pointer text-sm">
                                Advance Cash Out Projection
                            </span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="block text-gray-700 text-sm font-bold mb-1">
                            Days for projected sales
                        </label>

                        <input wire:model.lazy="daysForProjectedSales" type="number" placeholder="Enter number of days"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight text-right focus:outline-none text-md">
                    </div>

                    <div class="d-flex flex-col mb-3">
                        <span class="text-md text-dark-75 font-weight-bolder mb-2">Cash In</span>
                        <div class="d-flex flex-col pl-3">
                            @if(!config('modules.lending'))
                                <div class="d-flex mb-2">
                                    <label class="checkbox checkbox-square">
                                        <input wire:model="hasCarts" type="checkbox" name="Checkboxes13_1">
                                        <span class="mr-2"></span>Cash Sales</label>
                                </div>
                            @endif
                            <div class="d-flex mb-2">
                                <label class="checkbox checkbox-square">
                                    <input wire:model="hasAccountReceivables" type="checkbox" name="Checkboxes13_1">
                                    <span class="mr-2"></span>Account Receivables</label>
                            </div>
                            <div class="d-flex mb-2">
                                <label class="checkbox checkbox-square">
                                    <input wire:model="hasCollectionTransactions" type="checkbox" name="Checkboxes13_1">
                                    <span class="mr-2"></span>Collection Transactions</label>
                            </div>
                            <div class="d-flex mb-2">
                                <label class="checkbox checkbox-square">
                                    <input wire:model="hasProjectedInventoryWithdrawalCreditMemo" type="checkbox" name="Checkboxes13_1">
                                    <span class="mr-2"></span>Credit Memo</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-col mb-5">
                        <span class="text-md text-dark-75 font-weight-bolder mb-2">Cash Out</span>
                        <div class="d-flex flex-col pl-3">
                            <div class="d-flex mb-2">
                                <label class="checkbox checkbox-square">
                                    <input wire:model="hasExpenses" type="checkbox" name="Checkboxes13_1">
                                    <span class="mr-2"></span>Expenses</label>
                            </div>
                            <div class="d-flex mb-2">
                                <label class="checkbox checkbox-square">
                                    <input wire:model="hasPurchaseOrders" type="checkbox" name="Checkboxes13_1">
                                    <span class="mr-2"></span>Purchase Orders</label>
                            </div>
                            @if(!config('modules.lending'))
                                <div class="d-flex mb-2">
                                    <label class="checkbox checkbox-square">
                                        <input wire:model="hasBadOrders" type="checkbox" name="Checkboxes13_1">
                                        <span class="mr-2"></span>Bad Orders</label>
                                </div>
                                <div class="d-flex mb-2">
                                    <label class="checkbox checkbox-square">
                                        <input wire:model="hasSalesReturns" type="checkbox" name="Checkboxes13_1">
                                        <span class="mr-2"></span>Sales Returns</label>
                                </div>
                            @endif
                            <div class="d-flex mb-2">
                                <label class="checkbox checkbox-square">
                                    <input wire:model="hasInventoryWithdrawals" type="checkbox" name="Checkboxes13_1">
                                    <span class="mr-2"></span>Inventory Withdrawals</label>
                            </div>
                            <div class="d-flex mb-2">
                                <label class="checkbox checkbox-square">
                                    <input wire:model="hasPayables" type="checkbox" name="Checkboxes13_1">
                                    <span class="mr-2"></span>Payables</label>
                            </div>
                            <div class="d-flex mb-2">
                                <label class="checkbox checkbox-square">
                                    <input wire:model="hasDisbursements" type="checkbox" name="Checkboxes13_1">
                                    <span class="mr-2"></span>Disbursements</label>
                            </div>
                            @if(config('modules.lending'))
                                <div class="d-flex mb-2">
                                    <label class="checkbox checkbox-square">
                                        <input wire:model="hasReleasedLoans" type="checkbox" name="Checkboxes13_1">
                                        <span class="mr-2"></span>Released Loans</label>
                                </div>
                                <div class="d-flex mb-2">
                                    <label class="checkbox checkbox-square">
                                        <input wire:model="hasForReleaseLoans" type="checkbox" name="Checkboxes13_1">
                                        <span class="mr-2"></span>For Release Loans</label>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="d-flex flex-col mb-3">
                        <span class="text-md text-dark-75 font-weight-bolder mb-2">Inventory</span>
                        <div class="d-flex flex-col pl-3">
                            <div class="d-flex mb-2">
                                <label class="checkbox checkbox-square">
                                        <input wire:model="hasInventory" type="checkbox" name="Checkboxes13_1">
                                    <span class="mr-2"></span>Inventories</label>
                            </div>

                            @if($projectedSales > 0)
                                <div class="d-flex mb-2">
                                    <label class="checkbox checkbox-square">
                                            <input wire:model="hasProjectedSalesDepletedInventory" type="checkbox" name="Checkboxes13_1">
                                        <span class="mr-2"></span>Depleted Inventory</label>
                                </div>
                            @else
                                <div class="d-flex mb-2">
                                    <label wire:click="validationMessage" class="checkbox checkbox-square">
                                        <span class="mr-2"></span>Depleted Inventory</label>
                                </div>
                            @endif
                            <div class="d-flex align-items-center mb-2">
                                <label class="checkbox checkbox-square">
                                    <input wire:model="hasProjectedInventoryPurchases" type="checkbox" name="Checkboxes13_1">
                                    <span class="mr-2"></span>
                                </label>
                                <span wire:click="$emit('openModal', 'accounting.cash-flow.purchase-inventory-projections.index', {{ json_encode(['cashflowTemplateId' => $selectedCashflowTemplate, 'start' => $startDateRange, 'end' => $endDateRange]) }})" class="text-hover-primary cursor-pointer line-height-md">
                                    Projected Inventory Purchases
                                </span>
                            </div>
                            <div class="d-flex align-items-center">
                                <label class="checkbox checkbox-square">
                                        <input wire:model="hasProjectedInventoryWithdrawal" type="checkbox" name="Checkboxes13_1">
                                    <span class="mr-2"></span>
                                </label>
                                <span wire:click="$emit('openModal', 'accounting.cash-flow.projected-inventory-withdrawals.index', {{ json_encode(['cashflowTemplateId' => $selectedCashflowTemplate, 'start' => $startDateRange, 'end' => $endDateRange]) }})" class="text-hover-primary cursor-pointer line-height-md">
                                    Projected Inventory Withdrawals
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-9 pr-0 pl-4">
            <div wire:loading class="col-md-12 mt-8">
                <div class="w-100 d-flex justify-content-center align-items-center">
                    <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                    <span class="text-dark-75 text-xl">Loading...</span>
                </div>
            </div>
            <div wire:loading.remove class="col-md-12 px-0 cash-flow-container">
                @foreach ($dates as $key => $value)
                    <div wire:click="$emit('openModal', 'accounting.cash-flow.details', {{ json_encode(['date' => $key, 'cashflowTemplateId' => $selectedCashflowTemplate]) }})" class="cash-flow-card @if ($value['balance'] < 0) border-red @elseif ($value['balance'] == 0) border-orange @else border-green @endif">
                        <span class="cash-flow-card-title @if ($value['balance'] < 0) bg-red @elseif ($value['balance'] == 0) bg-orange @else bg-green @endif">
                            {{ date('F j, Y', strtotime($key)) }}
                        </span>
                        <div class="d-flex flex-col" style="padding: 10px">
                            <div class="d-flex align-items-center">
                                <span class="text-sm text-muted font-weight-bold mr-2">Inventory:</span>
                                <span class="text-sm text-dark-75">@money($value['inventory'], 'PHP')</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="text-sm text-muted font-weight-bold line-height-sm mr-2">NKA Withdrawal:</span>
                                <span class="text-sm text-dark-75">@money($value['inventory_withdrawal'], 'PHP')</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="text-sm text-muted font-weight-bold line-height-sm mr-2">NKA Receivables:</span>
                                <span class="text-sm text-dark-75">@money($value['inventory_withdrawal_receivables'], 'PHP')</span>
                            </div>
                            
                            <div class="d-flex align-items-center">
                                <span class="text-sm text-muted font-weight-bold mr-2">Cash In:</span>
                                <span class="text-sm text-dark-75">@money($value['in'], 'PHP')</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="text-sm text-muted font-weight-bold mr-2">Cash Out:</span>
                                <span class="text-sm text-dark-75">@money($value['out'], 'PHP')</span>
                            </div>
                            
                            <div class="d-flex align-items-center">
                                <span class="text-sm text-muted font-weight-bold mr-2">Balance:</span>
                                <span class="text-sm font-weight-bolder @if ($value['balance'] < 0) text-danger @elseif ($value['balance'] == 0) text-warning @else text-success @endif">
                                    @money($value['balance'], 'PHP')
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<style>
    .cash-flow-container {
        display: flex;
        flex-wrap: wrap;
        margin-left: 5px;
    }

    .cash-flow-card {
        width: 23.65%;
        cursor: pointer;
        margin-right: 5px;
        margin-left: 5px;
        margin-bottom: 10px;
        border-radius: 5px;
        background-color: #fff;
        display: flex;
        flex-direction: column;
        box-shadow: rgba(0, 0, 0, 0.1) 0px 0px 5px 0px, rgba(0, 0, 0, 0.1) 0px 0px 1px 0px;
    }

    .border-green {
        border-bottom: 5px solid #0E9F6E !important;
    }
    .bg-green {
        background-color: #0E9F6E !important;
    }

    .border-red {
        border-bottom: 5px solid #F05252 !important;
    }
    .bg-red {
        background-color: #F05252 !important;
    }

    .border-orange {
        border-bottom: 5px solid #FFA800 !important;
    }
    .bg-orange {
        background-color: #FFA800 !important;
    }

    .cash-flow-card-title {
        top: 0;
        left: 0;
        right: 0;
        padding: 7px;
        font-size: 12px;
        color: #fff;
        text-align: center;
        font-weight: 600;
        text-transform: uppercase;
        border-top-left-radius: 5px; 
        border-top-right-radius: 5px;
        box-shadow: rgba(0, 0, 0, 0.1) 0px 4px 6px -1px, rgba(0, 0, 0, 0.06) 0px 2px 4px -1px;
    }

    input[type="number"]::-webkit-inner-spin-button,
    input[type="number"]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        appearance: none;
        margin: 0; /* Optional, if you want to adjust spacing */
    }

    /* For Firefox */
    input[type="number"] {
        -moz-appearance: textfield;
    }

</style>

<script>
    $(document).ready(function() {
        renderCashflowTemplatesSelect();
        renderStartDatepicker();
        renderEndDatepicker();

        function renderCashflowTemplatesSelect()
        {
            $('#cashflow-select').select2({
                placeholder: 'Select cashflow template.',
                width: '220px',
                ajax: {
                    url: "{{ route('cashFlows.cashflowTemplates') }}",
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function (data) {
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });

            $('#cashflow-select').on('change', function(e) {
                @this.set('selectedCashflowTemplate', e.target.value);
            });
        }

        function renderStartDatepicker() {
            var arrows;
            arrows = {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>'
            }
            $(function() {
                $('.datepicker').datepicker({
                    todayHighlight: true,
                    orientation: "top right",
                    templates: arrows,
                    width: "150px"
                });
            });

            $('#start-datepicker').on('change', function(e) {
                @this.set('assetMaintenance.start_date', e.target.value);
            });
        }

        function renderEndDatepicker() {
            var arrows;
            arrows = {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>'
            }
            $(function() {
                $('.datepicker').datepicker({
                    todayHighlight: true,
                    orientation: "top right",
                    templates: arrows,
                    width: "150px"
                });
            });

            $('#end-datepicker').on('change', function(e) {
                @this.set('assetMaintenance.end_date', e.target.value);
            });
        }

        $(function () {
            var start = moment("{{ request()->start ?? now() }}");
            var end = moment("{{ request()->end ?? now() }}");
            var startDate = "";
            var endDate = "";

            function cb(start, end, label) {
                var title = '';
                var range = '';

                if ((end - start) < 100 || label == 'Today') {
                    title = 'Today:';
                    range = start.format('MMM D');
                } else {
                    range = start.format('MMM D') + ' - ' + end.format('MMM D');
                }

                $('#kt_dashboard_daterangepicker_date').html(range);
                $('#kt_dashboard_daterangepicker_title').html(title);
            }

            $('#kt_dashboard_daterangepicker').daterangepicker({
                startDate: start,
                endDate: end,
                opens: 'left',
                buttonClasses: ['btn btn-default'],
                applyClass: 'btn-small btn-primary',
                cancelClass: 'btn-small',
                format: 'YYYY-MM-DD',
                separator: ' to ',
                locale: {
                    applyLabel: 'Submit',
                    fromLabel: 'From',
                    toLabel: 'To',
                    customRangeLabel: 'Custom Range',
                    monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August',
                        'September', 'October', 'November', 'December'
                    ],
                    firstDay: 1
                }
            },

            function (start, end, label) {
                console.log("Callback has been called!");
                startDate = start;
                endDate = end;

                cb(start, end, '');

            });

            $(document).on('click', '.daterangepicker .applyBtn', function (e) {
                @this.set('startDateRange', startDate.format('YYYY-MM-DD'));
                @this.set('endDateRange', endDate.format('YYYY-MM-DD'));

                if (!startDate) {
                    @this.set('endDateRange', start.format('YYYY-MM-DD'));
                }
            });

        })
    });
</script>
