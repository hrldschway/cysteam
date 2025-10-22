<div>
    <div class="row">
        <div class="col-lg-12">
            <a class="btn btn-sm btn-primary m-2 float-right"
                href="{{ route('customers.export', [
                    'search' => request()->search,
                    'accountType' => request()->accountType,
                    'category' => request()->category,
                    'municipality' => request()->municipality,
                    'modeOfPayment' => request()->modeOfPayment,
                ]) }}">
                <i class="icon-md la la-download"></i> Export
            </a>
            @if (auth()->user()->hasRole('Super Admin'))
                <a class="btn btn-sm btn-primary m-2 float-right" href="{{ route('customers.importForm') }}">
                    <i class="icon-md la la-upload"></i> Import
                </a>
            @endif
        </div>
    </div>

    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Customers
                </h3>
            </div>
            <div class="card-toolbar">
                <button class="btn btn-sm btn-primary ml-5 whitespace-no-wrap"
                    wire:click="$emit('openModal', 'customer.form')">
                    <i class="flaticon-add icon-md"></i> Create Customer
                </button>
            </div>
        </div>

        <div class="card-body">
            @if(env('LENDING'))
                <div class="col-md-12 d-flex px-0">
                    <div class="col-md-4 px-0">
                        <div class="form-group mb-0">
                            <div class="input-group">
                                <input wire:model="search" type="search" class="form-control"
                                    placeholder="Search for..." />
                                <div class="input-group-append">
                                    <button class="btn btn-secondary">
                                        Search
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div wire:ignore>
                            <div class="input-group d-flex flex-nowrap">
                                <select wire:model="customerCategory" name="customerCategory" id="customerCategory"
                                    class="form-control searchable-select">
                                    <option value="All">All</option>
                                    @foreach ($customerCategories as $customerCategory)
                                        <option value="{{ $customerCategory->id }}">
                                            {{ $customerCategory->category }}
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
                    <div class="col-md-4 px-0">
                        <div wire:ignore>
                            <div class="input-group d-flex flex-nowrap">
                                <select wire:model.lazy="municipality" name="name" id="municipality"
                                    class="form-control searchable-select">
                                    <option>All</option>
                                    @foreach ($municipalities as $municipality)
                                        <option value="{{ $municipality->id }}">
                                            {{ ucwords(mb_strtolower($municipality->name)) }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                        Municipality
                                        <i class="la la-filter"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="col-md-12 d-flex px-0">
                    <div class="col-md-4 pl-0">
                        <div class="form-group">
                            <div class="input-group">
                                <input wire:model="search" type="search" class="form-control"
                                    placeholder="Search for..." />
                                <div class="input-group-append">
                                    <button class="btn btn-secondary">
                                        Search
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div wire:ignore>
                            <div class="input-group d-flex flex-nowrap mb-3">
                                <select wire:model="selectedAccount" name="status" id="status"
                                    class="form-control searchable-select">
                                    <option value="All">All</option>
                                    <option value="isKeyAccount">
                                        Key Account
                                    </option>
                                    <option value="isLocalAccount">
                                        Local Account
                                    </option>
                                </select>
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                        Account Type
                                        <i class="la la-filter"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div wire:ignore class="col-md-4 pr-0">
                        <div class="input-group d-flex flex-nowrap">
                            <select wire:model.lazy="selectedGroup" id="customer-group-select"
                                class="form-control">
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">
                                    <i class="la la-filter"></i>
                                    Group
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 d-flex px-0">
                    <div class="col-md-4 px-0">
                        <div wire:ignore>
                            <div class="input-group d-flex flex-nowrap">
                                <select wire:model="customerCategory" name="customerCategory" id="customerCategory"
                                    class="form-control searchable-select">
                                    <option value="All">All</option>
                                    @foreach ($customerCategories as $customerCategory)
                                        <option value="{{ $customerCategory->id }}">
                                            {{ $customerCategory->category }}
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
                    <div class="col-md-4">
                        <div wire:ignore>
                            <div class="input-group d-flex flex-nowrap">
                                <select wire:model.lazy="municipality" name="name" id="municipality"
                                    class="form-control searchable-select">
                                    <option>All</option>
                                    @foreach ($municipalities as $municipality)
                                        <option value="{{ $municipality->id }}">
                                            {{ ucwords(mb_strtolower($municipality->name)) }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                        Municipality
                                        <i class="la la-filter"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 px-0">
                        <div wire:ignore>
                            <div class="input-group d-flex flex-nowrap">
                                <select wire:model.lazy="selectedModeOfPayment" name="mode-of-payment" id="mode-of-payment"
                                    class="form-control searchable-select">
                                    @foreach ($modeOfPayments as $modeOfPayment)
                                        <option value="{{ $modeOfPayment }}">
                                            {{ ucwords(mb_strtolower($modeOfPayment)) }}
                                        </option>
                                    @endforeach
                                </select>

                                <div class="input-group-append">
                                    <span class="input-group-text">
                                        Mode Of Payment
                                        <i class="la la-filter"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            

            <div class="col-md-12 dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div wire:loading class="col-md-12 mt-8">
                        <div class="w-100 d-flex justify-content-center align-items-center">
                            <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                            <span class="text-dark-75 text-xl">Loading...</span>
                        </div>
                    </div>
                    <div class="col-md-12 table-responsive">
                        <div wire:loading.remove>
                            @if ($customers->isNotEmpty())
                                <!--begin: Datatable-->
                                <table
                                    class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                    <thead>
                                        <tr>
                                            @switch(1)
                                                @case(env('LENDING'))
                                                    <th>Name</th>
                                                @break

                                                @case(env('RETAIL'))
                                                    <th>Name</th>
                                                @break

                                                @default
                                                    <th>Personnel Name</th>
                                            @endswitch
                                            @if(!env('LENDING'))
                                                <th>Group</th>
                                            @endif
                                            <th>Company</th>
                                            <th>Category</th>
                                            <th>Muncipality</th>
                                            <th>Contact No.</th>
                                            @if(!env('LENDING'))
                                                <th>Mode Of Payment</th>
                                            @endif
                                            <th></th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($customers as $customer)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        @if ($customer->file)
                                                            <a href="{{ $customer->file->url }}" target="_blank"
                                                                class="img-thumbnail mr-3">
                                                                <img src="{{ $customer->file->url }}" class="rounded-sm"
                                                                    alt="image"
                                                                    style="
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

                                                @if(!env('LENDING'))
                                                    <td>
                                                        @if($customer->customerGroup)
                                                            <a href="{{ route('customerGroups.show', $customer->customer_group_id) }}">
                                                                {{ $customer->customerGroup->name }}
                                                            </a>
                                                        @endif
                                                    </td>
                                                @endif
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="ml-3">
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                {{ $customer->company }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>

                                                <td>
                                                    @if ($customer->customerCategory)
                                                        <div class="d-flex align-items-center">
                                                            <div class="ml-3">
                                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                    <a
                                                                        href="{{ route('customerCategories.show', $customer->customerCategory->id) }}">
                                                                        {{ $customer->customerCategory->category }}
                                                                    </a>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    @endif
                                                </td>

                                                <td>
                                                    @if ($customer->municipality)
                                                        <div class="d-flex align-items-center">
                                                            <div class="ml-3">
                                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                    <a
                                                                        href="{{ route('municipalities.show', $customer->municipality->id) }}">
                                                                        {{ $customer->municipality->name }}
                                                                    </a>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    @endif
                                                </td>

                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="ml-3">
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                {{ $customer->contact_number }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>

                                                @if(!env('LENDING'))
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="ml-3">
                                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                    {{ $customer->mode_of_payment }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                @endif

                                                <td class="text-right">
                                                    <div class="d-flex justify-content-end align-items-center">
                                                        <a href="{{ route('customers.show', $customer->id) }}"
                                                            class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" title="View customer details" data-toggle="tooltip">
                                                            <span class="svg-icon svg-icon-primary svg-icon-lg"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                              <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                  <rect x="0" y="0" width="24" height="24"/>
                                                                  <path d="M3,12 C3,12 5.45454545,6 12,6 C16.9090909,6 21,12 21,12 C21,12 16.9090909,18 12,18 C5.45454545,18 3,12 3,12 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                                  <path d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z" fill="#000000" opacity="0.3"/>
                                                              </g>
                                                            </svg><!--end::Svg Icon--></span>
                                                        </a>
                                                        <a wire:click="$emit('openModal', 'customer.form', {{ json_encode(['customerId' => $customer->id]) }})"
                                                            class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" title="Update customer" data-toggle="tooltip">
                                                            <span class="svg-icon svg-icon-primary svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                    <rect x="0" y="0" width="24" height="24"/>
                                                                    <path d="M12.2674799,18.2323597 L12.0084872,5.45852451 C12.0004303,5.06114792 12.1504154,4.6768183 12.4255037,4.38993949 L15.0030167,1.70195304 L17.5910752,4.40093695 C17.8599071,4.6812911 18.0095067,5.05499603 18.0083938,5.44341307 L17.9718262,18.2062508 C17.9694575,19.0329966 17.2985816,19.701953 16.4718324,19.701953 L13.7671717,19.701953 C12.9505952,19.701953 12.2840328,19.0487684 12.2674799,18.2323597 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.701953, 10.701953) rotate(-135.000000) translate(-14.701953, -10.701953) "/>
                                                                    <path d="M12.9,2 C13.4522847,2 13.9,2.44771525 13.9,3 C13.9,3.55228475 13.4522847,4 12.9,4 L6,4 C4.8954305,4 4,4.8954305 4,6 L4,18 C4,19.1045695 4.8954305,20 6,20 L18,20 C19.1045695,20 20,19.1045695 20,18 L20,13 C20,12.4477153 20.4477153,12 21,12 C21.5522847,12 22,12.4477153 22,13 L22,18 C22,20.209139 20.209139,22 18,22 L6,22 C3.790861,22 2,20.209139 2,18 L2,6 C2,3.790861 3.790861,2 6,2 L12.9,2 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                                </g>
                                                            </svg><!--end::Svg Icon--></span>
                                                        </a>
                                                        <a wire:click="confirmDeleteCustomer({{ $customer->id }})"
                                                            class="btn btn-icon btn-light btn-hover-danger btn-sm mx-1" title="Delete customer" data-toggle="tooltip">
                                                            <span class="svg-icon svg-icon-danger svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                    <rect x="0" y="0" width="24" height="24"/>
                                                                    <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"/>
                                                                    <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"/>
                                                                </g>
                                                            </svg><!--end::Svg Icon--></span>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                                @if (method_exists($customers, 'links'))
                                    <div class="d-flex justify-content-center">
                                        {{ $customers->links() }}
                                    </div>
                                @endif
                            @else
                                @if ($search)
                                    <div class="w-100 d-flex justify-content-center">
                                        <div class="d-flex flex-col align-items-center">
                                            <span class="svg-icon svg-icon-primary svg-icon-8x">
                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"
                                                    viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect x="0" y="0" width="24" height="24" />
                                                        <path
                                                            d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z"
                                                            fill="#000000" opacity="0.3" />
                                                        <path
                                                            d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z"
                                                            fill="#000000" />
                                                    </g>
                                                </svg>
                                            </span>
                                            <span class="text-lg text-dark mt-5">There are no results found for
                                                <strong>"{{ $search }}"</strong>.</span>
                                        </div>
                                    </div>
                                @else
                                    <div class="col-md-12 d-flex py-10">
                                        <div class="col-xl-6">
                                            <div class="d-flex justify-content-center">
                                                <img src="{{ asset('images/svg/customers.svg') }}" />
                                            </div>
                                        </div>
                                        <div class="col-xl-6 d-flex align-items-center">
                                            <div class="">
                                                <div class="text-justify">
                                                    <span class="text-xl">
                                                        Customers are required if you want to create invoices.
                                                    </span>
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
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        renderSuppliersSelect();
        function renderSuppliersSelect()
        {
            $('#customer-group-select').select2({
                placeholder: 'Select customer group.',
                width: '220px',
                ajax: {
                    url: "{{ route('customers.getCustomerGroups') }}",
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

            $('#customer-group-select').on('change', function(e) {
                @this.set('selectedGroup', e.target.value);
            });
        }

        $('#customerCategory').on('change', function(e) {
            @this.set('customerCategory', e.target.value);
        });
        $('#municipality').on('change', function(e) {
            @this.set('municipality', e.target.value);
        });
        $('#status').on('change', function(e) {
            @this.set('selectedAccount', e.target.value);
        });
        $('#mode-of-payment').on('change', function(e) {
            @this.set('selectedModeOfPayment', e.target.value);
        })

        window.addEventListener('delete-customer-password-input', function(event) {
            Swal.fire({
                title: 'Delete Customer',
                icon: 'warning',
                html: `
                    <span class="mb-2 font-weight-bolder"> ${event.detail.customer.name} </span>
                    <input id="delete-customer-password" type="password" placeholder="Enter password" class="swal2-input">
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
                        const password = $('#delete-customer-password').val();
                        const managerCode = $('#manager-code').val();
                        const customerId = event.detail.customer.id;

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
                            @this.validateUserPassword(customerId, { password }),
                            @this.validateManagerCode(customerId, { manager_code: managerCode })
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
                    @this.deleteCustomer(event.detail.customer);
                }
            });
        });
    });
</script>
<script>
    window.addEventListener('swal:confirm', event => {
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete customer!",
            cancelButtonText: "No, cancel!",
            reverseButtons: true
        }).then(function(result) {
            if (result.value) {
                @this.confirmDelete(event.detail.customerId);
            }
        });
    });
</script>
