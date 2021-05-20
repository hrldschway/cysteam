<div>
    @if(auth()->user()->isSuperAdmin())
    <div class="row">
        <div class="col-lg-12">
            @if(auth()->user()->isSuperAdmin())
                <a class="btn btn-primary font-weight-bolder m-2 float-right" href="{{ route('items.export') }}">
                    <i class="icon-xl la la-download"></i> Export
                </a>

                <a class="btn btn-primary font-weight-bolder m-2 float-right" href="{{ route('items.importForm') }}">
                    <i class="icon-xl la la-upload"></i> Import
                </a>
            @endif
        </div>
    </div>
    @endif

    <div class="card card-custom mb-10 mt-5">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Item
                </h3>
            </div>
            <div class="card-toolbar">
                <!--begin::Button-->
                <a href="{{ route('items.create') }}" class="btn btn-primary font-weight-bolder">
                    <i class="icon-xl la la-plus" text-success mr-5></i> Create Item
                </a>
                <!--end::Button-->
            </div>
        </div>

        <div class="card-body">
            <div class="row justify-content-end">
                <div class="w-100">
                    <form action="" method="GET">
                        <div class="form-group">
                            <div class="input-group">
                                <input wire:model="search" type="text" class="form-control" name="searchItem" placeholder="Search for..." />

                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        @if($items->isNotEmpty())
                        <!--begin: Datatable-->
                        <table
                            class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Item Code</th>
                                    <th>Category</th>
                                    <th>Brand</th>
                                    <th>Section</th>
                                    <th class="text-center">Price</th>
                                    <th class="text-center">Costing Method</th>
                                    <th class="text-right"></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($items as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if((method_exists($item, 'thumbnails') && $item->thumbnails()->isNotEmpty()))
                                            <img src="{{ $item->thumbnails()->first()->thumbnail_url }}"
                                                class="img-thumbnail text-center" style="height: 50px">
                                            @else
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">
                                                    {{ strToUpper(substr($item->name, 0, 3)) }}
                                                </div>
                                            </div>
                                            @endif
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $item->name }}
                                                </span>
                                                <span class="text-muted font-weight-bold">
                                                    #{{ $item->id }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $item->item_code }}
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        @if($item->category)
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    <a href="{{ route('categories.show', $item->category->id) }}">
                                                        {{ $item->category->name }}
                                                    </a>
                                                </span>
                                            </div>
                                        </div>
                                        @endif
                                    </td>

                                    <td>
                                        @if($item->brand)
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    <a href="{{ route('brands.show', $item->brand->id) }}">
                                                        {{ $item->brand->name }}
                                                    </a>
                                                </span>
                                            </div>
                                        </div>
                                        @endif
                                    </td>

                                    <td>
                                        @if($item->section)
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    <a href="{{ route('sections.show', $item->section->id) }}">
                                                        {{ $item->section->name }}
                                                    </a>
                                                </span>
                                            </div>
                                        </div>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                            @money($item->price ?? 0, 'PHP')
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        {{ $item->costing_method }}
                                    </td>

                                    <td class="text-right">
                                        <div class="d-inline-flex">
                                            <a href="{{ route('items.show', $item->id) }}"
                                                class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-eye"></i>
                                            </a>
                                            <a href="{{ route('items.edit', $item->id) }}"
                                                class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-edit"></i>
                                            </a>
                                            <button wire:click="confirm({{ $item->id }})" class="btn btn-sm btn-clean btn-icon" type="submit">
                                                <i class="la la-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <!--end: Datatable-->
                        @endif

                        @if(method_exists($items, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $items->links() }}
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
        window.addEventListener('swal:confirm', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete item!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDelete(event.detail.itemId);
                    Swal.fire(
                        "Confirmed!",
                        "Item was deleted!",
                        "success"
                    );
                }
            });
        });
    </script>
@endpush