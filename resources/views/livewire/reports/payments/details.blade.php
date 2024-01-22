<div>
    <div class="row">
        <div class="col-12">
            <div class="card card-custom gutter-b">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Payment Details
                        </h3>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-sm-12">
                                <table
                                    class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                    <tbody>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Customer</span>
                                            </td>
                                            <td>
                                                <a href="{{ route('customers.show', $payment->customer_id) }}" target="_blank">
                                                    {{ $payment->customer->name }}
                                                </a>
                                            </td>
                                        </tr>
            
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Amount</span>
                                            </td>
                                            <td>
                                                @money($payment->amount, 'PHP')
                                            </td>
                                        </tr>
            
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Balance</span>
                                            </td>
                                            <td>
                                                @money($payment->collectionTransaction->balance, 'PHP')
                                            </td>
                                        </tr>
            
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Payment Type</span>
                                            </td>
                                            <td>
                                                {{ $payment->payment_type }}
                                            </td>
                                        </tr>
            
                                        @if($payment->payment_type == 'Check')
                                            <tr>
                                                <td style="width: 25%;">
                                                    <span class="text-muted">Bank</span>
                                                </td>
                                                <td>
                                                    {{ $payment->bank }}
                                                </td>
                                            </tr>
                
                                            <tr>
                                                <td style="width: 25%;">
                                                    <span class="text-muted">Check Number</span>
                                                </td>
                                                <td>
                                                    {{ $payment->check_number }}
                                                </td>
                                            </tr>
                                        @endif
            
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Date</span>
                                            </td>
                                            <td>
                                                {{ date('F j, Y', strtotime($payment->date)) }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-custom gutter-b">
                <div class="card-header flex-wrap">
                    <div class="card-title d-flex justify-content-between">
                        <h3 class="card-label">
                            Deductions
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        @if($walletTransactions->isNotEmpty())
                            <a href="{{ route('reports.exportCustomerPaymentDeductions', ['paymentId' => $payment->id]) }}" class="btn btn-sm btn-primary">
                                <i class="la la-download"></i>
                                Export Customer Payment Deductions
                            </a>
                        @endif
                    </div>
                </div>
        
                <div class="card-body pt-0">
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div wire:loading class="col-md-12 mt-8">
                                <div class="w-100 d-flex justify-content-center align-items-center">
                                    <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                                    <span class="text-dark-75 text-xl">Loading...</span>
                                </div>
                            </div>
                            <div wire:loading.remove class="col-md-12">
                                @if ($walletTransactions->isNotEmpty())
                                    <table
                                        class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                        <thead>
                                            <th>Type</th>
                                            <th>Amount</th>
                                        </thead>
                                        <tbody>
                                            @foreach ($walletTransactions as $walletTransaction)
                                                <tr>
                                                    <td>
                                                        <div class="line-height-md">
                                                            {{ preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($walletTransaction->source_type)) }}
                                                            @if($walletTransaction->source_type == App\Models\Deduction::class)
                                                                ({{ $walletTransaction->source->deductionType->title }})
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td>
                                                        @money($walletTransaction->amount, 'PHP')
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    @if(method_exists($walletTransactions, 'links'))
                                        <div class="d-flex justify-content-center">
                                            {{ $walletTransactions->links() }}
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
                                            <span class="text-lg text-dark mt-5">There are currently no payment deductions.</span>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
