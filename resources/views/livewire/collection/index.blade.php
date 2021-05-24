<div class="card card-custom mb-10">
    
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Collections
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="col-md-12">
            <div class="form-group">
                <div class="input-group">
                    <input wire:model="search" type="text" class="form-control" placeholder="Search for..." />
                    <div class="input-group-append">
                        <button class="btn btn-secondary" type="submit">Search</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Customer</th>
                                    <th>Outstanding Balance</th>
                                    <th>Last Payment</th>
                                    <th>Last Payment At</th>
                                    <th>Credit Limit</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($collections as $collection)
                                    <tr>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <a href="{{ route('customers.show', $collection->customer->id) }}">
                                                    @if (!$collection->customer->company)
                                                        {{ $collection->customer->personnel_name }}
                                                    @else
                                                        {{ $collection->customer->company }}
                                                    @endif
                                                </a>
                                                @if(env('DISTRIBUTOR_POS'))
                                                    <span class="text-muted">{{ $collection->customer->extension_name}}</span>
                                                @else
                                                    <span class="text-muted">{{ $collection->customer->personnel_name}}</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            @money($collection->balance ?? 0, 'PHP')
                                        </td>

                                        <td>
                                            @money($collection->last_payment ?? 0, 'PHP')
                                        </td>

                                        <td title="{{ $collection->last_payment_at ?? "" }}">
                                            {{ isset($collection->last_payment_at) ? Carbon\Carbon::parse($collection->last_payment_at)->diffForHumans() : "" }}
                                        </td>

                                        <td>
                                            @money($collection->customer->credit_limit ?? 0, 'PHP')
                                        </td>

                                        <td class="text-right">
                                            <a href="{{ route('collections.transactions', $collection->id) }}" class="btn btn-sm btn-clean btn-icon"> 
                                                <i class="la la-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>


                        @if(method_exists($collections, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $collections->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
