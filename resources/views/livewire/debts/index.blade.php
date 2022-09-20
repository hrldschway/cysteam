<div>
    <div class="row">
        {{-- Total Balance --}}
        <div class="col-xl-6">
            <div class="card card-custom bgi-no-repeat gutter-b"
                style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
                <div class="card-body">
                    <span
                        class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">@money($debts->sum('amount_due')
                        ?? 0, 'PHP')</span>
                    <span class="font-weight-bold text-muted  font-size-sm">
                        Total Debts
                    </span>
                </div>
            </div>
        </div>
        {{-- Total Balance --}}
    
        {{-- Total Customers --}}
        <div class="col-xl-6">
            <div class="card card-custom bgi-no-repeat gutter-b"
                style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
                <div class="card-body">
                    <span
                        class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $customerCount }}</span>
                    <span class="font-weight-bold text-muted  font-size-sm">
                        Customers
                    </span>
                </div>
            </div>
        </div>
        {{-- Total Customers --}}
    </div>
    
    @if (session()->has('message'))
        <div class="alert alert-success alert-styled-left alert-dismissible">
            <div>
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <span class="text-md">{{ session('message') }}</span>
            </div>
        </div>
    @endif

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
                <div class="card-toolbar">
                    <x-jet-button wire:click="openCreateModal">
                        <i class="icon-xl la la-plus text-white mr-2"></i>Create Debt
                    </x-jet-button>
    
                    <x-jet-dialog-modal wire:model="isModal">
                        <x-slot name="title">
                            {{ $debtId ? 'Edit' : 'Create' }} Debt
                        </x-slot>
    
                        <x-slot name="content">
                            @include('livewire.debts.create')
                        </x-slot>
                    </x-jet-dialog-modal>
                </div>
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
                    <div class="input-group d-flex flex-nowrap">
                        <select wire:model="selectedCustomer" name="customer" id="customer" class="form-control">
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
                    <div class="col-md-12 table-responsive">
                        @if ($debts->isNotEmpty())
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Customer</th>
                                    <th>SOA/DR Number</th>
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
                                                    {{ $debt->customer->name }}
                                                </a>
                                            </div>
                                        </div>
                                    </td>
    
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-md d-block pb-2">
                                                    {{ $debt->receipt_number }}
                                                </span>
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
                                                    {{ date('F j, Y', strtotime($debt->due_date_at)) }}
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
                                    
                                    <td class="text-right">
                                        <a href="{{ route('debts.show', $debt->id) }}" title="View Debt Details"
                                            class="btn btn-sm btn-clean btn-icon">
                                            <i class="la la-eye"></i>
                                        </a>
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

                        @else
                            @include('collection.empty')
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderCustomerFilter();
            
            $('#customer').on('change', function (e) {
                @this.set('selectedCustomer', e.target.value);
            });
        });

        function renderCustomerFilter() {
            $('#customer').select2({
                placeholder: 'Select customer.',
                width: '330px',
                dropdownAutoWidth: false,
            });
        };

        Livewire.on('reset-customer-filter', event => {
            $('#customer').select2({
                placeholder: 'Select customer.',
                width: '330px',
                dropdownAutoWidth: false,
            });
        });
    </script>
@endpush