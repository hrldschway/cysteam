<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Waybill
            </h3>
        </div>
        <div class="card-toolbar">
            {{-- Attach Waybill button --}}
            <a href="{{ route('inventories.attachWaybillForm', $inventory->id) }}" class="btn btn-primary font-weight-bolder m-2">
                <i class="icon-xl la la-plus" text-success mr-5></i> Attach Waybill
            </a>
            {{-- Attach Waybill button --}}
        </div>
    </div>

    {{-- Waybill List --}}
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    {{-- begin: Datatable --}}
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th>Transaction Number</th>
                                <th>Carrier</th>
                                <th>Shipper</th>
                                <th>Consignee</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($inventory->waybills as $waybill)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="symbol symbol-50 symbol-light-success">
                                            <div class="symbol-label font-size-h5">
                                                {{ strToUpper(substr($waybill->transaction_number, 0, 3)) }}</div>
                                        </div>
                                        <div class="ml-3">
                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                {{ $waybill->transaction_number }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="ml-3">
                                        <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                            {{ $waybill->carrier }}
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="ml-3">
                                        <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                            {{ $waybill->shipper }}
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="ml-3">
                                        <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                            {{ $waybill->consignee }}
                                        </span>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{-- end: Datatable --}}
                </div>
            </div>
        </div>
    </div>
    {{-- Waybill --}}

</div>
