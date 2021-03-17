<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Deliveries
            </h3>
        </div>
        {{-- <div class="card-toolbar">
            @if ($trucking->is_closed != 1)
                <a href="{{ route('truckingItems.create', $trucking->id) }}" class="btn btn-primary font-weight-bolder">
                    <i class="icon-xl la la-plus" text-success mr-5></i>New Item
                </a>
            @endif
        </div> --}}
    </div>

    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    {{-- @if ($batchDelivery->deliveries->isNotEmpty()) --}}
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Reference number</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($carts as $cart)
                                    <tr>
                                        {{-- <td>
                                            <div class="d-flex align-items-center">
                                                @if($delivery->customer && (method_exists($delivery->customer, 'thumbnails') && $delivery->customer->thumbnails()->isNotEmpty()))
                                                    <img src="{{ $delivery->customer->thumbnails()->first()->thumbnail_url }}" class="img-thumbnail text-center" style="height: 50px">
                                                @else
                                                    <div class="symbol symbol-50 symbol-light-success">
                                                        <div class="symbol-label font-size-h5">
                                                            {{ strToUpper(substr($delivery->customer->company, 0, 3)) }}
                                                        </div>
                                                    </div>
                                                @endif
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        <a href="{{ route('customers.show', $delivery->customer->id) }}">
                                                            {{ $delivery->customer->company }} - ({{ $delivery->customer->personnel_name }})
                                                        </a>
                                                    </span>
                                                </div>
                                            </div>
                                        </td> --}}
                                        <td class="text-center">
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $cart->reference_number }}
                                                    </span>
                                                </div>
                                            </div>
                                        {{-- </td>
                                        <td class="text-right">
                                            <a href="{{ route('deliveries.show', $delivery->id) }}" class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-eye"></i>
                                            </a>
                                        </td> --}}
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{-- <div class="d-flex justify-content-center">
                            {{ $batchDelivery->deliveries->links() }}
                        </div> --}}
                    {{-- @endif --}}
                </div>
            </div>
        </div>
    </div>
</div>