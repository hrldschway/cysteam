<div>
    <div class="row">
        <div class="col-xl-4">
            <div class="card card-custom  gutter-b">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="font-size-h3 font-weight-bolder">@money($totalPayables ?? 0, 'PHP')</div>
                            <div class="text-black-50 font-size-lg font-weight-bold">
                                Total Payable
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="flaticon-coins text-success icon-3x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card card-custom  gutter-b">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="font-size-h3 font-weight-bolder">@money($totalAmountDue ?? $totalDue ?? 0, 'PHP')</div>
                            <div class="text-black-50 font-size-lg font-weight-bold">
                                Total Due
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="flaticon-paper-plane text-danger icon-3x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card card-custom  gutter-b">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="font-size-h3 font-weight-bolder">@money($totalPaid ?? 0, 'PHP')</div>
                            <div class="text-black-50 font-size-lg font-weight-bold">
                                Total Paid
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="flaticon-coins text-info icon-3x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Payables
                </h3>
            </div>
            <div class="card-toolbar d-flex align-items-center flex-nowrap">
                <div wire:ignore>
                    <div class="input-group d-flex flex-nowrap mr-5">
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
    
                <div wire:ignore>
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
                
                <a href="{{ route('payables.exportPayable') }}" 
                    class="btn btn-sm btn-primary ml-5">
                    <span class="navi-icon">
                        <i class="la la-download"></i>
                    </span>
                    <span class="navi-text">Export</span>
                </a>
            </div>
        </div>
    
        <div class="card-body pt-5">
            <div class="w-100">
                <div class="input-group">
                    <input wire:model="search" type="search" class="form-control" placeholder="Search for..." />
                    <div class="input-group-append">
                        <button class="btn btn-secondary" type="submit">Search</button>
                    </div>
                </div>
            </div>
            <div wire:loading class="col-md-12 mt-8">
                <div class="w-100 d-flex justify-content-center align-items-center">
                    <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                    <span class="text-dark-75 text-xl">Loading...</span>
                </div>
            </div>
            <div wire:loading.remove>
                @if ($payables->isNotEmpty())
                    <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th>Partner</th>
                                <th>Balance</th>
                                <th>Last Payment</th>
                                <th>Last Payment At</th>
                                <th></th>
                            </tr>
                        </thead>
    
                        <tbody>
                            @foreach ($payables as $payable )
                                <tr>
                                    <td class="align-middle">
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
                                            @case(App\Models\Asset::class)
                                                <a href="{{ route('assets.show', $payable->partner->id) }}" target="_blank">
                                                @break
                                        @endswitch
                                            {{ $payable->partner_name }}
                                        </a>
                                    </td>
                                    <td class="align-middle"> @money($payable->payableTransactions->where('type', 'add')->sum('balance') ?? 0, 'PHP') </td>
                                    <td class="align-middle"> @money($payable->last_payment ?? 0, 'PHP')</td>
                                    <td class="align-middle">{{ Carbon\Carbon::parse($payable->last_payment_at)->format('F j, Y') }}</td>
                                    <td class="align-middle text-right">
                                        <a href="{{ route('payables.transactions', $payable->id) }}"
                                            class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" title="View payable transactions" data-toggle="tooltip">
                                            <span class="svg-icon svg-icon-primary svg-icon-lg"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                              <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                  <rect x="0" y="0" width="24" height="24"/>
                                                  <path d="M3,12 C3,12 5.45454545,6 12,6 C16.9090909,6 21,12 21,12 C21,12 16.9090909,18 12,18 C5.45454545,18 3,12 3,12 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                  <path d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z" fill="#000000" opacity="0.3"/>
                                              </g>
                                            </svg><!--end::Svg Icon--></span>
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
                @else
                    <div class="w-100 d-flex justify-content-center">
                        <div class="d-flex flex-col align-items-center">
                            <span class="svg-icon svg-icon-primary svg-icon-8x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24"/>
                                    <path d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z" fill="#000000" opacity="0.3"/>
                                    <path d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z" fill="#000000"/>
                                </g>
                            </svg><!--end::Svg Icon--></span>
                            @if ($search)
                                <span class="text-lg text-dark mt-5">There are no results for <strong>"{{ $search }}"</strong>.</span>
                            @else
                                <span class="text-lg text-dark mt-5">There are currently no payables.</span>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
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
