<div class="card card-custom mb-10 mt-5">
    <div class="card-header flex-wrap bg-light">
        <div class="card-title">
            <div class="input-group">
                <input wire:model="search" type="text" class="form-control" placeholder="Search for..."/>

                <div class="input-group-append">
                    <button class="btn btn-sm btn-secondary" type="submit">Search</button>
                </div>
            </div>
        </div>
        <div class="card-toolbar">
            <a class="btn btn-primary font-weight-bolder" href="{{ route('debts.create') }}">
                <i class="icon-xl la la-plus"></i> Create Debt
            </a>
        </div>
    </div>

    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Debts
            </h3>
        </div>
        <div class="card-toolbar">
            <div wire:ignore>
                <div class="input-group">
                    <select wire:model="selectedCustomer" name="customer" id="customer" class="form-control searchable-select">
                        <option value="All">All</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->company }} - ({{ $customer->personnel_name }})</option>
                        @endforeach
                    </select>
                    <div class="input-group-append">
                        <span class="input-group-text" type="submit">Customer<i class="la la-filter"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">

                    <!--begin: Datatable-->
                    <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th>Amount Due</th>
                                <th>Due Date</th>
                                <th>Remarks</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($debts as $debt)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="ml-3">
                                            <a href="{{ route('customers.show', $debt->customer->id) }}">
                                            {{ $debt->customer->company }} ({{ $debt->customer->personnel_name }})
                                            </a>
                                            {{-- {{ dd($debt->customer->id) }} --}}
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-md d-block pb-2">
                                                @money($debt->amount_due ?? 0, 'PHP')
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-md d-block pb-2">
                                                {{ date('F j, Y') }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-md d-block pb-2">
                                                {{ $debt->remarks }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td class="text-center">
                                    <div class="d-flex align-items-center d-inline">
                                        <div class="ml-3">
                                            {{-- <a href="{{ route('collections.create', $customer->id) }}" class="btn btn-sm btn-primary">
                                                Collect
                                            </a>

                                            <a href="{{ route('collections.transaction', $customer->id) }}" class="btn btn-sm btn-primary">
                                                Transactions
                                            </a> --}}
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if(method_exists($debts, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $debts->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $('#customer').on('change', function (e) {
            @this.set('selectedCustomer', e.target.value);
        });
    </script>
@endpush