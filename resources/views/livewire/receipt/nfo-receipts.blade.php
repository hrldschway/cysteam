<div>
    @if($receipts->isNotEmpty())
        <div class="mb-5">
            <table id="kt_card_3" class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                <thead>
                    <th style="width: 25%">
                        <div class="d-flex align-items-center">
                            <span wire:click="displayReceipts" class="cursor-pointer text-muted">
                                <i wire:loading.remove wire:attr="displayReceipts" class="ki ki-arrow-{{ $isDisplay ? 'down' : 'next' }} mr-2"></i>
                                <span wire:loading wire:target="displayReceipts" class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="margin-right: 8px;"></span>
                            </span>
                            <span class="label label-md label-success label-inline whitespace-no-wrap">
                                {{ $nfoState }}
                            </span>
                        </div>
                    </th>
                    @if($isDisplay)
                        <th style="width: 16%">
                            DR/SI Number
                        </th>
                        <th style="width: 23%">
                            Customer
                        </th>
                        <th style="width: 16%">
                            Total Sales
                        </th>
                        <th style="width: 13%">
                            Payment Type
                        </th>
                        <th style="width: 7%"></th>
                    @endif
                </thead>
                @if($isDisplay)
                    <tbody>
                        @foreach ($receipts as $receipt)
                            <tr>
                                <td>{{ $receipt->reference_number }}</td>
                                <td>
                                    @if ($receipt->dr_number)
                                        DR #{{ $receipt->dr_number }}
                                    @elseif ($receipt->si_number)
                                        SI #{{ $receipt->si_number }}
                                    @endif    
                                </td>
                                <td>
                                    @if($receipt->customer)
                                        <a href="{{ route('customers.show', $receipt->customer->id) }}" target="_blank">
                                            {{ $receipt->customer->name }}
                                        </a>
                                    @endif
                                </td>
                                <td>
                                    @money($receipt->total_sales, 'PHP')
                                </td>
                                <td>
                                    {{ $receipt->payment_type }}
                                </td>
                                <td class="text-right">
                                    <div class="d-flex justify-content-end align-items-center">
                                        @can('carts_show')
                                            <a href="{{ route('reports.receiptDetail', $receipt->id) }}" target="_blank"
                                                class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" title="View receipt details" data-toggle="tooltip">
                                                <span class="svg-icon svg-icon-primary svg-icon-lg"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                    <rect x="0" y="0" width="24" height="24"/>
                                                    <path d="M3,12 C3,12 5.45454545,6 12,6 C16.9090909,6 21,12 21,12 C21,12 16.9090909,18 12,18 C5.45454545,18 3,12 3,12 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                    <path d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z" fill="#000000" opacity="0.3"/>
                                                </g>
                                                </svg><!--end::Svg Icon--></span>
                                            </a>
                                        @endcan
                                        <a href="{{ route('networkFlowOperations.index', ['cart' => $receipt->id]) }}" target="_blank"
                                            class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" title="View network flow operations" data-toggle="tooltip">
                                            <span class="svg-icon svg-icon-primary svg-icon-lg"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                    <polygon points="0 0 24 0 24 24 0 24"/>
                                                    <path d="M8,7 C7.44771525,7 7,6.55228475 7,6 C7,5.44771525 7.44771525,5 8,5 L16,5 C18.209139,5 20,6.790861 20,9 C20,11.209139 18.209139,13 16,13 L8,13 C6.8954305,13 6,13.8954305 6,15 C6,16.1045695 6.8954305,17 8,17 L17,17 C17.5522847,17 18,17.4477153 18,18 C18,18.5522847 17.5522847,19 17,19 L8,19 C5.790861,19 4,17.209139 4,15 C4,12.790861 5.790861,11 8,11 L16,11 C17.1045695,11 18,10.1045695 18,9 C18,7.8954305 17.1045695,7 16,7 L8,7 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                    <path d="M9.79289322,3.79289322 C10.1834175,3.40236893 10.8165825,3.40236893 11.2071068,3.79289322 C11.5976311,4.18341751 11.5976311,4.81658249 11.2071068,5.20710678 L8.20710678,8.20710678 C7.81658249,8.59763107 7.18341751,8.59763107 6.79289322,8.20710678 L3.79289322,5.20710678 C3.40236893,4.81658249 3.40236893,4.18341751 3.79289322,3.79289322 C4.18341751,3.40236893 4.81658249,3.40236893 5.20710678,3.79289322 L7.5,6.08578644 L9.79289322,3.79289322 Z" fill="#000000" fill-rule="nonzero" transform="translate(7.500000, 6.000000) rotate(-270.000000) translate(-7.500000, -6.000000) "/>
                                                    <path d="M18.7928932,15.7928932 C19.1834175,15.4023689 19.8165825,15.4023689 20.2071068,15.7928932 C20.5976311,16.1834175 20.5976311,16.8165825 20.2071068,17.2071068 L17.2071068,20.2071068 C16.8165825,20.5976311 16.1834175,20.5976311 15.7928932,20.2071068 L12.7928932,17.2071068 C12.4023689,16.8165825 12.4023689,16.1834175 12.7928932,15.7928932 C13.1834175,15.4023689 13.8165825,15.4023689 14.2071068,15.7928932 L16.5,18.0857864 L18.7928932,15.7928932 Z" fill="#000000" fill-rule="nonzero" transform="translate(16.500000, 18.000000) scale(1, -1) rotate(270.000000) translate(-16.500000, -18.000000) "/>
                                                </g>
                                            </svg><!--end::Svg Icon--></span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                @endif
            </table>
            @if(method_exists($receipts, 'links') && $isDisplay)
                <div class="d-flex justify-content-center">
                    {{ $receipts->links() }}
                </div>
            @endif
        </div>
    @endif
</div>
