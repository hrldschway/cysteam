<div>
    @if (session()->has('message'))
        <div class="alert alert-success alert-styled-left alert-dismissible fade show shadow-sm">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle mr-2"></i>
                <span class="text-md font-weight-bold">{{ session('message') }}</span>
                <button type="button" class="close ml-auto" data-dismiss="alert"><span>&times;</span></button>
            </div>
        </div>
    @endif
    
    <div class="card card-custom mb-10 shadow-sm">
        <div class="card-header border-0 py-5">
            <div class="card-title">
                <h3 class="card-label font-weight-bolder text-dark">
                    <i class="fas fa-users text-primary mr-2"></i>Borrowers Management
                    <span class="d-block text-muted pt-2 font-size-sm">Manage all your borrowers and their loan information</span>
                </h3>
            </div>
            <div class="card-toolbar">
                <div class="dropdown dropdown-inline mb-2 float-right">
                    <a href="#" class="btn btn-primary font-weight-bolder dropdown-toggle px-5" 
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-plus-circle mr-2"></i>Quick Actions
                    </a>
                    <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right shadow-lg" style="width: 350px">
                        <div class="p-3 bg-light-primary border-bottom">
                            <span class="text-dark text-uppercase font-weight-bold font-size-sm">
                                <i class="fas fa-bolt mr-2"></i>Select Action:
                            </span>
                        </div>
                        <div class="p-2">
                            <ul class="navi navi-hover">
                                <li class="navi-item">
                                    <a wire:click="$emit('openModal', 'borrowers.form')" class="navi-link cursor-pointer">
                                        <span class="navi-icon"><i class="fas fa-user-plus text-success"></i></span>
                                        <span class="navi-text font-weight-bold">Create Borrower</span>
                                    </a>
                                </li>
        
                                <li class="navi-item">
                                    <a class="navi-link cursor-pointer" wire:click="checkIfCanImportBorrowers()">
                                        <span class="navi-icon"><i class="fas fa-file-import text-info"></i></span>
                                        <span class="navi-text">Import Borrowers</span>
                                    </a>
                                </li>
        
                                <li class="navi-item">
                                    <a class="navi-link cursor-pointer" wire:click="checkIfCanImportBorrowerLoans()">
                                        <span class="navi-icon"><i class="fas fa-file-invoice-dollar text-warning"></i></span>
                                        <span class="navi-text">Import Borrower Loans</span>
                                    </a>
                                </li>
        
                                <li class="navi-item">
                                    <a class="navi-link cursor-pointer" wire:click="checkIfCanImportLoanAmortizations()">
                                        <span class="navi-icon"><i class="fas fa-calculator text-danger"></i></span>
                                        <span class="navi-text">Import Loan Amortizations</span>
                                    </a>
                                </li>
                                
                                <li class="navi-separator my-2"></li>
        
                                <li class="navi-item cursor-pointer">
                                    <a class="navi-link" href="{{ route('borrowers.export') }}">
                                        <span class="navi-icon"><i class="fas fa-file-export text-primary"></i></span>
                                        <span class="navi-text">Export Borrowers</span>
                                    </a>
                                </li>
        
                                <li class="navi-item cursor-pointer">
                                    <a class="navi-link" href="{{ route('borrowers.exportBorrowerLoans') }}">
                                        <span class="navi-icon"><i class="fas fa-file-export text-primary"></i></span>
                                        <span class="navi-text">Export Borrower Loans</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body py-4">
            <div class="mb-7">
                <div class="row align-items-center">
                    <div class="col-lg-4 col-xl-4">
                        <div class="d-flex align-items-center">
                            <label class="mr-3 mb-0 d-none d-md-block text-muted font-weight-bold">Search:</label>
                            <div class="flex-grow-1 input-icon">
                                <input wire:model="search" type="text" class="form-control form-control-solid" placeholder="Search borrowers...">
                                <span>
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 overflow-x-auto">
                        @if ($borrowers->isNotEmpty())
                            <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th class="text-dark font-weight-bold" style="padding-left: 13px !important; width: 25%">Borrower</th>
                                        <th class="text-dark font-weight-bold">Mobile Number</th>
                                        <th class="text-dark font-weight-bold">Working Status</th>
                                        <th class="text-dark font-weight-bold">Total Loan Amount</th>
                                        <th class="text-dark font-weight-bold">Total Payment</th>
                                        <th class="text-dark font-weight-bold">Balance</th>
                                        <th class="text-dark font-weight-bold text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($borrowers as $borrower)
                                        <tr class="border-bottom">
                                            <td style="padding-left: 13px !important; width: 25%">
                                                <div class="d-flex align-items-center">
                                                    @if ($borrower->image)
                                                        <a href="{{ $borrower->image }}" target="_blank"
                                                            class="mr-3">
                                                            <div class="symbol symbol-50 symbol-circle">
                                                                <img src="{{ $borrower->image }}" class="rounded-circle" alt="image"
                                                                    style="
                                                                    min-width: 50px;
                                                                    max-width:50px;
                                                                    min-height: 50px;
                                                                    max-height:50px;
                                                                    object-fit: cover;"
                                                                >
                                                            </div>
                                                        </a>
                                                    @else
                                                        <div class="symbol symbol-50 symbol-circle symbol-light-primary mr-3">
                                                            <div class="symbol-label text-md font-weight-bold">
                                                                {{ getNameInitials($borrower->name) }}
                                                            </div>
                                                        </div>
                                                    @endif

                                                    <div class="d-flex flex-col">
                                                        <a href="{{ route('customers.show', $borrower->customer->id) }}"
                                                            class="text-primary font-weight-bolder font-size-lg text-hover-primary line-height-sm">
                                                            {{ $borrower->name }}
                                                        </a>
                                                        <span class="text-muted">
                                                            <i class="fas fa-id-card-alt mr-1"></i> #{{ $borrower->borrower_no }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div>
                                                    <span class="text-dark-75 d-block font-size-md">
                                                        <i class="fas fa-phone-alt text-muted mr-1"></i> {{ $borrower->customer->contact_number }}
                                                    </span>
                                                </div>
                                            </td>

                                            <td>
                                                <div>
                                                    <span class="text-dark-75 d-block font-weight-bolder mb-1">
                                                        {{ $borrower->working_status }}
                                                    </span>
                                                    @if ($borrower->company)
                                                        <span class="text-muted text-sm d-block">
                                                            <i class="fas fa-building mr-1"></i> {{ $borrower->company }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </td>

                                            <td>
                                                <div>
                                                    <span class="text-dark-75 font-weight-bold font-size-md d-block">
                                                        <i class="fas fa-file-invoice-dollar text-success mr-1"></i> @money($borrower->loan_amount ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </td>

                                            <td>
                                                <div>
                                                    <span class="text-dark-75 font-weight-bold font-size-md d-block">
                                                        <i class="fas fa-money-bill-wave text-info mr-1"></i> @money($borrower->loans->sum('total_amount') ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </td>

                                            <td>
                                                <div>
                                                    <span class="font-weight-bold d-block">
                                                        <i class="fas fa-{{ $borrower->loans->sum('balance') > 0 ? 'exclamation-circle text-muted' : 'check-circle text-success' }} mr-1"></i>
                                                        @money($borrower->loans->sum('balance') ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </td>

                                            <td class="text-right pr-0">
                                                <div class="d-flex justify-content-end">
                                                    <a href="{{ route('borrowers.show', $borrower->id) }}" class="btn btn-sm btn-icon btn-light-primary mr-1" data-toggle="tooltip" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <button type="button" wire:click="$emit('openModal', 'borrowers.form', {{ json_encode(['borrowerId' => $borrower->id, 'customerId' => $borrower->customer_id]) }})" class="btn btn-sm btn-icon btn-light-info mr-1" data-toggle="tooltip" title="Edit">
                                                        <i class="fas fa-pen"></i>
                                                    </button>
                                                    <button type="button" wire:click="confirm({{ $borrower->id }})" class="btn btn-sm btn-icon btn-light-danger" data-toggle="tooltip" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="w-100 d-flex justify-content-center py-10">
                                <div class="d-flex flex-column align-items-center">
                                    <span class="svg-icon svg-icon-primary svg-icon-8x mb-5">
                                        @if ($search)
                                        <i class="fas fa-search text-muted fa-5x"></i>
                                        @else
                                        <i class="fas fa-users text-muted fa-5x"></i>
                                        @endif
                                    </span>
                                    @if ($search)
                                        <span class="text-lg font-weight-bold text-dark mt-2">No results found for "{{ $search }}"</span>
                                        <span class="text-muted mt-2">Try adjusting your search criteria or create a new borrower</span>
                                        <button wire:click="$set('search', '')" class="btn btn-light-primary mt-4">Clear Search</button>
                                    @else
                                        <span class="text-lg font-weight-bold text-dark mt-2">No Borrowers Found</span>
                                        <span class="text-muted mt-2">Get started by creating your first borrower</span>
                                        <button wire:click="$emit('openModal', 'borrowers.form')" class="btn btn-primary mt-4">
                                            <i class="fas fa-plus mr-2"></i>Add Borrower
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endif
                        <div class="d-flex justify-content-center mt-5">
                            {{ $borrowers->links() }}
                        </div>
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
                confirmButtonText: "Yes, delete borrower!",
                cancelButtonText: "No, cancel!",
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDelete(event.detail.borrowerId);
                }
            });
        });
        
        $(function() {
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
@endpush
