<div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Top 10 Categories
                </h3>
            </div>

            <div class="card-toolbar">
                <a href="{{ route('supplierReports.allCategories', ['filter' => request()->filter, 'start' => request()->start,
                    'end' => request()->end]) }}" class="text-success font-weight-bold ml-5">VIEW ALL</a>
            </div>
        </div>
    
        <div class="card-body pt-0">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Name</th>
                                    <th>Total Sales</th>
                                </tr>
                            </thead>
    
                            <tbody>
                                @foreach($categories as $category)
                                    <tr>
                                        <td>
                                            {{ $category->number }}
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-40 symbol-light-success mr-3">
                                                    <div class="symbol-label text-md">
                                                        {{ getNameInitials($category->name) }}
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-col">
                                                    <span class="text-dark-75 line-height-sm d-block">
                                                        {{ $category->name }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        
                                        <td>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                @money($category->total_sales ?? 0, 'PHP')
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
    
                        @if(method_exists($categories, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $categories->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>