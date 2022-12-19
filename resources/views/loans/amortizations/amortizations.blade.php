<div class="card card-custom mb-10 mt-5">
    <div class="card-header flex-wrap">
        <div class="card-title w-100 d-flex justify-content-between">
            <h3 class="card-label">
                Amortizations
            </h3>
            <div class="dropdown dropdown-inline">
                <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                    <i class="ki ki-bold-more-ver"></i>
                </a>
    
                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                    <ul class="navi navi-hover">
                        <li class="navi-item">
                            <a href="{{ route('loans.createAmortization', [$loan->borrower->id, $loan->id]) }}" target="_blank"
                                class="navi-link cursor-pointer" title="Edit claim">
                                <span class="navi-icon mr-1"><i class="la la-plus"></i></span>
                                <span class="navi-text">Create Amortization</span>
                            </a>
                        </li>
                        <li class="navi-item">
                            <a href="{{ route('loans.printAmortizationSchedule', $loan->id) }}" target="_blank"
                                class="navi-link cursor-pointer" title="Edit claim">
                                <span class="navi-icon mr-1"><i class="la la-print"></i></span>
                                <span class="navi-text">Print</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    <!--begin: Datatable-->
                    <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th>Year</th>
                                <th>Month</th>
                                <th>Due Date</th>
                                <th>Principal</th>
                                <th>Interest</th>
                                <th>VAT</th>
                                <th>Total Payment</th>
                                <th class="text-right">Running Balance</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>
                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                        2022
                                    </span>
                                </td>
                                <td>
                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                        December
                                    </span>
                                </td>
                                <td>
                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                        {{ date('Y-m-d') }}
                                    </span>
                                </td>
                                <td>
                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                        @money(12345 ?? 0, 'PHP')
                                    </span>
                                </td>
                                <td>
                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                        5%
                                    </span>
                                </td>
                                <td>
                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                        4
                                    </span>
                                </td>
                                <td>
                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                        @money(123456 ?? 0, 'PHP')
                                    </span>
                                </td>
                                <td class="text-right">
                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                        @money(1456 ?? 0, 'PHP')
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                        2022
                                    </span>
                                </td>
                                <td>
                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                        December
                                    </span>
                                </td>
                                <td>
                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                        {{ date('Y-m-d') }}
                                    </span>
                                </td>
                                <td>
                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                        @money(12345 ?? 0, 'PHP')
                                    </span>
                                </td>
                                <td>
                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                        5%
                                    </span>
                                </td>
                                <td>
                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                        4
                                    </span>
                                </td>
                                <td>
                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                        @money(123456 ?? 0, 'PHP')
                                    </span>
                                </td>
                                <td class="text-right">
                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                        @money(1456 ?? 0, 'PHP')
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                        2022
                                    </span>
                                </td>
                                <td>
                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                        December
                                    </span>
                                </td>
                                <td>
                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                        {{ date('Y-m-d') }}
                                    </span>
                                </td>
                                <td>
                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                        @money(12345 ?? 0, 'PHP')
                                    </span>
                                </td>
                                <td>
                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                        5%
                                    </span>
                                </td>
                                <td>
                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                        4
                                    </span>
                                </td>
                                <td>
                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                        @money(123456 ?? 0, 'PHP')
                                    </span>
                                </td>
                                <td class="text-right">
                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                        @money(1456 ?? 0, 'PHP')
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    {{-- @if(method_exists($collaterals, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $collaterals->links() }}
                        </div>
                    @endif --}}
                </div>
            </div>
        </div>
    </div>
</div>
