<div>
    @if (session()->has('message'))
        <div class="alert alert-success alert-styled-left alert-dismissible">
            <div>
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <span class="text-md">{{ session('message') }}</span>
            </div>
        </div>
    @endif

    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Borrower Applications
                </h3>
            </div>
        </div>

        <div class="card-body">
            <div class="row justify-content-end">
                <div class="w-100">
                    <div class="form-group">
                        <div class="input-group">
                            <input wire:model="search" type="text" class="form-control"
                                placeholder="Search for..." />
                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 overflow-x-auto">
                        @if ($borrowerApplications->isNotEmpty())
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th class="whitespace-no-wrap">Borrower</th>
                                        <th class="whitespace-no-wrap">Requested Amount</th>
                                        <th class="whitespace-no-wrap"><span title="Requirement">RQMT</span> Submitted
                                        </th>
                                        <th class="whitespace-no-wrap"><span title="Requirement">RQMT</span> Reviewed
                                        </th>
                                        <th class="whitespace-no-wrap">Recommended</th>
                                        <th class="whitespace-no-wrap">State</th>
                                        <th class="whitespace-no-wrap">Approved Amount</th>
                                        <th class="whitespace-no-wrap">Released Date</th>
                                        <th class="whitespace-no-wrap text-right">Received Date</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($borrowerApplications as $borrowerApplication)
                                        <tr>
                                            <td class="whitespace-no-wrap line-height-md">
                                                <a href="{{ route('borrowers.show', $borrowerApplication->loan->borrower_id) }}"
                                                    class="text-primary line-height-sm d-block">
                                                    {{ $borrowerApplication->personnel_name }}
                                                </a>
                                                <span class="text-sm text-muted">{{ $borrowerApplication->company }}</span>
                                            </td>
                                            <td class="whitespace-no-wrap">
                                                @if ($borrowerApplication->requested_amount)
                                                    <span class="text-dark-75 line-height-sm d-block">
                                                        @money($borrowerApplication->requested_amount ?? 0, 'PHP')
                                                    </span>
                                                @else
                                                    <button
                                                        wire:click="openRequestedAmount({{ $borrowerApplication->id }})"
                                                        class="btn btn-sm btn-primary mr-5">
                                                        Enter Amount
                                                    </button>
                                                @endif
                                            </td>
                                            <td class="whitespace-no-wrap">
                                                <span class="text-dark-75 line-height-sm d-block">
                                                    @if ($borrowerApplication->is_requirement_submitted == 1)
                                                        <span class="text-xl">&#x2705;</span>
                                                    @else
                                                        @if ($borrowerApplication->requested_amount)
                                                            <span
                                                                wire:click="openRequirementSubmittedModal({{ $borrowerApplication->id }})"
                                                                class="text-2xl cursor-pointer">
                                                                &#x274F;
                                                            </span>
                                                        @endif
                                                    @endif
                                                </span>
                                            </td>
                                            <td class="whitespace-no-wrap">
                                                <span class="text-dark-75 line-height-sm d-block">
                                                    @if ($borrowerApplication->is_requirement_reviewed == 1)
                                                        <span class="text-xl">&#x2705;</span>
                                                    @else
                                                        @if ($borrowerApplication->is_requirement_submitted == 1)
                                                            <span
                                                                wire:click="openRequirementReviewedModal({{ $borrowerApplication->id }})"
                                                                class="text-2xl cursor-pointer">
                                                                &#x274F;
                                                            </span>
                                                        @endif
                                                    @endif
                                                </span>
                                            </td>
                                            <td class="whitespace-no-wrap">
                                                <span class="text-dark-75 line-height-sm d-block">
                                                    @if ($borrowerApplication->is_recommended == 1)
                                                        <span class="text-xl mr-5">&#x2705;</span>
                                                        <button
                                                            wire:click="openRecommendationMessage({{ $borrowerApplication->id }})"
                                                            class="text-xl mr-5">
                                                            <i class="la la-comment h-5 w-5"></i>
                                                        </button>
                                                    @else
                                                        @if ($borrowerApplication->is_requirement_reviewed == 1)
                                                            <button
                                                                wire:click="openRecommendedModal({{ $borrowerApplication->id }})"
                                                                class="text-2xl cursor-pointer">
                                                                &#x274F;
                                                            </button>
                                                        @endif
                                                    @endif
                                                </span>
                                            </td>
                                            <td class="whitespace-no-wrap">
                                                @if ($borrowerApplication->state == 'In-progress')
                                                    <span class="line-height-sm d-block text-warning">
                                                        {{ $borrowerApplication->state }}
                                                    </span>
                                                @elseif ($borrowerApplication->state == 'For Approval')
                                                    <button
                                                        wire:click.prefetch="openStateModal({{ $borrowerApplication->id }})"
                                                        class="cursor-pointer line-height-sm d-block badge badge-primary text-white">
                                                        {{ $borrowerApplication->state }}
                                                    </button>
                                                @elseif ($borrowerApplication->state == 'Approved')
                                                    <span class="line-height-sm d-block text-success">
                                                        {{ $borrowerApplication->state }}
                                                    </span>
                                                @elseif ($borrowerApplication->state == 'Rejected')
                                                    <span class="line-height-sm d-block text-danger">
                                                        {{ $borrowerApplication->state }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="whitespace-no-wrap">
                                                @if ($borrowerApplication->approved_amount)
                                                    <span class="text-dark-75 line-height-sm d-block">
                                                        @money($borrowerApplication->approved_amount ?? 0, 'PHP')
                                                    </span>
                                                @else
                                                    @if ($borrowerApplication->state == 'Approved')
                                                        <button
                                                            wire:click="openApprovedAmountModal({{ $borrowerApplication->id }})"
                                                            class="btn btn-sm btn-primary">
                                                            Enter Amount
                                                        </button>
                                                    @endif
                                                @endif
                                            </td>
                                            <td class="whitespace-no-wrap">
                                                @if ($borrowerApplication->approved_amount)
                                                    @if ($borrowerApplication->released_date)
                                                        <span class="text-dark-75 line-height-sm d-block">
                                                            {{ $borrowerApplication->released_date ? date('F j, Y', strtotime($borrowerApplication->released_date)) : $borrowerApplication->released_date }}
                                                        </span>
                                                    @else
                                                        <button
                                                            wire:click="openReleasedDateModal({{ $borrowerApplication->id }})"
                                                            class="text-xl mr-5">
                                                            <i class="la la-calendar h-5 w-5"></i>
                                                        </button>
                                                    @endif
                                                @endif
                                            </td>
                                            <td class="whitespace-no-wrap text-right">
                                                @if ($borrowerApplication->released_date)
                                                    @if ($borrowerApplication->received_date)
                                                        <span class="text-dark-75 line-height-sm d-block">
                                                            {{ $borrowerApplication->received_date ? date('F j, Y', strtotime($borrowerApplication->received_date)) : $borrowerApplication->received_date }}
                                                        </span>
                                                    @else
                                                        <button
                                                            wire:click="openReceivedDateModal({{ $borrowerApplication->id }})"
                                                            class="text-xl mr-5">
                                                            <i class="la la-calendar h-5 w-5"></i>
                                                        </button>
                                                    @endif
                                                @endif
                                            </td>
                                        </tr>
                                        @include('livewire.borrower-application.application-modals')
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
                                    <span class="text-lg text-dark mt-5">There are currently no borrower applications.</span>
                                </div>
                            </div>
                        @endif

                        @if (method_exists($borrowerApplications, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $borrowerApplications->links() }}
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
        window.addEventListener('swal:confirm', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete brand!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDelete(event.detail.brandId);
                }
            });
        });
    </script>
@endpush
