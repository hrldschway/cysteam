<div>
    @if(config('modules.nfo_module'))
        {{-- @php $count = 0; @endphp --}}
        <div class="w-100 d-flex justify-content-between flex-wrap mb-4">
            @foreach ($nfoTypes as $nfoType)
                @php
                    $selectedNFOState = $nfoStats
                        ->filter(function ($nfoStat) use ($nfoType) {
                            return $nfoStat->nfo_state === $nfoType;
                        })
                        ->first();
                @endphp
                <div class="d-flex justify-content-center" style="width: 19%">
                    <div wire:click="filterNFOStats('{{ $nfoType }}')" class="card card-custom w-100 mb-4 cursor-pointer bg-hover-secondary">
                        <div class="card-body p-5">
                            <div class="w-100 d-flex flex-col">
                                <span class="text-md">
                                    {{ $selectedNFOState->nfo_state }}
                                </span>
                                <span class="badge badge-secondary d-flex align-self-end">
                                    {{ number_format($selectedNFOState->count) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <div class="card card-custom">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Receipts
                </h3>
            </div>
            <div class="card-toolbar">
                <div wire:ignore>
                    <div class="input-group border border-muted rounded">
                        <a class="btn bg-white font-weight-bold form-control" id="kt_dashboard_daterangepicker" data-toggle="tooltip" title="Select daterange" data-placement="left">
                            <span class="text-muted text-nowrap font-size-base font-weight-bold mr-2" id="kt_dashboard_daterangepicker_title">
                                Select Date Range
                            </span>
    
                            <span class="text-primary font-size-base font-weight-bolder" id="kt_dashboard_daterangepicker_date">
                                @if(request()->start)
                                    {{ date('M j', strtotime(request()->start)) . ' - ' }}
                                @endif
                                @if(request()->end)
                                    {{ date('M j', strtotime(request()->end)) }}
                                @endif
                            </span>
                        </a>
                        <div class="input-group-append">
                            <button class="btn btn-sm btn-secondary" type="submit">Filter By Date</button>
                        </div>
                    </div>
                </div>
                <a class="btn btn-sm btn-primary ml-3 float-right"
                    href="{{ route('reports.export', [
                        'start' => $startDateRange,
                        'end' => $endDateRange,
                        'receipt_type' => $selectedReceiptNumber,
                        'account_type' => $selectedAccountType,
                        'mode_of_payment' => $selectedModeOfPayment,
                    ]) }}" target="_blank">
                    <i class="icon-md la la-download"></i> Export
                </a>
            </div>
        </div>

        <div class="w-100 d-flex justify-content-between align-items-center py-5 px-5">
            @if (config('modules.nfo_module'))
                <div class="row">
                    <div class="col-md-6 mb-5" wire:ignore>
                        <div class="input-group">
                            <select wire:model="selectedAccountType" name="selectedAccountType" id="selectedAccountType"
                                class="form-control searchable-select">
                                <option value="All">
                                    All
                                </option>
                                <option value="keyAccount">
                                    Key Account
                                </option>
                                <option value="localAccount">
                                    Local Account
                                </option>
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    Customer Type
                                    <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-5" wire:ignore>
                        <div class="input-group">
                            <select wire:model="selectedReceiptNumber" name="filterReceiptNumber" id="filterReceiptNumber"
                                class="form-control searchable-select">
                                <option value="All">
                                    All
                                </option>
                                <option value="si_number">
                                    SI Number
                                </option>
                                <option value="dr_number">
                                    DR Number
                                </option>
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    SI/DR Number
                                    <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6" wire:ignore>
                        <div class="input-group">
                            <select wire:model="selectedModeOfPayment" name="filterModeOfPayment" id="filterModeOfPayment"
                                class="form-control searchable-select">
                                <option value="All">All</option>
                                @foreach ($modeOfPayments as $modeOfPayment)
                                    <option value="{{ $modeOfPayment }}">
                                        {{ $modeOfPayment }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    Mode Of Payment
                                    <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6" wire:ignore>
                        <div class="input-group">
                            <select wire:model="selectedNFOType" name="filterNFOType" id="filterNFOType"
                                class="form-control searchable-select">
                                <option value="All">All</option>
                                @foreach ($nfoTypes as $nfoType)
                                    <option value="{{ $nfoType }}">
                                        {{ $nfoType }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    NFO Type
                                    <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @else
            <div class="row">

            </div>
                <div class="col-md-12 d-flex px-0">
                    <div class="col-md-4 pr-2 pl-0" wire:ignore>
                        <div class="input-group d-flex flex-nowrap">
                            <select wire:model="selectedAccountType" name="selectedAccountType" id="selectedAccountType"
                                class="form-control searchable-select">
                                <option value="All">
                                    All
                                </option>
                                <option value="keyAccount">
                                    Key Account
                                </option>
                                <option value="localAccount">
                                    Local Account
                                </option>
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    Customer Type
                                    <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 px-2" wire:ignore>
                        <div class="input-group d-flex flex-nowrap">
                            <select wire:model="selectedReceiptNumber" name="filterReceiptNumber" id="filterReceiptNumber"
                                class="form-control searchable-select">
                                <option value="All">
                                    All
                                </option>
                                <option value="si_number">
                                    SI Number
                                </option>
                                <option value="dr_number">
                                    DR Number
                                </option>
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    SI/DR Number
                                    <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 pl-2 pr-0" wire:ignore>
                        <div class="input-group d-flex flex-nowrap">
                            <select wire:model="selectedModeOfPayment" name="filterModeOfPayment" id="filterModeOfPayment"
                                class="form-control searchable-select">
                                <option value="All">All</option>
                                @foreach ($modeOfPayments as $modeOfPayment)
                                    <option value="{{ $modeOfPayment }}">
                                        {{ $modeOfPayment }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    Mode Of Payment
                                    <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="card-body pt-0">
            <div class="row justify-content-end">
                <div class="w-100">
                    <div class="form-group mb-0">
                        <div class="input-group">
                            <input wire:model="search" type="search" class="form-control"
                                placeholder="Search for..." />
                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">
                                    Search
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div wire:loading class="col-md-12 mt-8">
                <div class="w-100 d-flex justify-content-center align-items-center">
                    <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status"
                        aria-hidden="true"></span>
                    <span class="text-dark-75 text-xl">Loading...</span>
                </div>
            </div>
            <div wire:loading.remove>
                @if ($carts->isNotEmpty())
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="table-responsive">
                            <table
                                class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline"
                                id="kt_datatable">
                                <thead>
                                    <tr>
                                        <th>
                                            <div class="d-flex flex-col">
                                                <span>Receipt no.</span>
                                                <span class="text-xs">(Date & Time)</span>
                                            </div>
                                        </th>
                                        <th>SR/DR No.</th>
                                        <th>Customer</th>
                                        <th>User</th>
                                        <th>Total Sales</th>
                                        <th>Payment Type</th>
                                        @if(config('modules.nfo_module'))
                                            <th>NFO State</th>
                                        @endif
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($carts as $cart)
                                        <tr>
                                            <td>
                                                <div class="d-flex flex-col line-height-md">
                                                    <span class="whitespace-no-wrap">
                                                        {{ $cart->reference_number }}
                                                    </span>
                                                    <span class="text-sm text-muted text-uppercase">
                                                        {{ date('M-d-y h:i:sA', strtotime($cart->receipt_date)) }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="text-truncate" 
                                                title="@if ($cart->si_number) SI #{{ $cart->si_number }} @elseif ($cart->dr_number) DR #{{ $cart->dr_number }} @endif" 
                                                style="max-width: 160px">
                                                @if ($cart->si_number)
                                                    SI #{{ $cart->si_number }}
                                                @elseif ($cart->dr_number)
                                                    DR #{{ $cart->dr_number }}
                                                @endif
                                            </td>
                                            <td>
                                                @if ($cart->customer)
                                                    <a href="{{ route('customers.show', $cart->customer->id) }}">
                                                        {{ $cart->customer->name }}
                                                    </a>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($cart->salesman)
                                                    <a href="{{ route('users.show', $cart->salesman->id) }}">
                                                        {{ $cart->salesman->name }}
                                                    </a>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @money($cart->total_sales ?? 0, 'PHP')

                                                    @if ($cart->paymentAmountDetails->isNotEmpty())
                                                        <button
                                                            onclick="Livewire.emit('openModal', 'modal.payment.payment-amount-details', {{ json_encode(['cartId' => $cart->id]) }})"
                                                            wire:key="cart-{{ $cart->id }}-amount-details"
                                                            class="ml-1">
                                                            <i
                                                                class="las la-external-link-square-alt text-primary icon-lg"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>{{ $cart->payment_type }}</td>
                                            @if(config('modules.nfo_module'))
                                                <td>
                                                    <a href="{{ route('networkFlowOperations.index', ['cart' => $cart->id]) }}"
                                                        target="_blank">
                                                        {{ $cart->nfo_state ?? '' }}
                                                    </a>
                                                </td>
                                            @endif
                                            <td class="text-right">
                                                <div class="d-flex justify-content-end align-items-center">
                                                    @can('carts_show')
                                                        <a wire:click="checkIfHasCartReceipt({{ $cart->id }})"
                                                            class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1"
                                                            title="View receipt details" data-toggle="tooltip">
                                                            <span class="svg-icon svg-icon-primary svg-icon-lg">
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                                                                    height="24px" viewBox="0 0 24 24" version="1.1">
                                                                    <g stroke="none" stroke-width="1" fill="none"
                                                                        fill-rule="evenodd">
                                                                        <rect x="0" y="0" width="24"
                                                                            height="24" />
                                                                        <path
                                                                            d="M3,12 C3,12 5.45454545,6 12,6 C16.9090909,6 21,12 21,12 C21,12 16.9090909,18 12,18 C5.45454545,18 3,12 3,12 Z"
                                                                            fill="#000000" fill-rule="nonzero"
                                                                            opacity="0.3" />
                                                                        <path
                                                                            d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z"
                                                                            fill="#000000" opacity="0.3" />
                                                                    </g>
                                                                </svg>
                                                            </span>
                                                        </a>
                                                    @endcan
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @if (method_exists($carts, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $carts->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="w-100 d-flex justify-content-center">
                        <div class="d-flex flex-col align-items-center">
                            <span class="svg-icon svg-icon-primary svg-icon-8x">
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                    width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <rect x="0" y="0" width="24" height="24" />
                                        <path
                                            d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z"
                                            fill="#000000" opacity="0.3" />
                                        <path
                                            d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z"
                                            fill="#000000" />
                                    </g>
                                </svg>
                            </span>
                            @if ($search)
                                <span class="text-lg text-dark mt-5">
                                    There are no results for
                                    <strong>"{{ $search }}"</strong>.
                                </span>
                            @else
                                <span class="text-lg text-dark mt-5">
                                    There are currently no receipts.
                                </span>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $('#filterReceiptNumber').on('change', function(e) {
            @this.set('selectedReceiptNumber', e.target.value);
        });
        $('#filterModeOfPayment').on('change', function(e) {
            @this.set('selectedModeOfPayment', e.target.value);
        });
        $('#selectedAccountType').on('change', function(e) {
            @this.set('selectedAccountType', e.target.value);
        });
        $('#filterNFOType').on('change', function(e) {
            @this.set('selectedNFOType', e.target.value);
        });
    </script>

    <script>
        window.addEventListener('swal:confirm', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "Cancel Transaction!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Confirm!",
                cancelButtonText: "Cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmCancel(event.detail.customerId, event.detail.collectionTransactionId);
                }
            });
        });
    </script>
    <script>
        $(function(){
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

            $('#kt_dashboard_daterangepicker').daterangepicker(
                {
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
                        monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
                        firstDay: 1
                    }
                    },
                    function(start, end, label) {
                        console.log("Callback has been called!");
                        startDate = start;
                        endDate = end;

                        cb(start, end, '');

                    });

                    $(document).on('click', '.daterangepicker .applyBtn', function(e) {
                        @this.set('startDateRange', startDate.format('YYYY-MM-DD'));
                        @this.set('endDateRange', endDate.format('YYYY-MM-DD'));

                        if (!startDate) {
                            @this.set('endDateRange', start.format('YYYY-MM-DD'));
                        }
                    });

                })
            </script>
@endpush
