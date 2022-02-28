<div>
    <div class="d-flex justify-content-end">
        <a class="btn btn-primary m-2 float-right" href="
         {{ route('collections.exportStatementOfAccount', ['salesPerson' => $selectedSalesperson]) }}">
            <i class="icon-xl la la-download"></i> Export
        </a>
    </div>

    <div class="card card-custom mb-10">
        <div class="card-header d-flex flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Statement of Accounts
                </h3>
            </div>
            <div class="card-toolbar d-flex col-md-6">
                <div class="col-md-6">
                    <div wire:ignore>
                        <div class="input-group">
                            <select
                            wire:model="selectedFilter" name="filter" id="filter"
                                class="form-control searchable-select" style="width: 70%">
                                <option value="All">All</option>
                                <option value="Upcoming">Due date</option>
                                <option value="NoDate">No Due date</option>
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">Filter
                                    <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div wire:ignore>
                        <div class="input-group w-100">
                            <select wire:model="selectedSalesperson" name="selectedSalesperson" id="selectedSalesperson"
                                class="form-control searchable-select" style="width: 50%">
                                <option value="All">All</option>
                                @foreach($salespersons as $salespersons)
                                    <option value="{{ $salespersons->name }}">{{ $salespersons->name }}</option>
                                @endforeach
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">Salesperson
                                    <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
        <div class="card-body">
            <div class="form-group w-100">
                <div class="input-group">
                    <input wire:model="search" type="text" class="form-control" placeholder="Search for..." />
                    <div class="input-group-append">
                        <button class="btn btn-secondary" type="submit">Search</button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>SI/DR Number</th>
                            <th>Source Type</th>
                            <th>Balance</th>
                            <th>Due Date</th>
                            <th></th>
                        </tr>
                    </thead>
    
                    <tbody>
                        @foreach($collectionTransactions as $collectionTransaction)
                            <tr>
                                <td>
                                    <div class="d-flex flex-column">
                                        <a href="{{ route('customers.show', $collectionTransaction->collection->customer->id) }}">
                                            @if (!$collectionTransaction->collection->customer->company)
                                                {{ $collectionTransaction->collection->customer->personnel_name }}
                                            @else
                                                {{ $collectionTransaction->collection->customer->company }}
                                            @endif
                                        </a>
                                        @if(env('DISTRIBUTOR_POS'))
                                            <span class="text-muted">{{ $collectionTransaction->collection->customer->extension_name}}</span>
                                        @else
                                            <span class="text-muted">{{ $collectionTransaction->collection->customer->personnel_name}}</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @switch($collectionTransaction->source_type)
                                        @case("App\Models\Cart")
                                            @if ($collectionTransaction->source->si_number)
                                                <span>{{ $collectionTransaction->source->si_number }} </span>
                                            @elseif ($collectionTransaction->source->dr_number)
                                                <span>{{ $collectionTransaction->source->dr_number }} </span>
                                            @else
                                                <span>{{ $collectionTransaction->source->reference_number }} </span>
                                            @endif
                                            @break
                                        @case("App\Models\Debt")
                                            <span>Debt</span>
                                            @break
                                    @endswitch
                                </td>
                                <td>
                                    @if ($collectionTransaction->source_type == 'App\Models\Cart')
                                        Cart
                                    @else
                                        Debt
                                    @endif
                                </td>
                                <td>@money($collectionTransaction->balance ?? 0, 'PHP')</td>
                                <td>
                                    @if ($collectionTransaction->due_date_at)
                                        {{ date('F j, Y', strtotime($collectionTransaction->due_date_at)) }}
                                    @endif
                                </td>
                                <td class="text-right">
                                    @switch($collectionTransaction->source_type)
                                        @case("App\Models\Cart")
                                            <div class="dropdown dropdown-inline">
                                                <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="ki ki-bold-more-ver"></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                                    <ul class="navi navi-hover">
                                                        <li class="navi-item">
                                                            <a href="{{ route('reports.receiptDetail', $collectionTransaction->source_id) }}" class="navi-link">
                                                                <span class="navi-icon"><i class="la la-receipt"></i></span>
                                                                <span class="navi-text">View Receipt</span>
                                                            </a>
                                                        </li>
                                                        <li class="navi-item">
                                                            <a href="{{ route('payments.create', [$collectionTransaction->collection->id, $collectionTransaction->id]) }}" class="navi-link">
                                                                <span class="navi-icon"><i class="la la-credit-card"></i></span>
                                                                <span class="navi-text">Make Payment</span>
                                                            </a>
                                                        </li>
                                                        <li class="navi-item">
                                                            <a href="{{ route('collections.histories', [$collectionTransaction->collection->id, $collectionTransaction->id]) }}" class="navi-link">
                                                                <span class="navi-icon"><i class="la la-history"></i></span>
                                                                <span class="navi-text">History</span>
                                                            </a>
                                                        </li>
                                                        <li class="navi-item">
                                                            <a href="{{ route('cart.setDueDate', [$collectionTransaction->source_id, $collectionTransaction->id]) }}" class="navi-link">
                                                                <span class="navi-icon"><i class="la la-calendar"></i></span>
                                                                <span class="navi-text">Set Due Date</span>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            @break
                                        @case("App\Models\Debt")
                                            <div class="dropdown dropdown-inline">
                                                <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="ki ki-bold-more-ver"></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                                    <ul class="navi navi-hover">
                                                        <li class="navi-item">
                                                            <a href="{{ route('payments.create', [$collectionTransaction->collection->id, $collectionTransaction->id]) }}" class="navi-link">
                                                                <span class="navi-icon"><i class="la la-credit-card"></i></span>
                                                                <span class="navi-text">Make Payment</span>
                                                            </a>
                                                        </li>
                                                        <li class="navi-item">
                                                            {{-- Todo: View details of debt --}}
                                                            <a href="" class="navi-link">
                                                                <span class="navi-icon"><i class="la la-eye"></i></span>
                                                                <span class="navi-text">View Details</span>
                                                            </a>
                                                        </li>
                                                        <li class="navi-item">
                                                            {{-- Todo: set due date of CollectionTransaction --}}
                                                            <a href="" class="navi-link">
                                                                <span class="navi-icon"><i class="la la-calendar"></i></span>
                                                                <span class="navi-text">Set Due Date</span>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            @break
                                        @default
                                    @endswitch
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
    
                @if(method_exists($collectionTransactions, 'links'))
                    <div class="d-flex justify-content-center">
                        {{ $collectionTransactions->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>    
</div>

@push('scripts')
    <script>
        $('#selectedSalesperson').on('change', function (e) {
            @this.set('selectedSalesperson', e.target.value);
        });
    </script>
    <script>
        $('#filter').on('change', function (e) {
            @this.set('selectedFilter', e.target.value);
        });
    </script>
@endpush