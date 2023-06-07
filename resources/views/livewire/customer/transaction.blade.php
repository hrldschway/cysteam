<div>
    <div wire:loading class="col-md-12 my-3">
        <div class="w-100 d-flex justify-content-center align-items-center">
            <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
            <span class="text-dark-75 text-xl">Loading...</span>
        </div>
    </div>
    <div wire:loading.remove>
        @if ($transactions->isNotEmpty())
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <table
                        class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline table-head-bg" style="margin-top: 0 !important">
                        <thead>
                            <th></th>
                            <th class="text-left">Receipt no.</th>
                            <th class="text-left">SI/DR no.</th>
                            <th class="text-left">Date</th>
                            <th class="text-left">Employee</th>
                            <th class="text-left">Total Sales</th>
                            <th class="text-left">Payment Type</th>
                            <th></th>
                        </thead>
    
                        <tbody>
                            @foreach ($transactions as $transaction)
                                <tr>
                                    <td></td>
                                    <td>{{ $transaction->reference_number }}</td>
                                    <td>
                                        @if ($transaction->si_number)
                                            {{ $transaction->si_number }}
                                        @elseif ($transaction->dr_number)
                                            {{ $transaction->dr_number }}
                                        @else
                                            No DR/SR No. attached
                                        @endif
                                    </td>
                                    <td>{{ Carbon\Carbon::parse($transaction->created_at)->format('F j, Y') }}</td>
                                    <td><a href="{{ route('users.show', $transaction->user->id) }}">{{ $transaction->user->name }}</a></td>
    
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @money($transaction->total_sales ?? 0, 'PHP')
    
                                            @if ($transaction->paymentAmountDetails->isNotEmpty())
                                                <button onclick="Livewire.emit('openModal', 'modal.payment.payment-amount-details', {{ json_encode(['cartId' => $transaction->id]) }})"
                                                    wire:key="cart-{{ $transaction->id }}-amount-details"
                                                    class="ml-1">
                                                    <i class="las la-external-link-square-alt text-primary icon-lg"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                    
                                    <td>{{ $transaction->payment_type }}</td>
                                    <td>
                                        <a href="{{ route('reports.receiptDetail', $transaction->id) }}"
                                            class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" title="View employee commission details" data-toggle="tooltip">
                                            <span class="svg-icon svg-icon-primary svg-icon-lg"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                    <rect x="0" y="0" width="24" height="24"/>
                                                    <path d="M3,12 C3,12 5.45454545,6 12,6 C16.9090909,6 21,12 21,12 C21,12 16.9090909,18 12,18 C5.45454545,18 3,12 3,12 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                    <path d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z" fill="#000000" opacity="0.3"/>
                                                </g>
                                            </svg><!--end::Svg Icon--></span>
                                        </a>
                                        @if ($transaction->payment_type == 'Credit')
                                            @if ($transaction->adjustment)
                                                <a href="{{ route('adjustments.show', [$transaction->adjustment->id]) }}" class="btn btn-sm btn-light-primary" title="View Cart Adjustment">
                                                    Adjustment
                                                </a>
                                            @else
                                                <a href="{{ route('adjustments.create', [$customer->id, $transaction->id]) }}" class="btn btn-sm btn-light-primary" title="Adjust Cart">
                                                    Adjustment
                                                </a>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
    
                    @if (method_exists($transactions, 'links'))
                        <div class="w-100 d-flex justify-content-center">
                            {{ $transactions->links() }}
                        </div>
                    @endif
                </div>
            </div>
        @else
            <div wire:loading.remove wire:target="changeTabDisplay" class="w-100 d-flex justify-content-center">
                <div class="d-flex flex-col align-items-center">
                    <span class="svg-icon svg-icon-primary svg-icon-8x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                            <rect x="0" y="0" width="24" height="24"/>
                            <path d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z" fill="#000000" opacity="0.3"/>
                            <path d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z" fill="#000000"/>
                        </g>
                    </svg><!--end::Svg Icon--></span>
                    @if($search)
                        <span class="text-lg text-dark mt-5">No results found for <strong>"{{ $search }}"</strong>.</span>
                    @else
                        <span class="text-lg text-dark mt-5">There are currently no transactions.</span>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>

