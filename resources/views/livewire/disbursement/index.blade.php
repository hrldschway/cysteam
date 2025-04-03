<div>
    @if (session()->has('message'))
        <div class="alert alert-success alert-styled-left alert-dismissible">
            <div>
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <span class="text-md">{{ session('message') }}</span>
            </div>
        </div>
    @endif
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title d-flex justify-content-between">
                <h3 class="card-label">
                    Disbursements
                </h3>
            </div>
            <div class="card-toolbar">
                <a href="{{ route('disbursements.create') }}" class="btn btn-sm btn-primary mr-2">
                    <i class="flaticon-add icon-md"icon-md"icon-md"icon-md"></i>
                    Create Disbursement
                </a>
                <a href="{{ route('disbursements.export', ['start' => $startDateRange, 'end' => $endDateRange]) }}" class="btn btn-sm btn-primary">
                    <i class="la la-upload"></i>Export
                </a>
            </div>
        </div>

        <div class="card-body pt-5">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="w-100 d-flex align-items-center">
                        <div class="form-group mb-0" style="width: 100%">
                            <div class="input-group">
                                <input wire:model="search" type="search" class="form-control" name="search" placeholder="Search for..."/>
                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div wire:loading class="col-md-12 mt-8">
                        <div class="w-100 d-flex justify-content-center align-items-center">
                            <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                            <span class="text-dark-75 text-xl">Loading...</span>
                        </div>
                    </div>
                    <div wire:loading.remove class="col-md-12 px-0">
                        @if ($disbursements->isNotEmpty())
                            <table
                            class="table table-responsive table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Partner</th>
                                        <th class="whitespace-no-wrap">Transaction Type</th>
                                        <th>Particulars</th>
                                        <th class="whitespace-no-wrap">Mode of Payment</th>
                                        <th>Amount</th>
                                        <th class="whitespace-no-wrap">Disburse Date</th>
                                        <th class="whitespace-no-wrap">Date Created</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($disbursements as $disbursement)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if ($disbursement->partner->file)
                                                    <a href="{{ $disbursement->partner->file->url }}" target="_blank"
                                                        class="img-thumbnail mr-3">
                                                        <img src="{{ $disbursement->partner->file->url }}" class="rounded-sm"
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
                                                            {{ getNameInitials($disbursement->partner->name) }}
                                                        </div>
                                                    </div>
                                                @endif
                                                
                                                <a href="{{ route(strtolower(class_basename($disbursement->partner_type)) . 's.show', $disbursement->partner_id) }}"
                                                    style="min-width: 200px">
                                                    {{ $disbursement->partner_name }}
                                                </a>
                                            </div>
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
                                                <i wire:click="$emit('openModal', 'disbursement.form', {{ json_encode(['disbursementId' => $disbursement->id]) }})" 
                                                    class="la la-{{ $disbursement->particulars ? 'edit' : 'plus' }} cursor-pointer text-hover-primary ml-1" 
                                                    data-title="Update disbursement particulars" data-toggle="tooltip"></i>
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
                                            <div class="d-flex align-items-center">
                                                <span class="text-dark-75 text-uppercase">
                                                    {{ date('M-d-y', strtotime($disbursement->disburse_at)) }}
                                                </span>
                                                @if(auth()->user()->hasAnyRole(['Super Admin', 'Manager']))
                                                <i wire:click="$emit('openModal', 'disbursement.disburse-date-form', {{ json_encode(['disbursementId' => $disbursement->id]) }})" 
                                                    class="la la-edit cursor-pointer text-hover-primary ml-2" data-toggle="tooltip" data-title="Update disburse date"></i>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="whitespace-no-wrap">
                                            <span class="text-right text-uppercase">
                                                {{ date('M-d-y', strtotime($disbursement->created_at)) }}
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

                            @if(method_exists($disbursements, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $disbursements->links() }}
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
                                        <span class="text-lg text-dark mt-5">There are currently no disbursements.</span>
                                    @endif
                                </div>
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
