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
                            <option value="supplier">Supplier</option>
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
                        <td class="text-left">{{ $payable->partner->name }}</td>
                        <td class="text-center"> @money($payable->balance ?? 0, 'PHP') </td>
                        <td class="text-center"> @money($payable->last_payment ?? 0, 'PHP')</td>
                        <td class="text-center">{{ Carbon\Carbon::parse($payable->last_payment_at)->format('F j, Y') }}</td>
                        <td class="text-center">
                            <a href="{{ route('payables.transactions', $payable->id) }}" class="btn btn-sm btn-clean btn-icon"> 
                                <i class="la la-eye"></i>
                            </a>

                            <div class="dropdown dropdown-inline">
                                <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="ki ki-bold-more-ver"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                    <ul class="navi navi-hover">
                                        <li class="navi-item">
                                            <a href="{{ Route('disbursements.create') }}" class="navi-link">
                                                <span class="navi-icon"><i class="la la-credit-card"></i></span>
                                                <span class="navi-text">Make Disbursement</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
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
