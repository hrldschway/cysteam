<div class="row">
    <div class="col-6">
        <div class="form-group">
            <div class="input-group">
                <input wire:model="searchQuery" type="text" class="form-control" placeholder="Search for..." />
                <div class="input-group-append">
                    <button class="btn btn-secondary" type="submit">Search</button>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6">
        <a href="{{ route('pricings.create') }}" class="btn btn-primary font-weight-bolder float-right">
            <i class="icon-xl la la-plus" text-success mr-5></i> Create Pricing
        </a>
    </div>

    <div class="col-12">
        <div class="card card-custom mb-10 mt-5">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Pricing
                    </h3>
                </div>
            </div>

            <div class="card-body">
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <!--begin: Datatable-->
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Total Items</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($pricings as $pricing)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">
                                                        {{ strToUpper(substr($pricing->name, 0, 3)) }}
                                                    </div>
                                                </div>
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $pricing->name }}
                                                    </span>
                                                    <span class="text-muted font-weight-bold">
                                                        #{{ $pricing->id }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $pricing->pricingItems->count() }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-right">
                                            <a href="{{ route('pricings.show', $pricing->id) }}"
                                                class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <!--end: Datatable-->

                            @if(method_exists($pricings, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $pricings->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>