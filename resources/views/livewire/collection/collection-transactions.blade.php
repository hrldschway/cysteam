<div>
    <div class="card card-custom mb-10">
        <div class="card-header d-flex flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Transactions
                </h3>
            </div>
            <div class="card-toolbar">
                <div class="d-flex mr-7">
                    <label class="checkbox checkbox-square">
                        <input wire:model="displayFullyPaid" type="checkbox" name="Checkboxes13_1">
                        <span class="mr-2"></span>Display fully paid</label>
                </div>
                <button wire:click="toggleFilters()" class="btn btn-icon btn-clean mr-2">
                    @if ($filterToggle)
                        <svg id="solid" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                            class="text-muted w-6 h-6" style="">
                            <path fill-rule="evenodd"
                                d="M3.792 2.938A49.069 49.069 0 0112 2.25c2.797 0 5.54.236 8.209.688a1.857 1.857 0 011.541 1.836v1.044a3 3 0 01-.879 2.121l-6.182 6.182a1.5 1.5 0 00-.439 1.061v2.927a3 3 0 01-1.658 2.684l-1.757.878A.75.75 0 019.75 21v-5.818a1.5 1.5 0 00-.44-1.06L3.13 7.938a3 3 0 01-.879-2.121V4.774c0-.897.64-1.683 1.542-1.836z"
                                clip-rule="evenodd">
                            </path>
                        </svg>
                    @else
                        <svg id="outline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="text-muted w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 01-.659 1.591l-5.432 5.432a2.25 2.25 0 00-.659 1.591v2.927a2.25 2.25 0 01-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 00-.659-1.591L3.659 7.409A2.25 2.25 0 013 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0112 3z">
                            </path>
                        </svg>
                    @endif
                </button>
                
                <a class="btn btn-sm btn-primary mb-2 float-right"
                    href="
                {{ route('collections.exportCollectionTransactions', [
                    'customer' => $selectedCustomer,
                    'salesperson' => $selectedSalesperson,
                    'paymentStatus' => $selectedPaymentStatus,
                    'receiptNo' => $receiptNo,
                    'dueDateFilter' => $dueDateFilter,
                    'startingDate' => $startingDate,
                    'endingDate' => $endingDate,
                    'orderBy' => $orderBy,
                    'displayFullyPaid' => $displayFullyPaid,
                ]) }}">
                    <i class="la la-download"></i> Export
                </a>
            </div>
        </div>

        <div class="card-body">
            @if ($filterToggle)
                <div class="d-flex justify-content-between mb-5">
                    <div class="col-md-6 px-0">
                        <div class="input-group d-flex justify-content-start" wire:ignore>
                            <select name="selectedCustomer" id="customer-select" class="form-control">
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    Customer <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 px-0">
                        <div class="input-group d-flex justify-content-end" wire:ignore>
                            <select name="selectedSalesperson" id="salesperson-select" class="form-control">
                                <option value="All">All</option>
                                @foreach ($salesPersons as $salesPerson)
                                    <option value="{{ $salesPerson->id }}">
                                        {{ $salesPerson->user->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">
                                    Salesperson <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between mb-5">
                    <div class="col-md-6 px-0">
                        <div class="input-group d-flex" wire:ignore>
                            <select name="dueDateFilter" id="due-date-select" class="form-control searchable-select"
                                style="width: 70%">
                                @foreach ($dueDateTypes as $id => $text)
                                    <option value="{{ $id }}"
                                        @if ($this->dueDateFilter === $id) selected="selected" @endif>
                                        {{ $text }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">
                                    Due Date <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 px-0">
                        <div class="input-group">
                            <input wire:model="receiptNo" type="text" class="form-control"
                                placeholder="Search by receipt number" />
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    Receipt No
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between mb-5">
                    <div class="col-md-8 px-0">
                        <div class="input-group d-flex" wire:ignore>
                            <select name="selectedPaymentStatus" id="payment-status-select"
                                class="form-control searchable-select" style="width: 50%">
                                @foreach ($paymentStatuses as $paymentStatus)
                                    <option value="{{ $paymentStatus }}" @if ($this->selectedPaymentStatus === $paymentStatus)  @endif>
                                        {{ $paymentStatus }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    Payment Status <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 px-0">
                        <div class="d-flex align-items-center rounded border border-gray-500 p-1">
                            <div wire:ignore>
                                <div class="input-group d-flex flex-nowrap">
                                    <select wire:model.lazy="orderBy" id="date-filter" name="date-filter"
                                        class="form-control searchable-select">
                                        <option value="due_date_at">Filter by due date</option>
                                        <option value="created_at">Filter by date created</option>
                                    </select>
                                </div>
                            </div>
                            <div wire:ignore>
                                <a class="btn btn-sm font-weight-bold" id="kt_dashboard_daterangepicker"
                                    data-toggle="tooltip" title="Select Due Date daterange" data-placement="left">
                                    <span class="text-muted font-size-base font-weight-bold whitespace-no-wrap"
                                        id="kt_dashboard_daterangepicker_title">Custom Date</span>
                                    <span class="text-primary font-size-base font-weight-bolder whitespace-no-wrap"
                                        id="kt_dashboard_daterangepicker_date">
                                        @if (request()->start)
                                            {{ date('M j', strtotime(request()->start)) . ' - ' }}
                                        @endif
        
                                        @if (request()->end)
                                            {{ date('M j', strtotime(request()->end)) }}
                                        @endif
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            <div wire:loading class="col-md-12 my-3">
                <div class="w-100 d-flex justify-content-center align-items-center">
                    <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                    <span class="text-dark-75 text-xl">Loading...</span>
                </div>
            </div>
            <div wire:loading.remove>
                @if ($collectionTransactions->isNotEmpty())
                    <table
                        class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th style="width: 25% !important;">Customer</th>
                                @if(!env('LENDING'))
                                    <th>SI/DR</th>
                                @endif
                                <th>Group</th>
                                <th>Amount</th>
                                <th>Balance</th>
                                <th class="whitespace-no-wrap">Due Date</th>
                                <th>Remarks</th>
                                <th class="whitespace-no-wrap">Created At</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($collectionTransactions as $collectionTransaction)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if ($collectionTransaction->balance <= 0 &&
                                                $collectionTransaction->source_type != App\Models\Payment::class &&
                                                $collectionTransaction->source_type != App\Models\CancelTransaction::class)
                                                <span class="bullet bullet-bar bg-success align-self-stretch"></span>
                                            @endif
                                            @if($collectionTransaction->collection->customer)
                                                <div class="d-flex flex-column line-height-md ml-3">
                                                    <a href="{{ route('collections.transactions', $collectionTransaction->collection->customer_id) }}">
                                                        {{ $collectionTransaction->collection->customer->name }}
                                                    </a>
                                                    <span class="text-dark-75">
                                                        @if($collectionTransaction->source_type != App\Models\LoanPenalty::class)
                                                            {{ preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($collectionTransaction->source_type)) }}
                                                        @else
                                                            Loan {{ $collectionTransaction->extra_parameter }}
                                                        @endif
                                                    </span>
                                                    <span class="font-weight-bolder text-muted">
                                                        #<span class="text-dark-75">
                                                            {{ $collectionTransaction->id }}
                                                        </span>
                                                    </span>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    @if(!env('LENDING'))
                                        <td>
                                            @switch($collectionTransaction->source_type)
                                                @case(App\Models\Cart::class)
                                                    @if ($collectionTransaction->source->si_number)
                                                        <span>{{ $collectionTransaction->source->si_number }} </span>
                                                    @elseif ($collectionTransaction->source->dr_number)
                                                        <span>{{ $collectionTransaction->source->dr_number }} </span>
                                                    @else
                                                        <span>{{ $collectionTransaction->source->reference_number }} </span>
                                                    @endif
                                                @break

                                                @case(App\Models\Debt::class)
                                                    <span>Debt</span>
                                                @break
                                            @endswitch
                                        </td>
                                    @endif
                                    <td>
                                        @if ($collectionTransaction->collectionGroup)
                                            <span class="label label-lg label-light-primary font-weight-bold label-inline">
                                                {{ $collectionTransaction->collectionGroup->name }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @money($collectionTransaction->amount ?? 0, 'PHP')
                                    </td>
                                    <td>
                                        @money($collectionTransaction->balance ?? 0, 'PHP')
                                    </td>
                                    <td>
                                        <span class="text-uppercase">
                                            @if ($collectionTransaction->due_date_at)
                                                {{ $collectionTransaction->due_date_at->format('M-d-y') }}
                                            @endif
                                        </span>
                                    </td>
                                    <td>
                                        {{ $collectionTransaction->remarks }}
                                    </td>
                                    <td>
                                        <span class="text-uppercase">
                                            {{ $collectionTransaction->created_at->format('M-d-y') }}
                                        </span>
                                    </td>
                                    <td class="text-right">
                                        @switch($collectionTransaction->source_type)
                                            @case(App\Models\Cart::class)
                                                <div class="dropdown dropdown-inline">
                                                    <a href="#"
                                                        class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
                                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                        <i class="ki ki-bold-more-ver"></i>
                                                    </a>
                                                    <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right"
                                                        style="">
                                                        <ul class="navi navi-hover">
                                                            <li class="navi-item">
                                                                <a href="{{ route('reports.receiptDetail', $collectionTransaction->source_id) }}"
                                                                    class="navi-link">
                                                                    <span class="navi-icon"><i
                                                                            class="la la-receipt"></i></span>
                                                                    <span class="navi-text">View Receipt</span>
                                                                </a>
                                                            </li>
                                                            <li class="navi-item">
                                                                <a href="{{ route('payments.create', [$collectionTransaction->collection->id, $collectionTransaction->id]) }}"
                                                                    class="navi-link">
                                                                    <span class="navi-icon"><i
                                                                            class="la la-credit-card"></i></span>
                                                                    <span class="navi-text">Make Payment</span>
                                                                </a>
                                                            </li>
                                                            <li class="navi-item">
                                                                <a href="{{ route('collections.histories', [$collectionTransaction->collection->id, $collectionTransaction->id]) }}"
                                                                    class="navi-link">
                                                                    <span class="navi-icon"><i
                                                                            class="la la-history"></i></span>
                                                                    <span class="navi-text">History</span>
                                                                </a>
                                                            </li>
                                                            <li class="navi-item">
                                                                <a href="{{ route('cart.setDueDate', [$collectionTransaction->source_id, $collectionTransaction->id]) }}"
                                                                    class="navi-link">
                                                                    <span class="navi-icon"><i
                                                                            class="la la-calendar"></i></span>
                                                                    <span class="navi-text">Set Due Date</span>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            @break

                                            @case(App\Models\Debt::class)
                                                <div class="dropdown dropdown-inline">
                                                    <a href="#"
                                                        class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
                                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <i class="ki ki-bold-more-ver"></i>
                                                    </a>
                                                    <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right"
                                                        style="">
                                                        <ul class="navi navi-hover">
                                                            <li class="navi-item">
                                                                <a href="{{ route('payments.create', [$collectionTransaction->collection->id, $collectionTransaction->id]) }}"
                                                                    class="navi-link">
                                                                    <span class="navi-icon"><i
                                                                            class="la la-credit-card"></i></span>
                                                                    <span class="navi-text">Make Payment</span>
                                                                </a>
                                                            </li>
                                                            <li class="navi-item">
                                                                {{-- Todo: View details of debt --}}
                                                                <a href="" class="navi-link">
                                                                    <span class="navi-icon"><i class="la la-eye"></i></span>
                                                                    <span class="navi-text">View Details</span>
                                                                </a>
                                                            </li>
                                                            <li class="navi-item">
                                                                {{-- Todo: set due date of CollectionTransaction --}}
                                                                <a href="" class="navi-link">
                                                                    <span class="navi-icon"><i
                                                                            class="la la-calendar"></i></span>
                                                                    <span class="navi-text">Set Due Date</span>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            @break

                                            @default
                                        @endswitch
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if (method_exists($collectionTransactions, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $collectionTransactions->links() }}
                        </div>
                    @endif
                @else
                    <div class="w-100 d-flex justify-content-center">
                        <div class="d-flex flex-col align-items-center">
                            <span class="svg-icon svg-icon-primary svg-icon-8x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24"/>
                                    <path d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z" fill="#000000" opacity="0.3"/>
                                    <path d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z" fill="#000000"/>
                                </g>
                            </svg><!--end::Svg Icon--></span>
                            @if ($receiptNo)
                                <span class="text-lg text-dark mt-5">There are no results for <strong>"{{ $receiptNo }}"</strong>.</span>
                            @else
                                <span class="text-lg text-dark mt-5">There are currently no receivables.</span>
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
        $(document).ready(function() {
            renderCustomerSelect();
            renderSalespersonSelect();
            renderDueDateSelect();
            renderPaymentStatusSelect();
            renderDateFilterSelect();

            window.addEventListener('render-filter-inputs', event => {
                renderCustomerSelect();
                renderSalespersonSelect();
                renderDueDateSelect();
                renderPaymentStatusSelect();
                renderDateFilterSelect();

                $(function() {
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
                                monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July',
                                    'August',
                                    'September', 'October', 'November', 'December'
                                ],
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
                        @this.set('startingDate', startDate.format('YYYY-MM-DD'));
                        @this.set('endingDate', endDate.format('YYYY-MM-DD'));
                        console.log(startDate.format('YYYY-MM-DD'));
                        console.log(endDate.format('YYYY-MM-DD'));

                        if (!startDate) {
                            @this.set('endingDate', start.format('YYYY-MM-DD'));
                        }
                    });
                });
            });
        });

        function renderCustomerSelect() {
            $('#customer-select').select2({
                placeholder: 'Select customer.',
                width: "70%",
                ajax: {
                    url: "{{ route('collections.customers') }}",
                    data: function(params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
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

            if (@this.customer_id) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.selectedCustomer)
                    .text(@this.selectedCustomerText);
                $("#customer-select").append($newOption).trigger('change');
            }

            $('#customer-select').on('change', function(e) {
                @this.set('selectedCustomer', e.target.value);
            });
        }

        function renderSalespersonSelect() {
            $('#salesperson-select').select2({
                placeholder: 'Select salesperson.',
                width: "70%",
            });

            if (@this.selectedSalesperson) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.selectedSalesperson)
                    .text(@this.selectedSalesperson);
                $("#salesperson-select").append($newOption).trigger('change');
            }

            $('#salesperson-select').on('change', function(e) {
                @this.set('selectedSalesperson', e.target.value);
                @this.resetPage();
            });
        }

        function renderDueDateSelect() {
            $('#due-date-select').select2({
                placeholder: 'Select due date type.',
                width: "70%",
            });

            $('#due-date-select').on('change', function(e) {
                @this.set('dueDateFilter', e.target.value);
            });
        }

        function renderPaymentStatusSelect() {
            $('#payment-status-select').select2({
                placeholder: 'Select payment status.',
                width: "70%",
            });

            $('#payment-status-select').on('change', function(e) {
                @this.set('selectedPaymentStatus', e.target.value);
            });
        }

        function renderDateFilterSelect() {
            $('#date-filter').select2({
                placeholder: 'Select date filter.',
                width: "100%",
            });

            $('#date-filter').on('change', function(e) {
                @this.set('orderBy', e.target.value);
            });
        }
    </script>
@endpush
