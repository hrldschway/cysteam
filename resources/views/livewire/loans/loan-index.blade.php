<div class="card card-custom mb-10 mt-5">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Loans
            </h3>
        </div>

        <div class="card-toolbar">
            <button class="btn btn-primary" wire:click="createLoan">
                <i class="icon-xl la la-plus"></i> Create Loan
            </button>
        </div>
    </div>

    <div class="card-body">
        @if ($loans->isNotEmpty())
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        <!--begin: Datatable-->
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th class="text-center">Amount</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($loans as $loan)
                                    <tr>
                                        <td class="text-center">
                                            @money($loan->amount ?? 0, 'PHP')
                                        </td>

                                        <td class="text-right">
                                            <div class="dropdown dropdown-inline">
                                                <a href="#"
                                                    class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
                                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="ki ki-bold-more-ver"></i>
                                                </a>

                                                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right"
                                                    style="">
                                                    <ul class="navi navi-hover">
                                                        <li class="navi-item">
                                                            <a href="{{ route('loans.show', $loan->id) }}"
                                                                class="navi-link">
                                                                <span class="navi-icon">
                                                                    <i class="la la-eye"></i>
                                                                </span>
                                                                <span class="navi-text">
                                                                    View Loan Details
                                                                </span>
                                                            </a>
                                                        </li>

                                                        <li class="navi-item">
                                                            <a href="{{ route('loans.edit', $loan->id) }}"
                                                                class="navi-link cursor-pointer"
                                                                title="Edit collateral">
                                                                <span class="navi-icon mr-1"><i
                                                                        class="la la-pencil"></i></span>
                                                                <span class="navi-text">Edit</span>
                                                            </a>
                                                        </li>

                                                        <li class="navi-item">
                                                            <a wire:click="confirm({{ $loan->id }})"
                                                                title="Delete collateral"
                                                                class="navi-link cursor-pointer">
                                                                <span class="navi-icon mr-1"><i
                                                                        class="la la-trash"></i></span>
                                                                <span class="navi-text">Delete</span>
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

                        @if (method_exists($loans, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $loans->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @else
            <h1 class="text-center">
                PRAISE BE TO THE UMBRAL LAMB
            </h1>
        @endif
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
                confirmButtonText: "Yes, delete collateral!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDelete(event.detail.collateralId);
                }
            });
        });
    </script>
@endpush
