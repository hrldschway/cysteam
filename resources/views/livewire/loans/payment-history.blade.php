<div>
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <p class="card-label">
                    Payment History (Monthly View)
                </p>
            </div>
        </div>

        <div class="card-body">
            @if ($payments['payments']->isNotEmpty())
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table
                                    class="table table-borderless table-vertical-center table-head-custom table-head-bg">
                                    <thead>
                                        <th>Year</th>
                                        <th>Month</th>
                                        <th>Principal</th>
                                        <th>Interest</th>
                                        <th>VAT</th>
                                        <th>Penalty</th>
                                        <th>Total Amount</th>
                                        <th>&nbsp;</th>
                                    </thead>
                                    <tbody>
                                        @foreach ($payments['payments'] as $payment)
                                            <tr>
                                                <td>
                                                    <span class="d-block font-weight-bold whitespace-no-wrap">
                                                        {{ $payment->amortization_year }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="d-block font-weight-bold">
                                                        {{ date('F', strtotime($payment->amortization_month)) }}
                                                    </span>
                                                </td>

                                                <td>
                                                    <span class="d-block font-weight-bold">
                                                        @money($payment->total_principal ?? 0, 'PHP')
                                                    </span>
                                                </td>

                                                <td>
                                                    <span class="d-block font-weight-bold">
                                                        @money($payment->total_interest ?? 0, 'PHP')
                                                    </span>
                                                </td>

                                                <td>
                                                    <span class="d-block font-weight-bold">
                                                        @money($payment->total_vat ?? 0, 'PHP')
                                                    </span>
                                                </td>

                                                <td>
                                                    <span class="d-block font-weight-bold">
                                                        @money($payment->total_penalty ?? 0, 'PHP')
                                                    </span>
                                                </td>

                                                <td>
                                                    <span class="d-block font-weight-bold">
                                                        @money($payment->total_principal + $payment->total_interest + $payment->total_vat + $payment->total_penalty ?? 0, 'PHP')
                                                    </span>
                                                </td>

                                                <td>
                                                    <a wire:click="$emit('openModal', 'payments.edit-payment-date', {{ json_encode(['amortizationId' => $payment->amortization_id]) }})"
                                                        class="btn btn-sm btn-icon-primary" data-toggle="tooltip"
                                                        data-title="Edit Payment Date">
                                                        <i class="la la-edit"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach

                                        @if ($overDuePayments->isNotEmpty())
                                            <tr>
                                                <td colspan="7">
                                                    <hr />
                                                </td>
                                            </tr>
                                        @endif

                                        @foreach ($overDuePayments as $overDuePayment)
                                            <tr>
                                                <td>
                                                    <span class="d-block font-weight-bold whitespace-no-wrap">
                                                        {{ $overDuePayment->amortization_year }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="d-block font-weight-bold">
                                                        {{ $overDuePayment->amortization_month }}
                                                    </span>
                                                </td>

                                                <td>
                                                    <span class="d-block font-weight-bold">
                                                        @money($overDuePayment->total_principal ?? 0, 'PHP')
                                                    </span>
                                                </td>

                                                <td>
                                                    <span class="d-block font-weight-bold">
                                                        @money($overDuePayment->total_interest ?? 0, 'PHP')
                                                    </span>
                                                </td>

                                                <td>
                                                    <span class="d-block font-weight-bold">
                                                        @money($overDuePayment->total_vat ?? 0, 'PHP')
                                                    </span>
                                                </td>

                                                <td>
                                                    <span class="d-block font-weight-bold">
                                                        @money($overDuePayment->total_penalty ?? 0, 'PHP')
                                                    </span>
                                                </td>

                                                <td>
                                                    <span class="d-block font-weight-bold">
                                                        @money($overDuePayment->total_payment ?? 0, 'PHP')
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach

                                        <tr>
                                            <th colspan="2">
                                                TOTAL
                                            </th>
                                            <th>
                                                @money($payments['totals']['total_principal'] + $overDuePayments->sum('total_principal') ?? 0, 'PHP')
                                            </th>
                                            <th>
                                                @money($payments['totals']['total_interest'] + $overDuePayments->sum('total_interest') ?? 0, 'PHP')
                                            </th>
                                            <th>
                                                @money($payments['totals']['total_vat'] + $overDuePayments->sum('total_vat') ?? 0, 'PHP')
                                            </th>
                                            <th>
                                                @money($payments['totals']['total_penalty'] + $overDuePayments->sum('total_penalty') ?? 0, 'PHP')
                                            </th>
                                            <th>
                                                @money($payments['totals']['total_payment'] + $overDuePayments->sum('total_payment') ?? 0, 'PHP')
                                            </th>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="w-100 d-flex justify-content-center">
                    <div class="d-flex flex-col align-items-center">
                        <span class="svg-icon svg-icon-primary svg-icon-8x">
                            <!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg
                                xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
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
                            <!--end::Svg Icon-->
                        </span>
                        <span class="text-lg text-dark mt-5">
                            There are currently no amortization payments.
                        </span>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
