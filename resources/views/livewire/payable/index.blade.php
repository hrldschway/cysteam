<div class="card card-custom mb-10">

    <div class="card-header flex-wrap">
        <div class="card-title d-flex justify-content-between w-100">
            <h3 class="card-label">
                Payables
            </h3>
            <div class="w-50">
                <div wire:ignore>
                    <div class="input-group">
                        <select 
                        wire:model="selectedPayable" name="filter" id="filter"
                            class="form-control searchable-select input-group-text" style="width: 70%">
                            <option value="All">All</option>
                            @foreach($partnerTypes as $partnerType)
                                <option value="{{ $partnerType }}">{{ class_basename($partnerType) }}</option>
                            @endforeach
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
                        <td class="text-left">
                            @if($payable->partner_type == App\Models\Customer::class)
                                <a href="{{ route('customers.show', $payable->partner_id) }}">
                            @elseif($payable->partner_type == App\Models\Supplier::class)
                                <a href="{{ route('suppliers.show', $payable->partner_id) }}">
                            @endif
                                {{ $payable->partner->name }}
                            </a>
                        </td>
                        <td class="text-center"> @money($payable->balance ?? 0, 'PHP') </td>
                        <td class="text-center"> @money($payable->last_payment ?? 0, 'PHP')</td>
                        <td class="text-center">{{ Carbon\Carbon::parse($payable->last_payment_at)->format('F j, Y') }}</td>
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

@push('scripts')
    <script>
        $('#filter').on('change', function (e) {
            @this.set('selectedPayable', e.target.value);
        });
    </script>
@endpush
