<div>
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title d-flex justify-content-between">
                <h3 class="card-label">
                    Payments
                </h3>
            </div>

            <div class="card-toolbar">
                <a href="{{ route('reports.exportPaymentDeductions', ['start' => $start, 'end' => $end]) }}" class="btn btn-sm btn-primary">
                    <i class="la la-download"></i>
                    Export Deductions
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
                    <div wire:loading.remove class="col-md-12">
                        @if ($payments->isNotEmpty())
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <th>Title</th>
                                    <th>Amount</th>
                                    <th>Balance</th>
                                    <th>Payment Type</th>
                                    <th>Date</th>
                                    <th></th>
                                </thead>
                                <tbody>
                                    @foreach ($payments as $payment)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="d-flex align-items-center">
                                                        @if ($payment->customer->file)
                                                            <img src="{{ $payment->customer->file->url }}"
                                                                class="img-thumbnail img-fluid text-center" style="height: 45px; width: 45px; object-fit:fill">
                                                        @else
                                                            <div class="symbol symbol-45 symbol-light-primary">
                                                                <div class="symbol-label text-md">
                                                                    {{ getNameInitials($payment->customer->name) }}
                                                                </div>
                                                            </div>
                                                        @endif
                                                        <div class="ml-3 d-flex">
                                                            <div class="d-flex flex-col line-height-md">
                                                                <span class="line-height-sm d-block">
                                                                    <a href="{{ route('customers.show', $payment->customer_id) }}" target="_blank">
                                                                        {{ $payment->customer->name }}
                                                                    </a>
                                                                </span>
                                                                <span class="text-dark-75">
                                                                    Transaction: 
                                                                    <a href="{{ route('collections.transactionDetails', [$payment->customer->id, $payment->collectionTransaction->id]) }}"
                                                                        target="_blank">
                                                                        {{ $payment->collectionTransaction->id }}
                                                                    </a>
                                                                </span>
                                                                <span class="text-muted font-weight-bold">
                                                                    #{{ $payment->id }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @money($payment->amount, 'PHP')
                                            </td>
                                            <td>
                                                @money($payment->collectionTransaction->balance, 'PHP')
                                            </td>
                                            <td>
                                                <div class="d-flex flex-col line-height-md">
                                                    <span class="text-dark-75">{{ $payment->payment_type }}</span>
                                                    @if($payment->payment_type == 'Check')
                                                        <div class="d-flex flex-col line-height-sm">
                                                            <div class="d-flex align-items-center">
                                                                <span class="text-dark-50 text-xs">
                                                                    Bank:&nbsp;
                                                                </span>
                                                                <span class="text-dark-75 text-xs">
                                                                    {{ $payment->bank }}
                                                                </span>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <span class="text-dark-50 text-xs">
                                                                    Check Number:&nbsp;
                                                                </span>
                                                                <span class="text-dark-75 text-xs">
                                                                    {{ $payment->check_number }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                {{ date('F j, Y', strtotime($payment->date)) }}
                                            </td>
                                            <td class="text-right">
                                                <div class="d-flex justify-content-end align-items-center">
                                                    <a href="{{ route('reports.paymentDetails', $payment->id) }}"
                                                        class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" title="View payment details" data-toggle="tooltip">
                                                        <span class="svg-icon svg-icon-primary svg-icon-lg"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                <rect x="0" y="0" width="24" height="24"/>
                                                                <path d="M3,12 C3,12 5.45454545,6 12,6 C16.9090909,6 21,12 21,12 C21,12 16.9090909,18 12,18 C5.45454545,18 3,12 3,12 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                                <path d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z" fill="#000000" opacity="0.3"/>
                                                            </g>
                                                        </svg><!--end::Svg Icon--></span>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @if(method_exists($payments, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $payments->links() }}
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
                                        <span class="text-lg text-dark mt-5">There are currently no payment reports.</span>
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