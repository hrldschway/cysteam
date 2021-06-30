<div>
    <div class="d-flex justify-content-end mr-5">
        <a class="btn btn-primary font-weight-bolder m-2 float-right" href="
        {{ route('reports.exportSalesByCustomerCategory', 
            ['filter' => $filter, 'start' => $startDate, 'end' => $endDate, 'sortBy' => $sortBy]) }}
            ">
            <i class="icon-xl la la-download"></i> Export
        </a>
    </div>
    <div class="row d-flex justify-content-between w-100">
        <div class="col-12 d-flex justify-content-between">
            <div class="col-5">
                <div class="form-group">
                    <div class="input-group">
                        <input wire:model="search" type="text" 
                            class="form-control" placeholder="Search for...">
                        <div class="input-group-append">
                            <button class="btn btn-secondary" type="submit">Search</button>
                        </div>
                    </div>
                </div>
            </div>
    
            <div class="col-4">
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                        <label class="input-group-text" for="filterBy">Filter By</label>
                    </div>
                    <select wire:model="sortBy" class="custom-select" id="filterBy">
                        <option value="name">Name</option>
                        <option value="highest">Highest</option>
                        <option value="lowest">Lowest</option>
                    </select>
                </div>
            </div>
        </div>
    
        <div class="col-12">
            <div class="card table-responsive card-custom mb-10">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Sales By Customer Category
                        </h3>
                    </div>
                </div>
                <div class="card-body">
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-sm-12">
                                <!--begin: Datatable-->
                                <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                                    <thead>
                                        <tr>
                                            <th>Customer Category</th>
                                            <th>Total Sales</th>
                                        </tr>
                                    </thead>
    
                                    <tbody>
                                        @foreach ($customerCategories as $customerCategory)
                                            <tr>
                                                <td>
                                                    @if($customerCategory['id'])
                                                        <a href="{{ route('customerCategories.show', $customerCategory['id']) }}">
                                                            {{ $customerCategory['name'] }}
                                                        </a>
                                                    @else
                                                        <span>{{ $customerCategory['name'] }}</span>
                                                    @endif
                                                </td>
                                                <td>@money($customerCategory['sales'] ?? 0, 'PHP')</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <!--end: Datatable-->
    
                                @if(method_exists($customerCategories, 'links'))
                                    <div class="d-flex justify-content-center">
                                        {{ $customerCategories->links() }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>    
</div>