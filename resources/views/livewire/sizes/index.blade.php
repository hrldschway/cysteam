<div class="row">
    <div class="col-6">
        <div class="form-group">
            <div class="input-group">
                <input wire:model="search" type="text" class="form-control" placeholder="Search for..." />
                <div class="input-group-append">
                    <button class="btn btn-secondary" type="submit">Search</button>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6">
        <a href="{{ route('sizes.create') }}" class="btn btn-primary font-weight-bolder float-right">
            <i class="icon-xl la la-plus" text-success mr-5></i> Create Size
        </a>
    </div>

    <div class="col-12">
        <div class="card card-custom mb-10 mt-5">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Sizes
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
                                        <th class="text-center">Unit Of Measurement</th>
                                        <th class="text-center">Quantity</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($sizes as $size)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">
                                                        {{ strToUpper(substr($size->name, 0, 3)) }}
                                                    </div>
                                                </div>
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $size->name }}
                                                    </span>
                                                    <span class="text-muted font-weight-bold">
                                                        #{{ $size->id }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="text-center">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $size->unit_of_measurement }}
                                            </span>
                                        </td>

                                        <td class="text-center">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $size->quantity }}
                                            </span>
                                        </td>

                                        <td class="text-right">
                                            <a href="{{ route('sizes.show', $size->id) }}"
                                                class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <!--end: Datatable-->

                            @if(method_exists($sizes, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $sizes->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>