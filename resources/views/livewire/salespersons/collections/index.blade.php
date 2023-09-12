<div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title d-flex justify-content-between">
                <h3 class="card-label">
                    Collections
                </h3>
            </div>
            <div class="card-toolbar d-flex justify-content-end align-items-center col-md-8 px-0">
                <div class="col-md-12 d-flex align-items-center justify-content-end px-0">
                    <div wire:ignore>
                        <div class="input-group mr-5">
                            <select
                            wire:model="selectedCollectionGroup" name="collectionGroupFilter" id="collectionGroupFilter"
                                class="form-control searchable-select">
                                <option value=""></option>
                                <option value="All">All</option>
                                @foreach ($collectionGroups as $collectionGroup)
                                    <option value="{{ $collectionGroup->id }}">{{ $collectionGroup->name }}</option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">Collection Group
                                    <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div wire:ignore>
                        <a class="btn btn-sm font-weight-bold" id="kt_dashboard_daterangepicker" data-toggle="tooltip"
                            title="Select SOA daterange" data-placement="left">
                            <span class="text-muted font-size-base font-weight-bold"
                                id="kt_dashboard_daterangepicker_title">Custom Date</span>
                            <span class="text-primary font-size-base font-weight-bolder"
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

        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="w-100">
                    <div class="form-group mb-0">
                        <div class="input-group">
                            <input wire:model="search" type="search" class="form-control" name="search" placeholder="Search for..."/>
                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                    <div wire:loading class="col-md-12 mt-8">
                        <div class="w-100 d-flex justify-content-center align-items-center">
                            <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                            <span class="text-dark-75 text-xl">Loading...</span>
                        </div>
                    </div>
                </div>
                <div wire:loading.remove>
                    @if ($collectionTransactions->isNotEmpty())
                        <!--begin: Datatable-->
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Customer</th>
                                    <th>Transaction</th>
                                    <th>Group</th>
                                    <th>Amount</th>
                                    <th>Balance</th>
                                    <th class="whitespace-no-wrap">Due Date At</th>
                                    <th>Remarks</th>
                                    <th class="whitespace-no-wrap">Created At</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($collectionTransactions as $collectionTransaction)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if ($collectionTransaction->collection->customer->file)
                                                    <a href="{{ $collectionTransaction->collection->customer->file->url }}" target="_blank"
                                                        class="img-thumbnail mr-3">
                                                        <img src="{{ $collectionTransaction->collection->customer->file->url }}" class="rounded-sm"
                                                            alt="image"
                                                            style="
                                                            min-width: 40px;
                                                            max-width:40px;
                                                            min-height: 40px;
                                                            max-height:40px;
                                                            object-fit: cover;">
                                                    </a>
                                                @else
                                                    <div class="symbol symbol-50 symbol-light-success mr-3">
                                                        <div class="symbol-label text-md">
                                                            {{ getNameInitials($collectionTransaction->collection->customer->name) }}
                                                        </div>
                                                    </div>
                                                @endif
                                                <a href="{{ route('customers.show', $collectionTransaction->collection->customer_id) }}">
                                                    {{ $collectionTransaction->collection->customer->name }}
                                                </a>
                                            </div>
                                        </td>
                                        <td>
                                            @switch($collectionTransaction->source_type)
                                                @case('App\Models\Cart')
                                                    <span> Cart </span>
                                                    <br>
                                                    @if ($collectionTransaction->source->si_number)
                                                        <span class="text-info"> SI No.:
                                                            {{ $collectionTransaction->source->si_number }} </span>
                                                    @elseif ($collectionTransaction->source->dr_number)
                                                        <span class="text-info"> DR No.:
                                                            {{ $collectionTransaction->source->dr_number }} </span>
                                                    @else
                                                        <span class="text-info"> Ref No.:
                                                            {{ $collectionTransaction->source->reference_number }} </span>
                                                    @endif
                                                @break

                                                @case('App\Models\Debt')
                                                    <span>Debt</span>
                                                @break

                                                @case('App\Models\LoanPenalty')
                                                    <span>Loan&nbsp;{{ $collectionTransaction->extra_parameter }}</span>
                                                @break

                                                @case('App\Models\Payment')
                                                    <div class="d-flex flex-col">
                                                        <span>Payment</span>
                                                        <span class="text-muted whitespace-no-wrap"> Payment to:
                                                            @if ($collectionTransaction->reference)
                                                                <a
                                                                    href="{{ route('collections.histories', [$collectionTransaction->collection->id, $collectionTransaction->reference->id]) }}">{{ $collectionTransaction->reference->id }}</a>
                                                            @endif
                                                        </span>
                                                    </div>
                                                @break

                                                @case('App\Models\CancelTransaction')
                                                    <span>Cancelled</span><br>
                                                    <span class="text-muted"> Cancelled:
                                                        @if ($collectionTransaction->reference)
                                                            <a
                                                                href="{{ route('collections.histories', [$collection->id, $collectionTransaction->reference->id]) }}">{{ $collectionTransaction->reference->id }}</a>
                                                        @endif
                                                    </span>
                                                @break

                                                @case('App\Models\AdjustmentRequest')
                                                    <span>
                                                        @if ($collectionTransaction->type == 'debit_adjustment')
                                                            Debit Memo
                                                        @else
                                                            Credit Memo
                                                        @endif
                                                    </span><br>
                                                    <span class="text-muted"> Adjusted:
                                                        @if ($collectionTransaction->reference)
                                                            <a
                                                                href="{{ route('collections.histories', [$collection->id, $collectionTransaction->reference->id]) }}">{{ $collectionTransaction->reference->id }}</a>
                                                        @endif
                                                    </span>
                                                @break

                                                @case('App\Models\AmortizationSchedule')
                                                    <span>Amortization Schedule</span>
                                                @break

                                                @default
                                            @endswitch
                                        </td>
                                        <td>
                                            @if ($collectionTransaction->collectionGroup)
                                                <span class="label label-lg label-light-primary font-weight-bold label-inline">{{ $collectionTransaction->collectionGroup->name }}</span><br/>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @switch($collectionTransaction->source_type)
                                                    @case('App\Models\Cart')
                                                        @money($collectionTransaction->amount ?? 0, 'PHP')
                                                    @break

                                                    @case('App\Models\Debt')
                                                        @money($collectionTransaction->amount ?? 0, 'PHP')
                                                    @break

                                                    @case('App\Models\LoanPenalty')
                                                        @money($collectionTransaction->amount ?? 0, 'PHP')
                                                    @break

                                                    @case('App\Models\Payment')
                                                            <span class="whitespace-no-wrap">-@money($collectionTransaction->amount ?? 0, 'PHP')</span>

                                                            @if ($collectionTransaction->source->paymentAmountDetails->isNotEmpty())
                                                            <!-- Todo: Improve payment modal -->
                                                                <button
                                                                    onclick="Livewire.emit('openModal', 'modal.payment.payment-amount-details', {{ json_encode(['paymentId' => $collectionTransaction->source->id]) }})"
                                                                    wire:key="payment-{{ $collectionTransaction->source->id }}-amount-details"
                                                                    class="ml-1">
                                                                    <i
                                                                        class="las la-external-link-square-alt text-primary icon-lg"></i>
                                                                </button>
                                                            @endif
                                                    @break

                                                    @case('App\Models\CancelTransaction')
                                                        -@money($collectionTransaction->amount ?? 0, 'PHP')
                                                    @break

                                                    @case('App\Models\AdjustmentRequest')
                                                        @if ($collectionTransaction->type == 'debit_adjustment')
                                                            @money($collectionTransaction->amount ?? 0, 'PHP')
                                                        @else
                                                            -@money($collectionTransaction->amount ?? 0, 'PHP')
                                                        @endif
                                                    @break

                                                    @case('App\Models\AmortizationSchedule')
                                                        @money($collectionTransaction->amount ?? 0, 'PHP')
                                                    @break

                                                    @default
                                                @endswitch
                                            </div>
                                        </td>
                                        <td>
                                            @switch($collectionTransaction->source_type)
                                                @case('App\Models\Cart')
                                                    @money($collectionTransaction->balance ?? 0, 'PHP')
                                                    @break

                                                @case('App\Models\Debt')
                                                    @money($collectionTransaction->balance ?? 0, 'PHP')
                                                    @break

                                                @case('App\Models\Payment')
                                                    @money($collectionTransaction->balance ?? 0, 'PHP')
                                                    @break

                                                @case('App\Models\AmortizationSchedule')
                                                    @money($collectionTransaction->balance ?? 0, 'PHP')
                                                    @break

                                                @case('App\Models\LoanPenalty')
                                                    @money($collectionTransaction->balance ?? 0, 'PHP')
                                                    @break

                                                @default
                                            @endswitch
                                        </td>
                                        <td>
                                            <span class="whitespace-no-wrap">
                                                @if ($collectionTransaction->due_date_at)
                                                    {{ Carbon\Carbon::parse($collectionTransaction->due_date_at)->format('M-d-y') }}
                                                @endif
                                            </span>
                                        </td>
                                        <td>
                                            {{ $collectionTransaction->remarks }}
                                        </td>
                                        <td> 
                                            <span class="whitespace-no-wrap">
                                                {{ Carbon\Carbon::parse($collectionTransaction->created_at)->format('M-d-y') }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @if(method_exists($collectionTransactions, 'links'))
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
                                @if ($search)
                                    <span class="text-lg text-dark mt-5">There are no results for <strong>"{{ $search }}"</strong>.</span>
                                @else
                                    <span class="text-lg text-dark mt-5">There are currently no collections.</span>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
    
@push('scripts')
    <script>
        $(document).ready(function() {
            renderCollectionGroupSelect();
        })
                    
        function renderCollectionGroupSelect()
        {
            $('#collectionGroupFilter').select2({
                placeholder: 'Select collection group.',
                width: "200px",
            })
            
            $('#collectionGroupFilter').on('change', function (e) {
                @this.set('selectedCollectionGroup', e.target.value);
            });
        }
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
    window.addEventListener('swal:confirmDetach', event => {
        Swal.fire({
            title: "Detach Collection Group!",
            text: "Are you sure you want to do this?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Confirm!",
            cancelButtonText: "Cancel!",
            reverseButtons: true
        }).then(function(result) {
            if (result.value) {
                @this.confirmDetach(event.detail.collectionTransactionId);
            }
        });
    });
    </script>
    <script>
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
                    monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August',
                        'September', 'October', 'November', 'December'
                    ],
                    firstDay: 1
                }
            }, function(start, end, label) {
                startDate = start;
                endDate = end;
                @this.set('start', startDate.format('YYYY-MM-DD'));
                @this.set('end', endDate.format('YYYY-MM-DD'));
                cb(start, end, '');
            });

            $(document).on('click', '.daterangepicker .applyBtn', function(e) {
                @this.set('start', startDate.format('YYYY-MM-DD'));
                @this.set('end', endDate.format('YYYY-MM-DD'));
                if (!startDate) {
                    @this.set('end', start.format('YYYY-MM-DD'));
                }
            });
        });
    </script>
@endpush
