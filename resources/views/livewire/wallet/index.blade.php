<div class="card card-custom mb-10">
    
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Wallets
            </h3>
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
                        <th>Balance</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($wallets as $wallet)
                        <tr>
                            <td>
                                <div class="d-flex flex-column">
                                    @switch($wallet->partner_type)
                                        @case(App\Models\Customer::class)
                                            <a href="{{ route('customers.show', $wallet->partner->id) }}" target="_blank">
                                                <span>{{ $wallet->partner->company }} ({{ $wallet->partner->personnel_name }})</span>
                                            @break
                                        @case(App\Models\Supplier::class)
                                            <a href="{{ route('suppliers.show', $wallet->partner->id) }}" target="_blank">
                                                <span>{{ $wallet->partner->name }}</span>
                                            @break
                                    @endswitch
                                </div>
                            </td>
                            <td> @money($wallet->balance ?? 0, 'PHP') </td>
                            <td class="text-right">
                                <a href="{{ route('wallets.transactions', $wallet->id) }}" class="btn btn-sm btn-clean btn-icon"> 
                                    <i class="la la-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if(method_exists($wallets, 'links'))
                <div class="d-flex justify-content-center">
                    {{ $wallets->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
