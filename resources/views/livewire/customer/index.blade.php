<div>
    <div class="row">
        <div class="col-lg-12">
            @if(auth()->user()->isSuperAdmin())
                <a class="btn btn-primary font-weight-bolder m-2 float-right" href="{{ route('customers.export') }}">
                    <i class="icon-xl la la-download"></i> Export
                </a>

                <a class="btn btn-primary font-weight-bolder m-2 float-right" href="{{ route('customers.importForm') }}">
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
                <a href="{{ route('customers.create') }}" class="btn btn-primary font-weight-bolder">
                    <i class="icon-xl la la-plus" text-success mr-5></i> Create Customer
                </a>
            </div>
        </div>

        <div class="card-body col-12">
            <div class="form-group w-100">
                <div class="input-group">
                    <input wire:model="search" type="text" class="form-control" placeholder="Search for..." />
                    <div class="input-group-append">
                        <button class="btn btn-secondary" type="submit">Search</button>
                    </div>
                </div>
            </div>
            <div class="col-md-12 row d-flex justify-content-center">
                <div class="col-md-6">
                    <div wire:ignore>
                        <div class="input-group w-100">
                            <select wire:model="customerCategory" name="customerCategory" id="customerCategory"
                                class="form-control searchable-select" style="width: 50%">
                                <option value="All">All</option>
                                @foreach($customerCategories as $customerCategory)
                                    <option value="{{ $customerCategory->id }}">{{ $customerCategory->category }}</option>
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
                <div class="col-md-6">
                    <div wire:ignore>
                        <div class="input-group w-100">
                            <select wire:model.lazy="municipality" name="name" id="municipality" 
                            class="form-control searchable-select" style="width: 50%">
                                <option>All</option>
                                @foreach($municipalities as $municipality)
                                    <option value="{{ $municipality->id }}">{{ ucwords(mb_strtolower($municipality->name)) }}</option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">Municipality/City<i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12 dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        @if($customers->isNotEmpty())
                        <!--begin: Datatable-->
                        <table
                            class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Company</th>
                                    <th>Personnel Name</th>
                                    <th>Extension Name</th>
                                    <th>Category</th>
                                    <th>City/Muncipality</th>
                                    <th>Contact No.</th>
                                    <th>Mode Of Payment</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($customers as $customer)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $customer->company }}
                                                </span>
                                                <span class="text-muted font-weight-bold">
                                                    #{{ $customer->id }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $customer->personnel_name }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $customer->extension_name }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        @if($customer->customerCategory)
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
                                        @if($customer->municipality)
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

                                            {{-- <form class="d-inline" action="{{ route('customers.destroy', $customer->id) }}"
                                                method="post">
                                                @csrf
                                                @method('DELETE') --}}
                                                <button onclick="deleteConfirmation({{ $customer->id }})" class="btn btn-sm btn-clean btn-icon" type="submit">
                                                    <i class="la la-trash"></i>
                                                </button>
                                            {{-- </form> --}}
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @endif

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
{{-- <script>
    function deleteConfirmation(id) {
        swal({
            title: "Delete?",
            text: "Please ensure and then confirm!",
            type: "warning",
            showCancelButton: !0,
            confirmButtonText: "Yes, delete it!",
            cancelButtonText: "No, cancel!",
            reverseButtons: !0
        }).then(function (e) {

            if (e.value === true) {
                var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    type: 'POST',
                    url: "/customers/" + id,
                    data: {_token: CSRF_TOKEN},
                    dataType: 'JSON',
                    success: function (results) {

                        if (results.success === true) {
                            swal("Done!", results.message, "success");
                        } else {
                            swal("Error!", results.message, "error");
                        }
                    }
                });

            } else {
                e.dismiss;
            }

        }, function (dismiss) {
            return false;
        })
    }
</script> --}}
<script type="text/javascript">
    function deleteConfirmation(id) {
        swal({
            title: "Delete?",
            text: "Please ensure and then confirm!",
            type: "warning",
            showCancelButton: !0,
            confirmButtonText: "Yes, delete it!",
            cancelButtonText: "No, cancel!",
            reverseButtons: !0
        }).then(function (e) {

            if (e.value === true) {
                var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    type: 'POST',
                    url: "{{url('/customers')}}/" + id,
                    data: {_token: CSRF_TOKEN},
                    dataType: 'JSON',
                    success: function (results) {

                        if (results.success === true) {
                            swal("Done!", results.message, "success");
                        } else {
                            swal("Error!", results.message, "error");
                        }
                    }
                });

            } else {
                e.dismiss;
            }

        }, function (dismiss) {
            return false;
        })
    }
</script>
<script>
    $('#customerCategory').on('change', function (e) {
        @this.set('customerCategory', e.target.value);
        });

    $('#municipality').on('change', function (e) {
    @this.set('municipality', e.target.value);
    });
</script>
@endpush
