<div>
    @if (session()->has('message'))
        <div class="alert alert-success alert-styled-left alert-dismissible">
            <div>
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <span class="text-md">{{ session('message') }}</span>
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
                <div class="btn-group mr-2">
                    <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown"
                        aria-haspopup="true" aria-expanded="false">
                        Import / Export
                    </button>
                    <div class="dropdown-menu"
                        style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 36px, 0px);"
                        x-placement="bottom-start">
                        <a class="dropdown-item"
                            href="{{ route('items.export', ['brand' => $brand, 'section' => $section, 'category' => $category, 'selectedState' => $selectedState]) }}">
                            Export
                        </a>
                        <a class="dropdown-item" href="{{ route('items.importForm') }}">
                            Import
                        </a>
                        <a class="dropdown-item"
                            href="{{ route('items.exportBeginningInventoryItems', ['brand' => $brand, 'category' => $category, 'itemType' => $selectedState, 'section' => $section]) }}">
                            Export Items for Beginning Inventory
                        </a>
                        <a class="dropdown-item" href="{{ route('items.importBeginningInventoryForm') }}">
                            Import Beginning Inventory
                        </a>
                    </div>
                </div>
                <a href="{{ route('items.create') }}" class="btn btn-primary">
                    <i class="icon-l la la-plus" text-success mr-5></i>
                    Create Item
                </a>
            </div>
        </div>

        <div class="card-toolbar">
            <x-jet-dialog-modal wire:model="isModal">
                <x-slot name="title">
                    Update Name
                </x-slot>

                <x-slot name="content">
                    @include('livewire.items.edit-name')
                </x-slot>

            </x-jet-dialog-modal>
        </div>

        <div class="card-toolbar">
            <x-jet-dialog-modal wire:model="isPriceModal">
                <x-slot name="title">
                    Update Price
                </x-slot>

                <x-slot name="content">
                    @include('livewire.item.edit-price')
                </x-slot>

            </x-jet-dialog-modal>
        </div>

        <div class="card-body">
            <div class="row d-flex mb-5">
                <div class="col-md-3">
                    <div wire:ignore>
                        <div class="input-group">
                            <select wire:model="category" name="category" id="category"
                                class="form-control searchable-select">
                                <option value="All">All</option>
                                @foreach ($categories as $category)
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
                                @foreach ($brands as $brand)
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
                                @foreach ($sections as $section)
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
                            <select wire:model="selectedState" name="state" id="state"
                                class="form-control searchable-select">
                                <option value="All">All</option>
                                @foreach ($itemTypes as $itemType)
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
                                <input wire:model="search" type="text" class="form-control" name="searchItem"
                                    placeholder="Search for..." />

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
                        @if ($items->isNotEmpty())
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
                                    @foreach ($items as $item)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if (method_exists($item, 'thumbnails') && $item->thumbnails()->isNotEmpty())
                                                        <img src="{{ $item->thumbnails()->first()->thumbnail_url }}"
                                                            class="img-thumbnail text-center" style="height: 50px">
                                                    @else
                                                        <div class="symbol symbol-50 symbol-light-success">
                                                            <div class="symbol-label font-size-h5">
                                                                {{ strToUpper(substr($item->name, 0, 3)) }}
                                                            </div>
                                                        </div>
                                                    @endif
                                                    <div class="ml-3 d-flex">
                                                        <div>
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                {{ $item->name }}
                                                            </span>
                                                            <span class="text-muted font-weight-bold">
                                                                #{{ $item->id }}
                                                            </span>
                                                        </div>
                                                        <a wire:click="openEditModal({{ $item->id }})"
                                                            class="btn btn-sm btn-clean btn-icon"
                                                            style="cursor:pointer">
                                                            <i class="la la-edit text-primary"></i>
                                                        </a>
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
                                                @if ($item->category)
                                                    <div class="d-flex align-items-center">
                                                        <div class="ml-3">
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                <a
                                                                    href="{{ route('categories.show', $item->category->id) }}">
                                                                    {{ $item->category->name }}
                                                                </a>
                                                            </span>
                                                        </div>
                                                    </div>
                                                @endif
                                            </td>

                                            <td>
                                                @if ($item->brand)
                                                    <div class="d-flex align-items-center">
                                                        <div class="ml-3">
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                <a
                                                                    href="{{ route('brands.show', $item->brand->id) }}">
                                                                    {{ $item->brand->name }}
                                                                </a>
                                                            </span>
                                                        </div>
                                                    </div>
                                                @endif
                                            </td>

                                            <td>
                                                @if ($item->section)
                                                    <div class="d-flex align-items-center">
                                                        <div class="ml-3">
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                <a
                                                                    href="{{ route('sections.show', $item->section->id) }}">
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

                                                    @if ($item->item_type == 'Services' && $item->itemVariants->isNotEmpty())
                                                        @php
                                                            $itemVariantCount = 1;
                                                        @endphp

                                                        <i class="las la-plus text-primary fw-bold cursor-pointer"
                                                            data-toggle="tooltip"
                                                            title="@foreach ($item->itemVariants as $itemVariant) {{ $itemVariant->variant->name }} (@money($itemVariant->price ?? 0, 'PHP')) @if ($item->itemVariants->count() > 1 && $itemVariantCount < $item->itemVariants->count()) @php $itemVariantCount += 1; @endphp | @endif @endforeach"></i>
                                                    @endif

                                                    @if ($item->itemVariants->isEmpty())
                                                        <a wire:click="openPriceModal({{ $item->id }})"
                                                            class="btn btn-sm btn-clean btn-icon"
                                                            style="cursor:pointer">
                                                            <i class="la la-edit text-primary"></i>
                                                        </a>
                                                    @endif
                                                </span>
                                            </td>

                                            <td class="text-center">
                                                {{ $item->costing_method }}
                                            </td>

                                            <td class="text-right">
                                                <div wire:key="employee-schedule-{{ $item->id }}"
                                                    class="dropdown dropdown-inline">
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
                                                                <a href="{{ route('items.show', $item->id) }}"
                                                                    class="navi-link" style="cursor:pointer">
                                                                    <span class="navi-icon"><i
                                                                            class="la la-eye"></i></span>
                                                                    <span class="navi-text">Show</span>
                                                                </a>
                                                            </li>

                                                            <li class="navi-item">
                                                                <a wire:click="$emit('openModal', 'item.sizes.form', {{ json_encode(['itemId' => $item->id]) }})"
                                                                    class="navi-link cursor-pointer">
                                                                    <span class="navi-icon"><i
                                                                            class="la la-plus"></i></span>
                                                                    <span class="navi-text">Sizes</span>
                                                                </a>
                                                            </li>

                                                            <li class="navi-item">
                                                                <a href="{{ route('items.edit', $item->id) }}"
                                                                    class="navi-link" style="cursor:pointer">
                                                                    <span class="navi-icon"><i
                                                                            class="la la-pencil"></i></span>
                                                                    <span class="navi-text">Edit</span>
                                                                </a>
                                                            </li>

                                                            <li class="navi-item">
                                                                <a wire:click="confirm({{ $item->id }})"
                                                                    class="navi-link" style="cursor: pointer">
                                                                    <span class="navi-icon"><i
                                                                            class="la la-trash"></i></span>
                                                                    <span class="navi-text">Delete</span>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif

                        @if (method_exists($items, 'links'))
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
        $('#category').on('change', function(e) {
            @this.set('category', e.target.value);
        });
        $('#brand').on('change', function(e) {
            @this.set('brand', e.target.value);
        });
        $('#section').on('change', function(e) {
            @this.set('section', e.target.value);
        });
        $('#state').on('change', function(e) {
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
