<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title w-100 d-flex justify-content-between">
            <h3 class="card-label">
                Amortization Schedule
            </h3>

            @if ($loan->loanApplication && $loan->loanApplication->approved_amount)
                <div class="dropdown dropdown-inline">
                    <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown"
                        aria-haspopup="true" aria-expanded="true">
                        <i class="ki ki-bold-more-ver"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                        <ul class="navi navi-hover">
                            <li class="navi-item">
                                <a href="{{ route('loans.createAmortization', [$loan->borrower->id, $loan->id]) }}"
                                    class="navi-link cursor-pointer" title="Edit claim">
                                    <span class="navi-icon mr-1">
                                        <i class="flaticon-add icon-md"></i>
                                    </span>
                                    <span class="navi-text">
                                        Create Amortization
                                    </span>
                                </a>
                            </li>
                            @if ($loanAmortizationSchedules->isNotEmpty())
                                <li class="navi-item">
                                    <a href="{{ route('loans.printAmortizationSchedule', $loan->id) }}"
                                        class="navi-link cursor-pointer" title="Edit claim">
                                        <span class="navi-icon mr-1">
                                            <i class="la la-print"></i>
                                        </span>
                                        <span class="navi-text">Print</span>
                                    </a>
                                </li>

                                <li class="navi-item">
                                    <a href="{{ route('loans.amortizationScheduleExport', $loan->id) }}" target="_blank"
                                        class="navi-link cursor-pointer" title="Export">
                                        <span class="navi-icon mr-1">
                                            <i class="la la-file-export"></i>
                                        </span>
                                        <span class="navi-text">
                                            Export File
                                        </span>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <div class="card-body pt-0">
        @if ($loanAmortizationSchedules->isNotEmpty())
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 overflow-x-auto">
                        <!--begin: Datatable-->
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline table-head-bg">
                            <thead>
                                <tr>
									<th style="padding-left: 13px !important">ID</th>
                                    <th>Due Date</th>
                                    <th>Principal</th>
                                    <th>Interest</th>
                                    <th>VAT</th>
                                    <th class="whitespace-no-wrap">Total Payment</th>
                                    <th class="text-right whitespace-no-wrap" style="padding-right: 13px !important">
                                        Running Balance</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($loanAmortizationSchedules as $amortizationSchedule)
                                    <tr>
										<td class="whitespace-no-wrap" style="padding-left: 13px !important">
                                            <span class="text-dark-75 line-height-md d-block">
                                                {{ $amortizationSchedule->id }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-dark-75 line-height-md d-block">
                                                {{ date('F j, Y', strtotime($amortizationSchedule->due_date)) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-dark-75 line-height-md d-block">
                                                @money($amortizationSchedule->principal_amount ?? 0, 'PHP')
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-dark-75 line-height-md d-block">
                                                {{ $amortizationSchedule->interest }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-dark-75 line-height-md d-block">
                                                {{ $amortizationSchedule->vat }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-dark-75 line-height-md d-block">
                                                @money($amortizationSchedule->total_payment ?? 0, 'PHP')
                                            </span>
                                        </td>
                                        <td class="text-right" style="padding-right: 13px !important">
                                            <span class="text-dark-75 line-height-md d-block">
                                                @money($amortizationSchedule->running_balance ?? 0, 'PHP')
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            @if ($collectionTransactionExists[$amortizationSchedule->id] ?? false)
                                                <a href="{{ route('loans.repayment', $amortizationSchedule->id) }}" 
                                                   class="btn btn-sm btn-primary">
                                                    Pay Now
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @if (method_exists($loanAmortizationSchedules, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $loanAmortizationSchedules->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @else
            <div class="w-100 d-flex justify-content-center">
                <div class="d-flex flex-col align-items-center">
                    <span class="svg-icon svg-icon-primary svg-icon-8x">
                        <!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg
                            xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                            height="24px" viewBox="0 0 24 24" version="1.1">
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
                    <span class="text-lg text-dark mt-5">No amortization schedules created yet.</span>
                </div>
            </div>
        @endif
    </div>
</div>
