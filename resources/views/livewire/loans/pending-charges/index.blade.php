<div>
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title d-flex justify-content-between">
                <h3 class="card-label">
                    Pending Charges
                </h3>
            </div>
        </div>
  
        <div class="card-body pt-5">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row mb-5">
                    <div class="col-md-4" wire:ignore>
                        <div class="input-group w-100 d-flex flex-nowrap mr-3">
                            <select wire:model="selectedChargeType" name="charge-type" id="charge-type"
                                class="form-control searchable-select">
                                <option value="All">
                                    All
                                </option>
                                <option value="Penalty">Penalty</option>
                                <option value="Charges">Charges</option>
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">
                                    Charge Type
                                    <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4" wire:ignore>
                        <div class="input-group w-100 d-flex flex-nowrap">
                            <select wire:model="selectedFilter" name="filter" id="filter"
                                class="form-control searchable-select">
                                <option value="All">
                                    All
                                </option>
                                <option value="1">Automated</option>
                                <option value="0">Manual</option>
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">
                                    Generate
                                    <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4" wire:ignore>
                        <div class="input-group w-100 d-flex flex-nowrap">
                            <select wire:model="selectedStatus" name="status" id="status"
                                class="form-control searchable-select">
                                <option value="All">
                                    All
                                </option>
                                <option value="0">Active</option>
                                <option value="1">Cancelled</option>
                            </select>
                            <div class="input-group-append">
                                <span class="input-group-text" type="submit">
                                    Status
                                    <i class="la la-filter"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="w-100 d-flex align-items-center px-4">
                        <div class="form-group mb-0" style="width: 100%">
                            <div class="input-group">
                                <input wire:model="search" type="search" class="form-control" name="search" placeholder="Search for..."/>
                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div> 
                        </div>
                    </div>
                    <div wire:loading class="col-md-12 mt-8">
                        <div class="w-100 d-flex justify-content-center align-items-center">
                            <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                            <span class="text-dark-75 text-xl">Loading...</span>
                        </div>
                    </div>
                    <div wire:loading.remove class="col-md-12">
                        @if ($pendingCharges->isNotEmpty())
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <th>Borrower</th>
                                    <th class="text-nowrap">Charge Type</th>
                                    <th>Description</th>
                                    <th>Amount</th>
                                    <th>Generate</th>
                                    <th style="width: 150px">Status</th>
                                    <th></th>
                                </thead>
                                <tbody>
                                    @foreach ($pendingCharges as $loanPenalty)
                                        <tr>
                                            <td class="align-top">
                                                <div class="d-flex align-items-center">
                                                    <div class="d-flex align-items-center">
                                                        <div class="symbol symbol-45 symbol-light-primary">
                                                            <div class="symbol-label text-md">
                                                                {{ getNameInitials($loanPenalty->loan->borrower->name) }}
                                                            </div>
                                                        </div>
                                                        <div class="ml-3 d-flex flex-col line-height-md">
                                                            <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-1">
                                                                {{ $loanPenalty->loan->borrower->name }}
                                                            </span>
                                                            <span class="text-md">
                                                                <span class="text-dark-75 font-weight-bold">
                                                                    <span class="text-muted">#</span>{{ $loanPenalty->loan->borrower->borrower_no }}</span>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="align-top">
                                                {{ $loanPenalty->charge_type }}
                                            </td>
                                            <td class="align-top">
                                                {{ $loanPenalty->description }}
                                            </td>
                                            <td class="align-top">
                                                @money($loanPenalty->amount, 'PHP')
                                            </td>
                                            <td class="align-top">
                                                @if ($loanPenalty->is_automated)
                                                    <span class="label label-primary label-pill label-inline mr-2 text-uppercase">Automated</span>
                                                @else
                                                    <span class="label label-info label-pill label-inline mr-2 text-uppercase">Manual</span>
                                                @endif
                                            </td>
                                            <td class="align-top">
                                                @if ($loanPenalty->is_canceled)
                                                    <div class="d-flex flex-col">
                                                        <div>
                                                            <span class="label label-danger label-pill label-inline mr-2 mb-1 text-uppercase">Canceled</span>
                                                        </div>
                                                        <span class="line-height-sm text-sm">
                                                            <span class="text-muted font-weight-bold">Reason: </span>
                                                            <span class="text-dark-75">{{ $loanPenalty->cancellation_reason }}</span>
                                                        </span>
                                                    </div>
                                                @else
                                                    <span class="label label-success label-pill label-inline mr-2 text-uppercase">Active</span>
                                                @endif
                                            </td>
                                            <td class="align-top">
                                                <div class="d-flex justify-content-end align-items-center">
                                                    <a wire:click="$emit('openModal', 'loan-penalties.loan-penalty-form', {{ json_encode(['loanId' => $loanPenalty->loan->id, 'loanPenaltyId' => $loanPenalty->id]) }})"
                                                        class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" title="Update {{ strtolower($loanPenalty->charge_type) }}" data-toggle="tooltip">
                                                        <span class="svg-icon svg-icon-primary svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                <rect x="0" y="0" width="24" height="24"/>
                                                                <path d="M12.2674799,18.2323597 L12.0084872,5.45852451 C12.0004303,5.06114792 12.1504154,4.6768183 12.4255037,4.38993949 L15.0030167,1.70195304 L17.5910752,4.40093695 C17.8599071,4.6812911 18.0095067,5.05499603 18.0083938,5.44341307 L17.9718262,18.2062508 C17.9694575,19.0329966 17.2985816,19.701953 16.4718324,19.701953 L13.7671717,19.701953 C12.9505952,19.701953 12.2840328,19.0487684 12.2674799,18.2323597 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.701953, 10.701953) rotate(-135.000000) translate(-14.701953, -10.701953) "/>
                                                                <path d="M12.9,2 C13.4522847,2 13.9,2.44771525 13.9,3 C13.9,3.55228475 13.4522847,4 12.9,4 L6,4 C4.8954305,4 4,4.8954305 4,6 L4,18 C4,19.1045695 4.8954305,20 6,20 L18,20 C19.1045695,20 20,19.1045695 20,18 L20,13 C20,12.4477153 20.4477153,12 21,12 C21.5522847,12 22,12.4477153 22,13 L22,18 C22,20.209139 20.209139,22 18,22 L6,22 C3.790861,22 2,20.209139 2,18 L2,6 C2,3.790861 3.790861,2 6,2 L12.9,2 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                            </g>
                                                        </svg><!--end::Svg Icon--></span>
                                                    </a>
                                                    <a wire:click="delete({{ $loanPenalty->id }})"
                                                        class="btn btn-icon btn-light btn-hover-danger btn-sm mx-1" title="Delete {{ strtolower($loanPenalty->charge_type) }}" data-toggle="tooltip">
                                                        <span class="svg-icon svg-icon-danger svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                <rect x="0" y="0" width="24" height="24"/>
                                                                <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"/>
                                                                <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"/>
                                                            </g>
                                                        </svg><!--end::Svg Icon--></span>
                                                    </a>
                                                    @if ($loanPenalty->is_canceled)
                                                        <a wire:click="reactivate({{ $loanPenalty->id }})"
                                                            class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" title="Reactivate {{ strtolower($loanPenalty->charge_type) }}" data-toggle="tooltip">
                                                            <span class="svg-icon svg-icon-primary svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                    <rect x="0" y="0" width="24" height="24"/>
                                                                    <path d="M21.4451171,17.7910156 C21.4451171,16.9707031 21.6208984,13.7333984 19.0671874,11.1650391 C17.3484374,9.43652344 14.7761718,9.13671875 11.6999999,9 L11.6999999,4.69307548 C11.6999999,4.27886191 11.3642135,3.94307548 10.9499999,3.94307548 C10.7636897,3.94307548 10.584049,4.01242035 10.4460626,4.13760526 L3.30599678,10.6152626 C2.99921905,10.8935795 2.976147,11.3678924 3.2544639,11.6746702 C3.26907199,11.6907721 3.28437331,11.7062312 3.30032452,11.7210037 L10.4403903,18.333467 C10.7442966,18.6149166 11.2188212,18.596712 11.5002708,18.2928057 C11.628669,18.1541628 11.6999999,17.9721616 11.6999999,17.7831961 L11.6999999,13.5 C13.6531249,13.5537109 15.0443703,13.6779456 16.3083984,14.0800781 C18.1284272,14.6590944 19.5349747,16.3018455 20.5280411,19.0083314 L20.5280247,19.0083374 C20.6363903,19.3036749 20.9175496,19.5 21.2321404,19.5 L21.4499999,19.5 C21.4499999,19.0068359 21.4451171,18.2255859 21.4451171,17.7910156 Z" fill="#000000" fill-rule="nonzero"/>
                                                                </g>
                                                            </svg><!--end::Svg Icon--></span>
                                                        </a>
                                                    @else
                                                        <a wire:click="cancel({{ $loanPenalty->id }})"
                                                            class="btn btn-icon btn-light btn-hover-danger btn-sm mx-1" title="Cancel {{ strtolower($loanPenalty->charge_type) }}" data-toggle="tooltip">
                                                            <span class="svg-icon svg-icon-danger svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                    <rect x="0" y="0" width="24" height="24"/>
                                                                    <circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"/>
                                                                    <path d="M12.0355339,10.6213203 L14.863961,7.79289322 C15.2544853,7.40236893 15.8876503,7.40236893 16.2781746,7.79289322 C16.6686989,8.18341751 16.6686989,8.81658249 16.2781746,9.20710678 L13.4497475,12.0355339 L16.2781746,14.863961 C16.6686989,15.2544853 16.6686989,15.8876503 16.2781746,16.2781746 C15.8876503,16.6686989 15.2544853,16.6686989 14.863961,16.2781746 L12.0355339,13.4497475 L9.20710678,16.2781746 C8.81658249,16.6686989 8.18341751,16.6686989 7.79289322,16.2781746 C7.40236893,15.8876503 7.40236893,15.2544853 7.79289322,14.863961 L10.6213203,12.0355339 L7.79289322,9.20710678 C7.40236893,8.81658249 7.40236893,8.18341751 7.79289322,7.79289322 C8.18341751,7.40236893 8.81658249,7.40236893 9.20710678,7.79289322 L12.0355339,10.6213203 Z" fill="#000000"/>
                                                                </g>
                                                            </svg><!--end::Svg Icon--></span>
                                                        </a>
                                                    @endif
                                                    <a wire:click="submit({{ $loanPenalty->id }})"
                                                        class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" title="Submit to collection">
                                                        <span class="svg-icon svg-icon-primary svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\General\Trash.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                <rect x="0" y="0" width="24" height="24"/>
                                                                <path d="M3,13.5 L19,12 L3,10.5 L3,3.7732928 C3,3.70255344 3.01501031,3.63261921 3.04403925,3.56811047 C3.15735832,3.3162903 3.45336217,3.20401298 3.70518234,3.31733205 L21.9867539,11.5440392 C22.098181,11.5941815 22.1873901,11.6833905 22.2375323,11.7948177 C22.3508514,12.0466378 22.2385741,12.3426417 21.9867539,12.4559608 L3.70518234,20.6826679 C3.64067359,20.7116969 3.57073936,20.7267072 3.5,20.7267072 C3.22385763,20.7267072 3,20.5028496 3,20.2267072 L3,13.5 Z" fill="#000000"/>
                                                            </g>
                                                        </svg><!--end::Svg Icon--></span>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @if(method_exists($pendingCharges, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $pendingCharges->links() }}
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
                                        <span class="text-lg text-dark mt-5">There are currently no pending charges.</span>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#status').select2({
                placeholder: 'Select status',
                allowClear: false,
                width: '150px'
            });

            $('#status').on('change', function(e) {
                @this.set('selectedStatus', e.target.value);
            });

            $('#charge-type').select2({
                placeholder: 'Select charge type',
                allowClear: false,
                width: '150px'
            });

            $('#charge-type').on('change', function(e) {
                @this.set('selectedChargeType', e.target.value);
            });

            $('#filter').select2({
                placeholder: 'Select filter',
                allowClear: false,
                width: '150px'
            });

            $('#filter').on('change', function(e) {
                @this.set('selectedFilter', e.target.value);
            });
        });
    </script>
@endpush
  