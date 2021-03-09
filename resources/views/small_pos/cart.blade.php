@extends('layouts.admin_blank')

@section('content')
<div class="container3">
    <div class="kitchen">
        <div class="kitchen__header d-flex align-self-start">
            <div class="ml-8 kitchen__header-logo">
                <a href="{{ route('dashboard') }}" class="text-secondary pos__header-logo--name">
                    {{-- <span class="kitchen__header-logo--name-fine">
                        sprinty<span class="kitchen__header-logo--name-bold">digital
                        </span>
                    </span> --}}
                    <img src="{{ asset('images/logo/sd-logo-blue.png') }}" alt="" class="h-30 w-80">
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <!--begin: Datatable-->
        <div id="kt_datatable_2_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12 d-flex justify-self-center align-self-center">
                    <table
                        class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline collapsed"
                        id="kt_datatable_2" role="grid" aria-describedby="kt_datatable_2_info" style="width: 1149px;">
                        <thead>
                            <tr role="row">
                                <th class="sorting text-left" tabindex="0" aria-controls="kt_datatable_2" rowspan="1"
                                    colspan="1" style="width: 45px;" aria-sort="descending"
                                    aria-label="Order ID: activate to sort column ascending">
                                    Order No.
                                </th>
                                <th class="sorting text-center" tabindex="0" aria-controls="kt_datatable_2" rowspan="1" colspan="1"
                                    style="width: 65px;" aria-label="Country: activate to sort column ascending">
                                    Customer
                                </th>
                                <th class="sorting text-center" tabindex="0" aria-controls="kt_datatable_2" rowspan="1" colspan="1"
                                    style="width: 55px;" aria-label="Ship City: activate to sort column ascending">
                                    Amount
                                </th>
                                <th class="sorting text-center" tabindex="0" aria-controls="kt_datatable_2" rowspan="1" colspan="1"
                                    style="width: 68px;" aria-label="Ship Address: activate to sort column ascending">
                                    Status
                                </th>
                                <th class="sorting text-right" tabindex="0" aria-controls="kt_datatable_2" rowspan="1" colspan="1"
                                    style="width: 69px;" aria-label="Company Agent: activate to sort column ascending">
                                    Action
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td class="text-nowrap text-left">101</td>
                                <td class="text-nowrap text-center">Jane De Leon</td>
                                <td class="text-nowrap text-center">₱120.00</td>
                                <td class="text-nowrap text-center text-success">Done</td>
                                <td class="ml-50 text-right">
                                    <i class="fas fa-shopping-cart h-6 w-7 text-primary mr-5"></i>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-nowrap text-left">102</td>
                                <td class="text-nowrap text-center">Herald Jude</td>
                                <td class="text-nowrap text-center">₱120.00</td>
                                <td class="text-nowrap text-center text-danger">Pending</td>
                                <td class="ml-50 text-right">
                                    <i class="fas fa-shopping-cart h-6 w-7 text-primary mr-5"></i>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-nowrap text-left">103</td>
                                <td class="text-nowrap text-center">Chloe Moretz</td>
                                <td class="text-nowrap text-center">₱120.00</td>
                                <td class="text-nowrap text-center text-success">Done</td>
                                <td class="ml-50 text-right">
                                    <i class="fas fa-shopping-cart h-6 w-7 text-primary mr-5"></i>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-nowrap text-left">104</td>
                                <td class="text-nowrap text-center">EJ Fox</td>
                                <td class="text-nowrap text-center">₱120.00</td>
                                <td class="text-nowrap text-center text-danger">Pending</td>
                                <td class="ml-50 text-right">
                                    <i class="fas fa-shopping-cart h-6 w-7 text-primary mr-5"></i>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12 col-md-5">
                    <div class="dataTables_info" id="kt_datatable_2_info" role="status" aria-live="polite">Showing 1 to
                        10 of 50 entries</div>
                </div>
                <div class="col-sm-12 col-md-7 dataTables_pager">
                    <div class="dataTables_length" id="kt_datatable_2_length"><label>Display <select
                                name="kt_datatable_2_length" aria-controls="kt_datatable_2"
                                class="custom-select custom-select-sm form-control form-control-sm">
                                <option value="5">5</option>
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                            </select></label></div>
                    <div class="dataTables_paginate paging_simple_numbers" id="kt_datatable_2_paginate">
                        <ul class="pagination">
                            <li class="paginate_button page-item previous disabled" id="kt_datatable_2_previous"><a
                                    href="#" aria-controls="kt_datatable_2" data-dt-idx="0" tabindex="0"
                                    class="page-link"><i class="ki ki-arrow-back"></i></a></li>
                            <li class="paginate_button page-item active"><a href="#" aria-controls="kt_datatable_2"
                                    data-dt-idx="1" tabindex="0" class="page-link">1</a></li>
                            <li class="paginate_button page-item "><a href="#" aria-controls="kt_datatable_2"
                                    data-dt-idx="2" tabindex="0" class="page-link">2</a></li>
                            <li class="paginate_button page-item "><a href="#" aria-controls="kt_datatable_2"
                                    data-dt-idx="3" tabindex="0" class="page-link">3</a></li>
                            <li class="paginate_button page-item "><a href="#" aria-controls="kt_datatable_2"
                                    data-dt-idx="4" tabindex="0" class="page-link">4</a></li>
                            <li class="paginate_button page-item "><a href="#" aria-controls="kt_datatable_2"
                                    data-dt-idx="5" tabindex="0" class="page-link">5</a></li>
                            <li class="paginate_button page-item next" id="kt_datatable_2_next"><a href="#"
                                    aria-controls="kt_datatable_2" data-dt-idx="6" tabindex="0" class="page-link"><i
                                        class="ki ki-arrow-next"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!--end: Datatable-->
    </div>
</div>
@endsection
