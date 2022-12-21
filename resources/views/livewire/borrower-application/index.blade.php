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
                                <span>No Borrower Applications.</span>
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
