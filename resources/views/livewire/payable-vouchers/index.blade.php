<div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title d-flex justify-content-between">
                <h3 class="card-label">
                    Payable Vouchers
                </h3>
            </div>
            <div class="card-toolbar">
                <a wire:click="$emit('openModal', 'payable-vouchers.form')" class="btn btn-sm btn-primary">
                    <i class="la la-plus icon-md"></i>
                    Create Payable Voucher
                </a>
            </div>
        </div>

        <div class="card-body pt-5">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="w-100 d-flex align-items-center">
                        <div class="form-group mb-0" style="width: 100%">
                            <div class="input-group">
                                <input wire:model="search" type="search" class="form-control" name="search"
                                    placeholder="Search for..." />
                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div wire:loading class="col-md-12 mt-8">
                        <div class="w-100 d-flex justify-content-center align-items-center">
                            <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status"
                                aria-hidden="true"></span>
                            <span class="text-dark-75 text-xl">Loading...</span>
                        </div>
                    </div>
                    <div wire:loading.remove class="col-md-12">
                        @if ($payableVouchers->isNotEmpty())
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <th>Partner</th>
                                    <th>Reference</th>
                                    <th>Particulars</th>
                                    <th>Prepared By</th>
                                    <th>Reviewed By</th>
                                    <th>Approved By</th>
                                    <th>Date</th>
                                    <th></th>
                                </thead>
                                <tbody>
                                    @foreach ($payableVouchers as $payableVoucher)
                                        <tr>
                                            <td>
                                                <div class="d-flex flex-col line-height-md">
                                                    <a href="{{ route(strtolower(class_basename($payableVoucher->partner_type)) . 's.show', $payableVoucher->partner_id) }}"
                                                        class="font-weight-bold line-height-md">
                                                        {{ $payableVoucher->partner_name }}
                                                    </a>
                                                    <span class="text-muted text-sm font-weight-bold">
                                                        {{ class_basename($payableVoucher->partner_type) }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td>
                                                {{ $payableVoucher->reference }}
                                            </td>
                                            <td>
                                                {{ $payableVoucher->particulars }}
                                            </td>
                                            <td>
                                                @if ($payableVoucher->prepared_by)
                                                    @php
                                                        $user = App\Models\User::find($payableVoucher->prepared_by);
                                                    @endphp
                                                    <a href="{{ route('users.show', $user->id) }}"
                                                        class="font-weight-bold">
                                                        {{ $user->name }}
                                                    </a>
                                                @else
                                                    <button wire:click="assignPreparedBy({{ $payableVoucher->id }})"
                                                        class="cursor-pointer line-height-sm d-block badge badge-primary text-white">
                                                        Assign Yourself
                                                    </button>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($payableVoucher->reviewed_by)
                                                    @php
                                                        $user = App\Models\User::find($payableVoucher->reviewed_by);
                                                    @endphp
                                                    <a href="{{ route('users.show', $user->id) }}"
                                                        class="font-weight-bold line-height-md">
                                                        {{ $user->name }}
                                                    </a>
                                                @else
                                                    <button wire:click="assignReviewedBy({{ $payableVoucher->id }})"
                                                        class="cursor-pointer line-height-sm d-block badge badge-primary text-white">
                                                        Assign Yourself
                                                    </button>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($payableVoucher->approved_by)
                                                    @php
                                                        $user = App\Models\User::find($payableVoucher->approved_by);
                                                    @endphp
                                                    <a href="{{ route('users.show', $user->id) }}"
                                                        class="font-weight-bold line-height-md">
                                                        {{ $user->name }}
                                                    </a>
                                                @else
                                                    <button wire:click="assignApprovedBy({{ $payableVoucher->id }})"
                                                        class="cursor-pointer line-height-sm d-block badge badge-primary text-white">
                                                        Assign Yourself
                                                    </button>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="text-dark-75 whitespace-no-wrap">
                                                    {{ date('F j, Y', strtotime($payableVoucher->date)) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-end align-items-center">
                                                    <a wire:click="$emit('openModal', 'payable-vouchers.form', {{ json_encode(['payableVoucherId' => $payableVoucher->id]) }})"
                                                        class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1"
                                                        data-title="Edit payable voucher details" data-toggle="tooltip">
                                                        <i class="la la-pen text-primary"></i>
                                                    </a>

                                                    <a href="{{ route('payableVouchers.show', $payableVoucher->id) }}"
                                                        class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1"
                                                        data-title="View payable voucher details" data-toggle="tooltip">
                                                        <span class="svg-icon svg-icon-primary svg-icon-lg">
                                                            <!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                xmlns:xlink="http://www.w3.org/1999/xlink"
                                                                width="24px" height="24px" viewBox="0 0 24 24"
                                                                version="1.1">
                                                                <g stroke="none" stroke-width="1" fill="none"
                                                                    fill-rule="evenodd">
                                                                    <rect x="0" y="0" width="24"
                                                                        height="24" />
                                                                    <path
                                                                        d="M3,12 C3,12 5.45454545,6 12,6 C16.9090909,6 21,12 21,12 C21,12 16.9090909,18 12,18 C5.45454545,18 3,12 3,12 Z"
                                                                        fill="#000000" fill-rule="nonzero"
                                                                        opacity="0.3" />
                                                                    <path
                                                                        d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z"
                                                                        fill="#000000" opacity="0.3" />
                                                                </g>
                                                            </svg>
                                                            <!--end::Svg Icon-->
                                                        </span>
                                                    </a>
                                                    <a wire:click="delete({{ $payableVoucher->id }})"
                                                        class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1">
                                                        <span class="svg-icon svg-icon-danger svg-icon-sm">
                                                            <!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\General\Trash.svg--><svg
                                                                xmlns="http://www.w3.org/2000/svg"
                                                                xmlns:xlink="http://www.w3.org/1999/xlink"
                                                                width="24px" height="24px" viewBox="0 0 24 24"
                                                                version="1.1">
                                                                <g stroke="none" stroke-width="1" fill="none"
                                                                    fill-rule="evenodd">
                                                                    <rect x="0" y="0" width="24"
                                                                        height="24" />
                                                                    <path
                                                                        d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z"
                                                                        fill="#000000" fill-rule="nonzero" />
                                                                    <path
                                                                        d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z"
                                                                        fill="#000000" opacity="0.3" />
                                                                </g>
                                                            </svg>
                                                            <!--end::Svg Icon-->
                                                        </span>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="w-100 d-flex justify-content-center">
                                <div class="d-flex flex-col align-items-center">
                                    <span class="svg-icon svg-icon-primary svg-icon-8x">
                                        <!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"
                                            viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24" />
                                                <path
                                                    d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z"
                                                    fill="#000000" opacity="0.3" />
                                                <path
                                                    d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z"
                                                    fill="#000000" />
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                    @if ($search)
                                        <span class="text-lg text-dark mt-5">
                                            There are no results for
                                            <strong>"{{ $search }}"</strong>.
                                        </span>
                                    @else
                                        <span class="text-lg text-dark mt-5">
                                            There are currently no payable vouchers.
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif
                        @if (method_exists($payableVouchers, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $payableVouchers->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
