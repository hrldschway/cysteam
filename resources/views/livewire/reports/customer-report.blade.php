<div>
    <div class="d-flex justify-content-end mr-5">
        <a class="btn btn-primary m-2 float-right" href="
        {{ route('reports.exportCustomersReport', [
                'filter' => $filter,
                'start' => $startDate,
                'end' => $endDate,
                'supplierId' => $selectedSupplier,
                'salesPersonId' => $selectedSalesperson
            ]) }}">
            <i class="icon-xl la la-download"></i> Export
        </a>
    </div>
    <div class="card card-custom mb-10 mt-5">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <div class="input-group">
                    <input wire:model="search" type="text" class="form-control" placeholder="Search for..."/>
    
                    <div class="input-group-append">
                        <span class="input-group-text" type="submit">Search</span>
                    </div>
                </div>
            </div>
        </div>
    
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Customer Report
                </h3>
            </div>
            
            <div class="card-toolbar">
                <div wire:ignore>
                    <div class="input-group">
                        <select wire:model="selectedSupplier" name="supplier" id="supplier" class="form-control searchable-select">
                            <option value="All">All</option>
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                            @endforeach
                        </select>
                        
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">Supplier<i class="la la-filter"></i></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-toolbar">
                <div wire:ignore>
                    <div class="input-group w-100">
                        <select wire:model="selectedSalesperson" name="selectedSalesperson" id="selectedSalesperson"
                            class="form-control searchable-select">
                            <option value="All">All</option>
                            @foreach ($salespersons as $salesperson)
                                <option value="{{ $salesperson->id }}">{{ $salesperson->name }}</option>
                            @endforeach
                        </select>

                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">
                                Salesperson <i class="la la-filter"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Company</th>
                                    <th>Personnel Name</th>
                                    <th>Extension Name</th>
                                    <th>Total Gross Sales</th>
                                    <th></th>
                                </tr>
                            </thead>
    
                            <tbody>
                                @foreach($customers as $customer)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">
                                                        {{ strToUpper(substr($customer->company, 0, 3)) }}
                                                    </div>
                                                </div>
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        <a href="{{ route('customers.show', $customer->id) }}">
                                                            {{ $customer->company }}
                                                        </a>
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $customer->personnel_name }}
                                            </span>
                                        </td>
    
                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $customer->extension_name }}
                                            </span>
                                        </td>
                                        
                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                @money($customer->total_gross_sales ?? 0, 'PHP')
                                            </span>
                                        </td>

                                        <td>
                                            <a href="{{ route('reports.customerReportDetails', [
                                                    'start' => $startDate,
                                                    'end' => $endDate,
                                                    'supplier' => $selectedSupplier,
                                                    'salesPerson' => $selectedSalesperson,
                                                    $customer->id
                                                ]) }}">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    <i class="la la-eye"></i>
                                                </span>
                                            </a>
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
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $('#supplier').on('change', function (e) {
            @this.set('selectedSupplier', e.target.value);
        });
    </script>
    <script>
        $('#selectedSalesperson').on('change', function(e) {
            @this.set('selectedSalesperson', e.target.value);
        });
    </script>
@endpush