<div class="card card-custom mb-10">

    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Payables
            </h3>
        </div>
        <div class="card-toolbar d-flex flex-nowrap">
            <div wire:ignore>
                <div class="input-group d-flex flex-nowrap">
                    <select wire:model="selectedPayable" name="filter" id="filter"
                        class="form-control searchable-select">
                        <option value="All">All</option>
                        @foreach($partnerTypes as $partnerType)
                            <option value="{{ $partnerType }}">
                                @if ($partnerType == App\Models\CompanyDetail::class)
                                    Company
                                @elseif ($partnerType == App\Models\PayslipDeductionType::class)
                                    Deduction Type
                                @else
                                    {{ preg_replace('/(?|([A-Z])([A-Z][a-z])|([a-z])([A-Z]))/','$1 $2', class_basename($partnerType)) }}
                                @endif
                            </option>
                        @endforeach
                    </select>

                    <div class="input-group-append">
                        <span class="input-group-text" type="submit">Filter
                            <i class="la la-filter"></i>
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-md-6" wire:ignore>
                <div class="input-group d-flex flex-nowrap">
                    <select id="partner"
                        class="appearance-none border rounded p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    </select>

                    <div class="input-group-append">
                        <span class="input-group-text" type="submit">Partners
                            <i class="la la-filter"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-body pt-5">
        <div class="input-group">
            <input wire:model="search" type="text" class="form-control" placeholder="Search for..." />
            <div class="input-group-append">
                <button class="btn btn-secondary" type="submit">Search</button>
            </div>
        </div>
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
                        @switch($payable->partner_type)
                            @case(App\Models\Customer::class)
                                <a href="{{ route('customers.show', $payable->partner->id) }}" target="_blank">
                                @break
                            @case(App\Models\Supplier::class)
                                <a href="{{ route('suppliers.show', $payable->partner->id) }}" target="_blank">
                                @break
                            @case(App\Models\Employee::class)
                                <a href="{{ route('employees.show', $payable->partner->id) }}" target="_blank">
                                @break
                            @case(App\Models\EmployeeBenefitType::class)
                                <a href="{{ route('employeeBenefitTypes.show', $payable->partner->id) }}" target="_blank">
                                @break
                            @case(App\Models\CompanyDetail::class)
                                <a href="{{ route('companyDetails.index') }}" target="_blank">
                                @break
                            @case(App\Models\EmployeeCommission::class)
                                <a href="{{ route('employeeCommissions.show', $payable->partner->id) }}" target="_blank">
                                @break
                        @endswitch
                            {{ $payable->partner->name ?? $payable->partner->full_name }}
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

@push('scripts')
    <script>
        $(document).ready(function() {
            renderFilterSelect();
            renderPartnersSelect();
        });

        function renderFilterSelect() {
            $('#filter').select2({
                placeholder: 'Select payment status.',
                width: "100%",
            });

            $('#filter').on('change', function(e) {
                @this.set('selectedPayable', e.target.value);
            });
        }

        function renderPartnersSelect() {
            $('#partner').select2({
                placeholder: 'Select partner.',
                width: "100%",
                ajax: {
                    url: "{{ route('payables.selectPartners') }}",
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function (data) {
                        console.log('has more pages: ', data.hasMorePages)
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });

            $('#partner').on('change', function(e) {
                @this.set('selectedPartner', e.target.value);
            });
        }
    </script>
@endpush
