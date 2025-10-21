<div>
    <div class="row gutter-b">
        <div class="col-xl-4">
            <div class="card card-custom card-stretch">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="font-size-h3 font-weight-bolder">
                                {{ formattedNumber($itemGoods) }}
                            </div>
                            <div class="text-black-50 font-size-h6 font-weight-bold">
                                Goods
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="flaticon2-supermarket text-success icon-3x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card card-custom card-stretch">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="font-size-h3 font-weight-bolder">
                                {{ formattedNumber($itemServices) }}
                            </div>
                            <div class="text-black-50 font-size-h6 font-weight-bold">
                                Services
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="flaticon-tea-cup text-warning icon-3x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card card-custom card-stretch">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="font-size-h3 font-weight-bolder">
                                {{ formattedNumber($itemRentals) }}
                            </div>
                            <div class="text-black-50 font-size-h6 font-weight-bold">
                                Rental
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="flaticon2-writing text-primary icon-3x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-custom mb-10 mt-5">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Items
                </h3>
            </div>
            <div class="card-toolbar">
                <div class="btn-group mr-2">
                    <button type="button" class="btn btn-sm btn-primary dropdown-toggle" data-toggle="dropdown"
                        aria-haspopup="true" aria-expanded="false">
                        <i class="la la-upload -mr-2"></i>
                        <i class="la la-download"></i>
                        Import / Export
                    </button>
                    <div class="dropdown-menu"
                        style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, 36px, 0px);"
                        x-placement="bottom-start">
                        <a class="dropdown-item"
                            href="{{ route('items.export', ['brand' => $brand, 'section' => $section, 'category' => $category, 'selectedState' => $selectedType]) }}">
                            Export
                        </a>
                        <a class="dropdown-item" href="{{ route('items.importForm') }}">
                            Import
                        </a>
                        <a class="dropdown-item"
                            href="{{ route('items.exportBeginningInventoryItems', ['brand' => $brand, 'category' => $category, 'itemType' => $selectedType, 'section' => $section]) }}">
                            Export Items for Beginning Inventory
                        </a>
                        <a class="dropdown-item" href="{{ route('items.importBeginningInventoryForm') }}">
                            Import Beginning Inventory
                        </a>
                    </div>
                </div>
                <a wire:click="$emit('openModal', 'item.forms.create')" class="btn btn-sm btn-primary">
                    <i class="flaticon-add icon-md" text-success mr-5></i>
                    Create Item
                </a>
            </div>
        </div>

        <div class="card-body pt-5">
            <div class="col-md-12 d-flex px-0 mb-4">
                <div class="col-md-4 pl-0 pr-2">
                    <div class="w-100">
                        <div class="form-group mb-0">
                            <div class="input-group">
                                <input wire:model="search" type="text" class="form-control" name="searchItem"
                                    placeholder="Search for..." />

                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">
                                        Search
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 pl-2 pr-0">
                    <div wire:ignore>
                        <div class="input-group d-flex flex-nowrap">
                            <select wire:model="selectedType" name="type" id="type"
                                class="form-control searchable-select">
                                <option value="All">All</option>
                                @foreach ($itemTypes as $itemType)
                                    <option value="{{ $itemType }}">
                                        {{ $itemType }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    <i class="la la-filter"></i>Type
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 pl-2 pr-0">
                    <div wire:ignore>
                        <div class="input-group d-flex flex-nowrap">
                            <select wire:model="selectedItemStatus" name="itemStatus" id="itemStatus"
                                class="form-control searchable-select">
                                @foreach ($itemStatuses as $key => $itemStatus)
                                    <option value="{{ $key }}">
                                        {{ $itemStatus }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    <i class="la la-filter"></i>Item Status
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12 px-0 d-flex">
                <div class="col-md-4 col-sm-12 pl-0 pr-3">
                    <div wire:ignore>
                        <div class="input-group d-flex flex-nowrap">
                            <select wire:model="category" name="category" id="category"
                                class="form-control searchable-select">
                                <option value="All">All</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    Category
                                    <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-12 px-1">
                    <div wire:ignore>
                        <div class="input-group d-flex flex-nowrap">
                            <select wire:model.lazy="brand" name="name" id="brand"
                                class="form-control searchable-select">
                                <option>All</option>
                                @foreach ($brands as $brand)
                                    <option value="{{ $brand->id }}">
                                        {{ $brand->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    Brand<i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 pl-3 pr-0">
                    <div wire:ignore>
                        <div class="input-group d-flex flex-nowrap">
                            <select wire:model.lazy="section" name="name" id="section"
                                class="form-control searchable-select">
                                <option>All</option>
                                @foreach ($sections as $section)
                                    <option value="{{ $section->id }}">
                                        {{ $section->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    Section<i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div wire:loading class="col-md-12 mt-8">
                <div class="w-100 d-flex justify-content-center align-items-center">
                    <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status"
                        aria-hidden="true"></span>
                    <span class="text-dark-75 text-xl">
                        Loading...
                    </span>
                </div>
            </div>
            <div wire:loading.remove class="dataTables_wrapper dt-bootstrap4 no-footer">
                @if ($items->isNotEmpty())
                    <table
                        class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline"
                        style="margin-top: 0 !important">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Item Code</th>
                                <th>Category</th>
                                <th>Brand</th>
                                <th>Section</th>
                                <th>Price</th>
                                <th>Costing Method</th>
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
                                                <div class="">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $item->name }}
                                                        <i wire:click="$emit('openModal', 'item.forms.update-name', {{ json_encode(['itemId' => $item->id]) }})"
                                                            class="la la-edit text-primary cursor-pointer"
                                                            data-title="Update name" data-toggle="tooltip"></i>
                                                    </span>
                                                    <span class="text-muted font-weight-bold">
                                                        #{{ $item->id }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        {{ $item->item_code }}
                                    </td>

                                    <td>
                                        @if ($item->category)
                                            <div class="d-flex align-items-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    <a href="{{ route('categories.show', $item->category->id) }}">
                                                        {{ $item->category->name }}
                                                    </a>
                                                </span>
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($item->brand)
                                            <div class="d-flex align-items-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    <a href="{{ route('brands.show', $item->brand->id) }}">
                                                        {{ $item->brand->name }}
                                                    </a>
                                                </span>
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($item->section)
                                            <div class="d-flex align-items-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    <a href="{{ route('sections.show', $item->section->id) }}">
                                                        {{ $item->section->name }}
                                                    </a>
                                                </span>
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="text-dark-75 line-height-sm d-block pb-2 whitespace-no-wrap">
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
                                                <i wire:click="$emit('openModal', 'item.forms.update-price', {{ json_encode(['itemId' => $item->id]) }})"
                                                    class="la la-edit text-primary cursor-pointer"
                                                    data-title="Update price" data-toggle="tooltip"></i>
                                            @endif
                                        </span>
                                    </td>

                                    <td>
                                        {{ $item->costing_method }}
                                    </td>

                                    <td class="text-right">
                                        <div wire:key="employee-schedule-{{ $item->id }}"
                                            class="dropdown dropdown-inline">
                                            <a href="#"
                                                class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
                                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                <i class="ki ki-bold-more-ver"></i>
                                            </a>

                                            <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right"
                                                style="">
                                                <ul class="navi navi-hover">
                                                    <li class="navi-item">
                                                        <a href="{{ route('items.show', $item->id) }}"
                                                            class="navi-link" style="cursor:pointer">
                                                            <span class="navi-icon">
                                                                <i class="la la-eye"></i>
                                                            </span>
                                                            <span class="navi-text">View Details</span>
                                                        </a>
                                                    </li>

                                                    <li class="navi-item">
                                                        <a wire:click="$emit('openModal', 'item.sizes.form', {{ json_encode(['itemId' => $item->id]) }})"
                                                            class="navi-link cursor-pointer">
                                                            <span class="navi-icon">
                                                                <i class="la la-paperclip"></i>
                                                            </span>
                                                            <span class="navi-text">Sizes</span>
                                                        </a>
                                                    </li>

                                                    <li class="navi-item">
                                                        <a wire:click="$emit('openModal', 'item.forms.update', {{ json_encode(['itemId' => $item->id]) }})"
                                                            class="navi-link" style="cursor:pointer">
                                                            <span class="navi-icon">
                                                                <i class="la la-pencil"></i>
                                                            </span>
                                                            <span class="navi-text">Edit</span>
                                                        </a>
                                                    </li>

                                                    <li class="navi-item">
                                                        <a wire:click="confirmDeleteItem({{ $item->id }})" class="navi-link"
                                                            style="cursor: pointer">
                                                            <span class="navi-icon">
                                                                <i class="la la-trash"></i>
                                                            </span>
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

                    @if (method_exists($items, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $items->links() }}
                        </div>
                    @endif
                @else
                    @if ($search)
                        <div class="w-100 d-flex justify-content-center">
                            <div class="d-flex flex-col align-items-center">
                                <span
                                    class="svg-icon svg-icon-primary svg-icon-8x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg
                                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                        width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24" />
                                            <path
                                                d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z"
                                                fill="#000000" opacity="0.3" />
                                            <path
                                                d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z"
                                                fill="#000000" />
                                        </g>
                                    </svg><!--end::Svg Icon--></span>
                                <span class="text-lg text-dark mt-5">There are no results for
                                    <strong>"{{ $search }}"</strong>.</span>
                            </div>
                        </div>
                    @else
                        <div class="col-md-12 d-flex py-10">
                            <div class="col-xl-6">
                                <div class="d-flex justify-content-center">
                                    <img src="{{ asset('images/svg/items.svg') }}" />
                                </div>
                            </div>
                            <div class="col-xl-6 d-flex align-items-center">
                                <div class="">
                                    <div class="text-justify">
                                        <span class="text-xl">
                                            Items can be products or services. You can use items when creating invoices
                                            and bills to have the price, tax, etc. fields populated.
                                        </span>
                                    </div>
                                    <div class="d-flex justify-content-end mt-5">
                                        <a class="btn btn-sm btn-primary mr-2" href="{{ route('items.import') }}">
                                            <i class="icon-md la la-upload"></i> Import
                                        </a>
                                        <button wire:click="$emit('openModal', 'item.forms.create')"
                                            class="btn btn-sm btn-primary">
                                            <i class="flaticon-add icon-md"></i>
                                            Create Item
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function(e) {
            $('#category').on('change', function(e) {
                @this.set('category', e.target.value);
            });
            $('#brand').on('change', function(e) {
                @this.set('brand', e.target.value);
            });
            $('#section').on('change', function(e) {
                @this.set('section', e.target.value);
            });
            $('#type').on('change', function(e) {
                @this.set('selectedType', e.target.value);
            });
            $('#itemStatus').on('change', function(e) {
                @this.set('selectedItemStatus', e.target.value);
            });

            window.addEventListener('delete-item-password-input', function(event) {
                Swal.fire({
                    title: 'Delete Item',
                    icon: 'warning',
                    html: `
                        <span class="mb-2 font-weight-bolder"> ${event.detail.item.name} </span>
                        <input id="delete-item-password" type="password" placeholder="Enter password" class="swal2-input">
                        <input id="manager-code" type="text" placeholder="Enter manager's code" class="swal2-input">
                        <span class="text-md text-dark-75 font-normal">Are you sure you want to do this?</span>
                    `,
                    customClass: 'swal2-overflow',
                    confirmButtonText: 'Yes',
                    cancelButtonText: 'Cancel',
                    showCancelButton: true,
                    showCloseButton: false,
                    reverseButtons: true,
                    preConfirm: function() {
                        return new Promise((resolve, reject) => {
                            const password = $('#delete-item-password').val();
                            const managerCode = $('#manager-code').val();
                            const itemId = event.detail.item.id;

                            if (!password) {
                                Swal.showValidationMessage('Please enter your password.');
                                return;
                            }
                            if (!managerCode) {
                                Swal.showValidationMessage('Please enter the manager\'s code.');
                                return;
                            }

                            // Validate both password and manager code in Livewire
                            Promise.all([
                                @this.validateUserPassword(itemId, { password }),
                                @this.validateManagerCode(itemId, { manager_code: managerCode })
                            ]).then(([passwordValidation, codeValidation]) => {
                                if (passwordValidation) {
                                    Swal.showValidationMessage(passwordValidation);
                                    Swal.enableButtons();
                                } else if (codeValidation) {
                                    Swal.showValidationMessage(codeValidation);
                                    Swal.enableButtons();
                                } else {
                                    Swal.resetValidationMessage();
                                    resolve({ password, manager_code: managerCode });
                                }
                            });
                        });
                    },
                }).then(function(result) {
                    if (result.value) {
                        @this.deleteItem(event.detail.item);
                    }
                });
            });
        });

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
