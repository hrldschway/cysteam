<div>
    @can('debts_access')
        <div class="w-100 d-flex justify-content-end">
            <a href="{{ route('debts.index') }}" class="btn btn-primary mb-2">
                In-progress Debts Overview
            </a>
        </div>
    @endcan
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Receivables
                </h3>
            </div>
            <div class="card-toolbar d-flex justify-content-end align-items-center col-md-6">
                <div class="col-md-8">
                    <div wire:ignore>
                        <div class="input-group">
                            <select wire:model="selectedFilter" name="filter" id="filter"
                                class="form-control searchable-select" style="width: 70%">
                                <option value="All">All</option>
                                <option value="unpaid">Unpaid</option>
                                <option value="paid">Paid</option>
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">Filter
                                    <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="w-100">
                <div class="form-group mb-3">
                    <div class="input-group">
                        <input wire:model="search" type="search" class="form-control" name="search" placeholder="Search for..."/>
                        <div class="input-group-append">
                            <button class="btn btn-secondary" type="submit">Search</button>
                        </div>
                    </div>
                </div>
            </div>
            @if ($collections->isNotEmpty())
                <table
                    class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Balance</th>
                            <th>Last Payment</th>
                            <th>Last Payment At</th>
                            <th>Credit Limit</th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($collections as $collection)
                            <tr>
                                <td>
                                    <a class="d-flex flex-col" href="{{ route('customers.show', $collection->customer->id) }}">
                                        @switch(1)
                                            @case(env('LENDING'))
                                                <span class="text-md font-weight-bolder">
                                                    {{ $collection->customer->name }}
                                                </span>
                                                @if($collection->customer->company)
                                                    <span class="text-sm text-muted">
                                                        {{ $collection->customer->company }}
                                                    </span>
                                                @endif
                                                @break
                                            @case(env('RETAIL'))
                                                <span class="text-md font-weight-bolder">
                                                    {{ $collection->customer->name }}
                                                </span>
                                                @if($collection->customer->company)
                                                    <span class="text-sm text-muted">
                                                        {{ $collection->customer->company }}
                                                    </span>
                                                @endif
                                                @break
                                            @default
                                                @if (env('DISTRIBUTOR_POS'))
                                                    <span class="text-md font-weight-bolder">
                                                        {{ $collection->customer->company }}
                                                    </span>
                                                    @if($collection->customer->extension_name)
                                                        <span class="text-sm text-muted">
                                                            {{ $collection->customer->extension_name }}
                                                        </span>
                                                    @endif
                                                @else
                                                    <span class="text-md font-weight-bolder">
                                                        {{ $collection->customer->personnel_name }}
                                                    </span>
                                                    @if($collection->customer->company)
                                                        <span class="text-sm text-muted">
                                                            {{ $collection->customer->company }}
                                                        </span>
                                                    @endif

                                                @endif
                                        @endswitch
                                    </a>
                                </td>
                                <td> @money($collection->balance ?? 0, 'PHP') </td>
                                <td> @money($collection->last_payment ?? 0, 'PHP') </td>
                                <td title="{{ $collection->last_payment_at ?? '' }}">
                                    {{ isset($collection->last_payment_at) ? Carbon\Carbon::parse($collection->last_payment_at)->diffForHumans() : '' }}
                                </td>
                                <td> @money($collection->customer->credit_limit ?? 0, 'PHP') </td>
                                <td class="text-right">
                                    <a href="{{ route('collections.transactions', $collection->customer->id) }}"
                                        class="btn btn-sm btn-clean btn-icon">
                                        <i class="la la-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if (method_exists($collections, 'links'))
                    <div class="d-flex justify-content-center">
                        {{ $collections->links() }}
                    </div>
                @endif
            @else
                @include('collection.empty')
            @endif
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $('#filter').on('change', function(e) {
            @this.set('selectedFilter', e.target.value);
        });
    </script>
@endpush
