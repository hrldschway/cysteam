<div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title d-flex justify-content-between">
                <h3 class="card-label">
                    Salesperson Target Sales
                </h3>
            </div>
            <div class="card-toolbar">
                <button class="btn btn-sm btn-primary"
                wire:click="$emit('openModal', 'salespersons.target-sales.form')">
                    <i class="flaticon-add icon-md"></i>
                    Add Target Sales
                </button>
            </div>
        </div>

        <div class="card-body pt-5">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="w-100 d-flex align-items-center">
                        <div class="form-group mb-0 mr-5" style="width: 100%">
                            <div class="input-group">
                                <input wire:model="search" type="search" class="form-control" name="search" placeholder="Search for..."/>
                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div wire:loading class="col-md-12 mt-8">
                        <div class="w-100 d-flex justify-content-center align-items-center">
                            <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                            <span class="text-dark-75 text-xl">Loading...</span>
                        </div>
                    </div>
                    <div wire:loading.remove class="col-md-12">
                        @if ($salespersonTargetSales->isNotEmpty())
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <th>Salesperson</th>
                                    <th>Month</th>
                                    <th>Target Amount</th>
                                    <th>Actual Amount</th>
                                    <th>Updated At</th>
                                    <th>Progress</th>
                                    <th></th>
                                </thead>
                                <tbody>
                                    @foreach ($salespersonTargetSales as $salespersonTargetSale)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <a href="{{ route('salespersons.dashboard', $salespersonTargetSale->salesperson_id) }}" class="d-flex align-items-center">
                                                        @if ($salespersonTargetSale->salesperson->user->file)
                                                            <img src="{{ $salespersonTargetSale->salesperson->user->file->url }}"
                                                                class="img-thumbnail img-fluid text-center" 
                                                                    style="min-height: 50px; max-height: 50px; min-width: 50px; max-width: 50px; background-size: cover; background-position: center;">
                                                        @else
                                                            <div class="symbol symbol-50 symbol-light-success">
                                                                <div class="symbol-label font-size-h5">
                                                                    {{ getNameInitials($salespersonTargetSale->salesperson->user->name) }}
                                                                </div>
                                                            </div>
                                                        @endif
                                                        <div class="ml-3 d-flex">
                                                            <div>
                                                                <span class="text-primary font-weight-bold line-height-sm d-block pb-2">
                                                                    {{ $salespersonTargetSale->salesperson->user->name }}
                                                                </span>
                                                                <span class="text-muted font-weight-bold">
                                                                    #{{ $salespersonTargetSale->salesperson->id }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </a>
                                                </div>
                                            </td>
                                            <td>
                                                {{ date('F, Y', strtotime($salespersonTargetSale->month)) }}
                                            </td>
                                            <td>
                                                @money($salespersonTargetSale->target_amount, 'PHP')
                                            </td>
                                            <td>
                                                @money($salespersonTargetSale->actual_amount, 'PHP')
                                            </td>
                                            <td>
                                                {{ date('F j, Y', strtotime($salespersonTargetSale->updated_at)) }}
                                            </td>
                                            <td>
                                                <div class="d-flex flex-col">
                                                    <span class="text-sm">{{ floatval(number_format($salespersonTargetSale->actual_amount / $salespersonTargetSale->target_amount * 100, 2)) }}%</span>
                                                    <div class="progress progress-xs mt-1 bg-success-o-60">
                                                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $salespersonTargetSale->actual_amount / $salespersonTargetSale->target_amount * 100 }}%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-right">
                                                <div class="dropdown dropdown-inline">
                                                    <a href="#"
                                                        class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
                                                        data-toggle="dropdown" aria-haspopup="true"
                                                        aria-expanded="true">
                                                        <i class="ki ki-bold-more-ver"></i>
                                                    </a>
                                                    <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right"
                                                        style="">
                                                        <ul class="navi navi-hover">
                                                            <li class="navi-item">
                                                                <a href="{{ route('salespersonTargetSales.show', $salespersonTargetSale->id) }}"
                                                                    class="navi-link">

                                                                    <span class="navi-icon"><i
                                                                            class="la la-eye"></i></span>
                                                                    <span class="navi-text">View Details</span>
                                                                </a>
                                                            </li>

                                                            <li class="navi-item">
                                                                <a wire:click="$emit('openModal', 'salespersons.target-sales.form', {{ json_encode(['salespersonTargetSaleId' => $salespersonTargetSale->id]) }})"
                                                                    class="navi-link cursor-pointer">
                                                                    <span class="navi-icon"><i
                                                                            class="la la-pencil"></i></span>
                                                                    <span class="navi-text">Edit</span>
                                                                </a>
                                                            </li>

                                                            <li class="navi-item">
                                                                <a wire:click="delete({{ $salespersonTargetSale->id }})"
                                                                    class="btn-delete-employee-schedule navi-link"
                                                                    style="cursor: pointer">
                                                                    <span class="navi-icon"><i
                                                                            class="la la-trash"></i></span>
                                                                    <span class="navi-text">Delete</span>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                {{-- <div class="d-flex justify-content-end align-items-center">
                                                    <a href="{{ route('salespersonTargetSales.show', $salespersonTargetSale->id) }}"
                                                        class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" title="View target sale details" data-toggle="tooltip">
                                                        <span class="svg-icon svg-icon-primary svg-icon-lg"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                <rect x="0" y="0" width="24" height="24"/>
                                                                <path d="M3,12 C3,12 5.45454545,6 12,6 C16.9090909,6 21,12 21,12 C21,12 16.9090909,18 12,18 C5.45454545,18 3,12 3,12 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                                <path d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z" fill="#000000" opacity="0.3"/>
                                                            </g>
                                                        </svg><!--end::Svg Icon--></span>
                                                    </a>
                                                    <a wire:click="$emit('openModal', 'salespersons.target-sales.form', {{ json_encode(['salespersonTargetSaleId' => $salespersonTargetSale->id]) }})"
                                                        class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" title="Update target sale" data-toggle="tooltip">
                                                        <span class="svg-icon svg-icon-primary svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                <rect x="0" y="0" width="24" height="24"/>
                                                                <path d="M12.2674799,18.2323597 L12.0084872,5.45852451 C12.0004303,5.06114792 12.1504154,4.6768183 12.4255037,4.38993949 L15.0030167,1.70195304 L17.5910752,4.40093695 C17.8599071,4.6812911 18.0095067,5.05499603 18.0083938,5.44341307 L17.9718262,18.2062508 C17.9694575,19.0329966 17.2985816,19.701953 16.4718324,19.701953 L13.7671717,19.701953 C12.9505952,19.701953 12.2840328,19.0487684 12.2674799,18.2323597 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.701953, 10.701953) rotate(-135.000000) translate(-14.701953, -10.701953) "/>
                                                                <path d="M12.9,2 C13.4522847,2 13.9,2.44771525 13.9,3 C13.9,3.55228475 13.4522847,4 12.9,4 L6,4 C4.8954305,4 4,4.8954305 4,6 L4,18 C4,19.1045695 4.8954305,20 6,20 L18,20 C19.1045695,20 20,19.1045695 20,18 L20,13 C20,12.4477153 20.4477153,12 21,12 C21.5522847,12 22,12.4477153 22,13 L22,18 C22,20.209139 20.209139,22 18,22 L6,22 C3.790861,22 2,20.209139 2,18 L2,6 C2,3.790861 3.790861,2 6,2 L12.9,2 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                            </g>
                                                        </svg><!--end::Svg Icon--></span>
                                                    </a>
                                                    <a wire:click="delete({{ $salespersonTargetSale->id }})"
                                                        class="btn btn-icon btn-light btn-hover-danger btn-sm mx-1" title="Delete target sale" data-toggle="tooltip">
                                                        <span class="svg-icon svg-icon-danger svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                <rect x="0" y="0" width="24" height="24"/>
                                                                <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"/>
                                                                <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"/>
                                                            </g>
                                                        </svg><!--end::Svg Icon--></span>
                                                    </a>
                                                </div> --}}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="w-100 d-flex justify-content-center">
                                <div class="d-flex flex-col align-items-center">
                                    <span class="svg-icon svg-icon-primary svg-icon-8x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24"/>
                                            <path d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z" fill="#000000" opacity="0.3"/>
                                            <path d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z" fill="#000000"/>
                                        </g>
                                    </svg><!--end::Svg Icon--></span>
                                    @if ($search)
                                        <span class="text-lg text-dark mt-5">There are no results for <strong>"{{ $search }}"</strong>.</span>
                                    @else
                                        <span class="text-lg text-dark mt-5">There are currently no target sales.</span>
                                    @endif
                                </div>
                            </div>
                        @endif
                        @if(method_exists($salespersonTargetSales, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $salespersonTargetSales->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        renderCategorySelect();

        function renderCategorySelect()
        {
            $('#filter-customer-category').select2({
                placeholder: 'Select customer category.',
                width: '220px',
                allowClear: true,
                ajax: {
                    url: "{{ route('salespersons.filterByCustomerCategories') }}",
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function (data) {
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });

            $('#filter-customer-category').on('change', function(e) {
                @this.set('selectedCustomerCategory', e.target.value);
            });
        }
    });
</script>
