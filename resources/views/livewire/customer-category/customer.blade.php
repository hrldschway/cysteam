<div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Customers
                </h3>
            </div>
        </div>
        <div class="card-body">
            <div class="w-100">
                <form action="" method="GET">
                    <div class="form-group">
                        <div class="input-group">
                            <input wire:model="searchQuery" type="text" class="form-control" name="searchWarehouseInventories"
                            value="{{ request()->get('searchWarehouseInventories') }}" placeholder="Search for..." />
                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="dataTables_wrapper dt-bootstrap4 no-footer d-flex flex-col">
                <div class="row">
                    <div class="col-sm-12 table-responsive">
                        <!--begin: Datatable-->
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                            <thead>
                                <th class="text-left">Customer</th>
                                <th class="text-left">Company</th>
                            </thead>
                            <tbody>
                                @foreach ($customers as $customer)
                                <tr>
                                    @switch(1)
                                        @case(config('modules.lending'))
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if($customer->file)
                                                        <a href="{{ $customer->file->url }}" target="_blank" class="img-thumbnail mr-3">
                                                            <img src="{{ $customer->file->url }}" class="rounded-sm" alt="image" style="
                                                                min-width: 40px;
                                                                max-width:40px;
                                                                min-height: 40px;
                                                                max-height:40px;
                                                                object-fit: cover;">
                                                        </a> 
                                                    @else
                                                        <div class="symbol symbol-50 symbol-light-success mr-3">
                                                            <div class="symbol-label text-md">
                                                                {{ getNameInitials($customer->name) }}
                                                            </div>
                                                        </div>
                                                    @endif
                                                    <div class="d-flex flex-col">
                                                        <span class="text-dark-75 line-height-sm d-block">
                                                            {{ $customer->name }}
                                                        </span>
                                                        <span class="text-muted font-weight-bold">
                                                            #{{ $customer->id }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
                                            @break
                                        @case(config('modules.retail'))
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if($customer->file)
                                                        <a href="{{ $customer->file->url }}" target="_blank" class="img-thumbnail mr-3">
                                                            <img src="{{ $customer->file->url }}" class="rounded-sm" alt="image" style="
                                                                min-width: 40px;
                                                                max-width:40px;
                                                                min-height: 40px;
                                                                max-height:40px;
                                                                object-fit: cover;">
                                                        </a> 
                                                    @else
                                                        <div class="symbol symbol-50 symbol-light-success mr-3">
                                                            <div class="symbol-label text-md">
                                                                {{ getNameInitials($customer->name) }}
                                                            </div>
                                                        </div>
                                                    @endif
                                                    <div class="d-flex flex-col">
                                                        <span class="text-dark-75 line-height-sm d-block">
                                                            {{ $customer->name }}
                                                        </span>
                                                        <span class="text-muted font-weight-bold">
                                                            #{{ $customer->id }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
                                            @break
                                        @default
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if($customer->file)
                                                        <a href="{{ $customer->file->url }}" target="_blank" class="img-thumbnail mr-3">
                                                            <img src="{{ $customer->file->url }}" class="rounded-sm" alt="image" style="
                                                                min-width: 40px;
                                                                max-width:40px;
                                                                min-height: 40px;
                                                                max-height:40px;
                                                                object-fit: cover;">
                                                        </a> 
                                                    @else
                                                        <div class="symbol symbol-50 symbol-light-success mr-3">
                                                            <div class="symbol-label text-md">
                                                                {{ getNameInitials($customer->personnel_name) }}
                                                            </div>
                                                        </div>
                                                    @endif
                                                    <div class="d-flex flex-col">
                                                        <span class="text-dark-75 line-height-sm d-block">
                                                            {{ $customer->personnel_name }}
                                                        </span>
                                                        <span class="text-muted font-weight-bold">
                                                            #{{ $customer->id }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
                                    @endswitch
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $customer->company }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @if(method_exists($customers, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $customers->links() }}
                        </div>
                        @endif
                        <!--end: Datatable-->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
