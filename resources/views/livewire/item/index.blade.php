<div>
    @if(auth()->user()->hasRole('Super Admin')) {{-- To update --}}
        <div class="row">
            <div class="col-12 d-flex flex-row-reverse">
                <a class="btn btn-primary mx-2" href="{{ route('items.export') }}">
                    <i class="icon-xl la la-download"></i> Export
                </a>
                <a class="btn btn-primary mx-2" href="{{ route('items.importForm') }}">
                    <i class="icon-xl la la-upload"></i> Import
                </a>
                <a class="btn btn-primary mx-2" href="{{ route('items.importBeginningInventoryForm') }}">
                    <i class="icon-xl la la-upload"></i> Import Beginning Inventory
                </a>
            </div>
        </div>
    @endif

    <div class="card card-custom mb-10 mt-5">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Items
                </h3>
            </div>
            <div class="card-toolbar">
                <!--begin::Button-->
                <a href="{{ route('items.create') }}" class="btn btn-primary">
                    <i class="icon-xl la la-plus" text-success mr-5></i> Create Item
                </a>
                <!--end::Button-->
            </div>
        </div>

        <div class="card-body">
            <div class="row d-flex mb-5">
                <div class="col-md-3">
                    <div wire:ignore>
                        <div class="input-group">
                            <select wire:model="category" name="category" id="category"
                                class="form-control searchable-select">
                                <option value="All">All</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">Category
                                    <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div wire:ignore>
                        <div class="input-group">
                            <select wire:model.lazy="brand" name="name" id="brand" 
                            class="form-control searchable-select">
                                <option>All</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">Brand<i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div wire:ignore>
                        <div class="input-group">
                            <select wire:model.lazy="section" name="name" id="section" 
                            class="form-control searchable-select">
                                <option>All</option>
                                @foreach($sections as $section)
                                    <option value="{{ $section->id }}">{{ $section->name }}</option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">Section<i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div wire:ignore>
                        <div class="input-group">
                            <select wire:model="selectedState" name="state" id="state" class="form-control searchable-select">
                                <option value="All">All</option>
                                @foreach($itemTypes as $itemType)
                                    <option value="{{ $itemType }}">{{ $itemType }}</option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit"><i class="la la-filter"></i>Type</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row px-3">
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
                                            @money($item->price_with_tax ?? 0, 'PHP')

                                            @if ($item->item_type == "Services" && $item->itemVariants->isNotEmpty())
                                                @php
                                                    $itemVariantCount = 1;
                                                @endphp
                                                
                                                <i class="las la-plus text-primary fw-bold cursor-pointer" data-toggle="tooltip" 
                                                    title="@foreach ($item->itemVariants as $itemVariant) {{ $itemVariant->variant->name }} (@money($itemVariant->price ?? 0, 'PHP')) @if ($item->itemVariants->count() > 1 && $itemVariantCount < $item->itemVariants->count()) @php $itemVariantCount += 1; @endphp | @endif @endforeach"></i>
                                            @endif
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
        $('#category').on('change', function (e) {
            @this.set('category', e.target.value);
        });
        $('#brand').on('change', function (e) {
            @this.set('brand', e.target.value);
        });
        $('#section').on('change', function (e) {
            @this.set('section', e.target.value);
        });
        $('#state').on('change', function (e) {
          @this.set('selectedState', e.target.value);
        });
    </script>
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
                }
            });
        });
    </script>
@endpush