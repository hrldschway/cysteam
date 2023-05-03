<div>
    <div class="row">
        <div class="col-lg-12">
            <a class="btn btn-primary m-2 float-right"
                href="{{ route('customers.export', [
                    'search' => request()->search,
                    'accountType' => request()->accountType,
                    'category' => request()->category,
                    'municipality' => request()->municipality,
                    'modeOfPayment' => request()->modeOfPayment,
                ]) }}">
                <i class="icon-xl la la-download"></i> Export
            </a>
            @if (auth()->user()->hasRole('Super Admin'))
                <a class="btn btn-primary m-2 float-right" href="{{ route('customers.importForm') }}">
                    <i class="icon-xl la la-upload"></i> Import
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
                <a href="{{ route('customers.create') }}" class="btn btn-primary">
                    <i class="icon-xl la la-plus" text-success mr-5></i>
                    Create Customer
                </a>
            </div>
        </div>

        <div class="card-body col-12">
            <div class="col-12 row d-flex justify-content-between">
                <div class="col-md-6">
                    <div class="form-group">
                        <div class="input-group">
                            <input wire:model="search" type="text" class="form-control"
                                placeholder="Search for..." />
                            <div class="input-group-append">
                                <button class="btn btn-secondary">
                                    Search
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div wire:ignore>
                        <div class="input-group mb-3">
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

                <div class="col-md-6 mb-6">
                    <div wire:ignore>
                        <div class="input-group">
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

                <div class="col-md-6 mb-3">
                    <div wire:ignore>
                        <div class="input-group">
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
                                    Municipality/City
                                    <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <div wire:ignore>
                        <div class="input-group">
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

            <div class="col-md-12 dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 table-responsive">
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
                                        <th>Company</th>
                                        @if (!env('LENDING'))
                                            <th>Extension Name</th>
                                        @endif
                                        <th>Category</th>
                                        <th>City/Muncipality</th>
                                        <th>Contact No.</th>
                                        <th>Mode Of Payment</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($customers as $customer)
                                        <tr>
                                            @switch(1)
                                                @case(env('LENDING'))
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
                                                @break

                                                @case(env('RETAIL'))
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
                                                @break

                                                @default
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
                                            @if (!env('LENDING'))
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="ml-3">
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                {{ $customer->extension_name }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>
                                            @endif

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

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{ $customer->mode_of_payment }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="text-right">
                                                <div class="d-inline-flex">
                                                    <a href="{{ route('customers.show', $customer->id) }}"
                                                        class="btn btn-sm btn-clean btn-icon">
                                                        <i class="la la-eye"></i>
                                                    </a>

                                                    <a href="{{ route('customers.edit', $customer->id) }}"
                                                        class="btn btn-sm btn-clean btn-icon">
                                                        <i class="la la-edit"></i>
                                                    </a>

                                                    <button wire:click="confirm({{ $customer->id }})"
                                                        class="btn btn-sm btn-clean btn-icon" type="submit">
                                                        <i class="la la-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif

                        @if (method_exists($customers, 'links'))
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
@endpush
