<div>
	<div class="row">
        <div class="col-xl-12">
			<div class="card card-custom  gutter-b">
				<div class="card-header border-0 pt-5 d-flex align-items-center justify-content-between">
					<h3 class="card-title align-items-start flex-column">
						<span class="card-label font-weight-bolder text-dark">
							Customer Group Account Receivables Aging Schedule
						</span>
					</h3>
				</div>
				<div class="card-body pt-0">
                    <div class="w-100">
                        <div class="form-group mb-5">
                            <div class="input-group">
                                <input wire:model="search" type="search" class="form-control" name="search" placeholder="Search for..."/>
                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div wire:loading class="col-md-12">
                        <div class="w-100 d-flex justify-content-center align-items-center mb-5">
                            <span class="spinner spinner-track spinner-md mr-8" role="status" aria-hidden="true"></span>
                            <span class="text-dark-75 text-xl">Loading...</span>
                        </div>
                    </div>
					<div class="table-responsive">
                        @if ($customerGroupReceivables->isNotEmpty())
                            <table wire:loading.remove class="table table-borderless table-vertical-center table-head-custom table-head-bg">
                                <thead>
                                    <th class="whitespace-no-wrap">Customer</th>
                                    <th class="whitespace-no-wrap">Total</th>
                                    <th class="whitespace-no-wrap">Balance</th>
                                    <th class="whitespace-no-wrap">Last Payment</th>
                                    <th class="whitespace-no-wrap">Last Payment At</th>
                                    {{-- <th class="whitespace-no-wrap">Future</th> --}}
                                    <th class="whitespace-no-wrap">Current</th>
                                    <th class="whitespace-no-wrap">1-15 Days</th>
                                    <th class="whitespace-no-wrap">16-30 Days</th>
                                    <th class="whitespace-no-wrap">31-45 Days</th>
                                    <th class="whitespace-no-wrap">46-60 Days</th>
                                    <th class="whitespace-no-wrap">61-90 Days</th>
                                    <th class="whitespace-no-wrap">90+ Days</th>
                                    <th></th>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <span class="d-block font-weight-bold whitespace-no-wrap text-muted"> Total </span>
                                        </td>
                                        <td>
                                            <span class="text-muted text-sm">@money($customerGroupReceivables->sum('total') ?? 0, 'PHP')</span>
                                        </td>
                                        <td>
                                            <span class="text-muted text-sm">@money($customerGroupReceivables->sum('balance') ?? 0, 'PHP')</span>
                                        </td>
                                        <td>
                                            <span class="text-muted text-sm">@money($customerGroupReceivables->sum('last_payment') ?? 0, 'PHP')</span>
                                        </td>
                                        <td></td>
                                        {{-- <td>
                                            <span class="text-muted text-sm">@money($customerGroupReceivables->sum('ar_future') ?? 0, 'PHP')</span>
                                        </td> --}}
                                        <td>
                                            <span class="text-muted text-sm">@money($customerGroupReceivables->sum('ar_current') ?? 0, 'PHP')</span>
                                        </td>
                                        <td>
                                            <span class="text-muted text-sm">@money($customerGroupReceivables->sum('ar_1_15_days') ?? 0, 'PHP')</span>
                                        </td>
                                        <td>
                                            <span class="text-muted text-sm">@money($customerGroupReceivables->sum('ar_16_30_days') ?? 0, 'PHP')</span>
                                        </td>
                                        <td>
                                            <span class="text-muted text-sm">@money($customerGroupReceivables->sum('ar_31_45_days') ?? 0, 'PHP')</span>
                                        </td>
                                        <td>
                                            <span class="text-muted text-sm">@money($customerGroupReceivables->sum('ar_46_60_days') ?? 0, 'PHP')</span>
                                        </td>
                                        <td>
                                            <span class="text-muted text-sm">@money($customerGroupReceivables->sum('ar_61_90_days') ?? 0, 'PHP')</span>
                                        </td>
                                        <td>
                                            <span class="text-muted text-sm">@money($customerGroupReceivables->sum('ar_91_plus_days') ?? 0, 'PHP')</span>
                                        </td>
                                        <td class="text-right">
                                        </td>
                                    </tr>
                                    @foreach ($customerGroupReceivables as $accountReceivable)
                                        <tr>
                                            <td>
                                                @php
                                                    $customer = App\Models\Customer::find($accountReceivable->id);
                                                @endphp
                                                <div class="d-flex align-items-center">
                                                    <div class="mr-2">
                                                        @if($customer)
                                                            @if ($customer->file)
                                                                <img src="{{ $customer->file->url }}"
                                                                    class="img-thumbnail img-fluid text-center" 
                                                                    style="min-height: 45px; min-width: 45px; max-height: 45px; max-width: 45px; object-fit:cover">
                                                            @else
                                                                <div class="symbol symbol-45 symbol-light-primary">
                                                                    <div class="symbol-label text-md">
                                                                        {{ getNameInitials($customer->name) }}
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        @else
                                                            <div class="symbol symbol-45 symbol-light-primary">
                                                                <div class="symbol-label text-md">
                                                                    {{ getNameInitials($accountReceivable->municipality) }}
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="d-flex flex-col">
                                                        <span class="d-block font-weight-bold whitespace-no-wrap">
                                                        {{ $accountReceivable->name }}
                                                        </span>
                                                        <div class="line-height-sm">
                                                            <span class="text-muted text-xs">
                                                                {{ $accountReceivable->municipality }} {{ $accountReceivable->barangay ? '(' .$accountReceivable->barangay .')' : '' }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @money($accountReceivable->total ?? 0, 'PHP')
                                            </td>
                                            <td>
                                                @money($accountReceivable->balance ?? 0, 'PHP')
                                            </td>
                                            <td>
                                                @money($accountReceivable->last_payment ?? 0, 'PHP')
                                            </td>
                                            <td>
                                                {{ isset($accountReceivable->last_payment_at) ? Carbon\Carbon::parse($accountReceivable->last_payment_at)->diffForHumans() : '' }}
                                            </td>
                                            {{-- <td>
                                                @money($accountReceivable->ar_future ?? 0, 'PHP')
                                            </td> --}}
                                            <td>
                                                @money($accountReceivable->ar_current ?? 0, 'PHP')
                                            </td>
                                            <td>
                                                @money($accountReceivable->ar_1_15_days ?? 0, 'PHP')
                                            </td>
                                            <td>
                                                @money($accountReceivable->ar_16_30_days ?? 0, 'PHP')
                                            </td>
                                            <td>
                                                @money($accountReceivable->ar_31_45_days ?? 0, 'PHP')
                                            </td>
                                            <td>
                                                @money($accountReceivable->ar_46_60_days ?? 0, 'PHP')
                                            </td>
                                            <td>
                                                @money($accountReceivable->ar_61_90_days ?? 0, 'PHP')
                                            </td>
                                            <td class="pr-15">
                                                @money($accountReceivable->ar_91_plus_days ?? 0, 'PHP')
                                            </td>
                                            <td class="text-right align-center position-absolute bg-white pl-3 border-0 mt-2" style="right: 15px;">
                                                <a href="{{ route('collections.transactions', $accountReceivable->id) }}"
                                                    class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1">
                                                    <span class="svg-icon svg-icon-primary svg-icon-lg"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\General\Visible.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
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
                                        <span class="text-lg text-dark mt-5">There are no results for "{{ $search }}".</span>
                                    @else
                                        <span class="text-lg text-dark mt-5">No results found.</span>
                                    @endif
                                </div>
                            </div>
                        @endif
                        @if (method_exists($customerGroupReceivables, 'links'))
                            <div class="w-100 d-flex justify-content-center">
                                {{ $customerGroupReceivables->links() }}
                            </div>
                        @endif
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
