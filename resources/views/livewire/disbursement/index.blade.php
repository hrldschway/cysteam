<div>
    @if (session()->has('message'))
        <div class="alert alert-success alert-styled-left alert-dismissible">
            <div>
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <span class="text-md">{{ session('message') }}</span>
            </div>
        </div>
    @endif
    <div class="w-100 d-flex justify-content-end mb-3">
        <a href="{{ route('disbursements.export', ['start' => $startDateRange, 'end' => $endDateRange]) }}" class="btn btn-sm btn-primary">
            <i class="la la-upload"></i>Export
        </a>
    </div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap px-0">
            <div class="card-title my-5 col-md-12">
                <div class="col-md-10">
                    <h3 class="card-label">
                        Disbursement
                    </h3>
                </div>
                <div class="col-md-2 px-0">
                    <div wire:ignore>
                        <a class="btn btn-sm font-weight-bold" id="kt_disbursement_daterangepicker" data-toggle="tooltip"
                            title="Select disbursement daterange" data-placement="left">
                            <span class="text-muted font-size-base font-weight-bold mr-2"
                                id="kt_disbursement_daterangepicker_title">Custom Date</span>
                            <span class="text-primary font-size-base font-weight-bolder" id="kt_disbursement_daterangepicker_date">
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
        </div>
    
        <div class="card-body">
            <div class="row justify-content-end">
                <div class="w-100">
                    <form action="" method="GET">
                        <div class="form-group">
                            <div class="input-group">
                                <input wire:model="search" type="search" class="form-control" placeholder="Search for..." />
                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
    
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        @if($disbursements->isNotEmpty())
                        <!--begin: Datatable-->
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Partner</th>
                                    <th>Transaction Type</th>
                                    <th>Particulars</th>
                                    <th>Mode of Payment</th>
                                    <th>Amount</th>
                                    <th>Disburse At</th>
                                    <th>Date Created</th>
                                    <th></th>
                                </tr>
                            </thead>
    
                            <tbody>
                                @foreach($disbursements as $disbursement)
                                <tr>
                                    <td style="width: 25%">
                                        @if ($disbursement->partner_type == 'App\Models\Employee')
                                            <a href="{{ route('employees.show', $disbursement->partner_id) }}">
                                                <span class="line-height-sm d-block pb-2">
                                                    {{ $disbursement->partner->fullname  }}
                                                </span>
                                            </a>
                                        @elseif ($disbursement->partner_type == 'App\Models\Supplier')
                                            <a href="{{ route('suppliers.show', $disbursement->partner_id) }}">
                                                <span class="line-height-sm d-block pb-2">
                                                    {{ $disbursement->partner->name  }}
                                                </span>
                                            </a>
                                        @elseif ($disbursement->partner_type == 'App\Models\Customer')
                                            <a href="{{ route('customers.show', $disbursement->partner_id) }}">
                                                <span class="line-height-sm d-block pb-2">
                                                    {{ $disbursement->partner->company  }}
                                                </span>
                                            </a>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="text-left">
                                            @if ($disbursement->payableTransaction->source_type == 'App\Models\Expense')
                                                <a href="{{ route('expenses.show', $disbursement->payableTransaction->source_id) }}">
                                                    {{ $disbursement->payableTransaction->transaction_type }}
                                                </a>
                                            @elseif ($disbursement->payableTransaction->source_type == 'App\Models\PurchaseOrder')
                                                @php
                                                    $purchaseOrder = App\Models\PurchaseOrder::find($disbursement->payableTransaction->source_id);
                                                @endphp
                                                <a href="{{ route('purchaseOrders.show', $disbursement->payableTransaction->source_id) }}" class="d-flex flex-col">
                                                    <span class="text-primary">
                                                        {{ $disbursement->payableTransaction->transaction_type }}
                                                    </span>
                                                    <span class="text-dark-50">{{ $purchaseOrder->purchase_order_no }}</span>
                                                </a>
                                            @elseif ($disbursement->payableTransaction->source_type == 'App\Models\Payslip')
                                                <a href="{{ route('payslips.show', $disbursement->payableTransaction->source_id) }}">
                                                    {{ $disbursement->payableTransaction->transaction_type }}
                                                </a>
                                            @else
                                                {{ $disbursement->payableTransaction->transaction_type }}
                                            @endif
                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-left">
                                            {{ $disbursement->particulars }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($disbursement->mode_of_payment == App\Enums\PaymentType::CHECK)
                                            <div class="d-flex align-items-center flex-nowrap">
                                                <span class="text-muted whitespace-no-wrap">Check #: </span>
                                                <span class="text-dark-75 ml-2">{{ $disbursement->check_number ?? 'Check' }}</span>
                                            </div>
                                        @else  
                                            <span class="text-left">
                                                {{ $disbursement->mode_of_payment }}
                                            </span> 
                                        @endif
                                    </td>
                                    <td>
                                        <span>
                                            @money($disbursement->amount ?? 0, 'PHP')
                                        </span>
                                    </td>
                                    <td class="whitespace-no-wrap">
                                        <span>
                                            {{ date('F j, Y', strtotime($disbursement->disburse_at)) }}
                                        </span>
                                    </td>
                                    <td class="whitespace-no-wrap">
                                        <span class="text-right">
                                            {{ date('F j, Y', strtotime($disbursement->created_at)) }}
                                        </span>
                                    </td>
                                    <td class="text-right">
                                        <a href="{{ route('disbursements.show', $disbursement->id) }}"
                                            class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" title="View municipality details" data-toggle="tooltip">
                                            <span class="svg-icon svg-icon-primary svg-icon-lg"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                              <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                  <rect x="0" y="0" width="24" height="24"/>
                                                  <path d="M3,12 C3,12 5.45454545,6 12,6 C16.9090909,6 21,12 21,12 C21,12 16.9090909,18 12,18 C5.45454545,18 3,12 3,12 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                  <path d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z" fill="#000000" opacity="0.3"/>
                                              </g>
                                            </svg><!--end::Svg Icon--></span>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @endif
    
                        @if(method_exists($disbursements, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $disbursements->links() }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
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

            $('#kt_disbursement_daterangepicker_date').html(range);
            $('#kt_disbursement_daterangepicker_title').html(title);
        }

        $('#kt_disbursement_daterangepicker').daterangepicker({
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

</script>
@endpush
