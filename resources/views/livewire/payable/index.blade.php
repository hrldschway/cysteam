<div class="card card-custom mb-10">

    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Payables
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
                        <th class="text-left">Partner</th>
                        <th class="text-center">Balance</th>
                        <th class="text-center">Last Payment</th>
                        <th class="text-center">Last Payment At</th>
                        <th class="text-center"></th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($payables as $payable )
                    <tr>
                        <td class="text-left">{{ $payable->partner->name }}</td>
                        <td class="text-center"> @money($payable->balance ?? 0, 'PHP') </td>
                        <td class="text-center"> @money($payable->last_payment ?? 0, 'PHP')</td>
                        <td class="text-center">{{ $payable->last_payment_at }}</td>
                        <td class="text-center">
                            <a href="{{ route('payables.transactions', $payable->id) }}" class="btn btn-sm btn-clean btn-icon"> 
                                <i class="la la-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @if(method_exists($payables, 'links'))
                <div class="d-flex justify-content-center">
                    {{ $payables->links() }}
                </div>
            @endif
        </div>
    </div>
</div>   