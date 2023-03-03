<div>
    @if (session()->has('message'))
        <div class="alert alert-success alert-styled-left alert-dismissible">
            <div>
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <span class="text-md">{{ session('message') }}</span>
            </div>
        </div>
    @endif
    <div class="row">
        <div class="col-lg-12">
            <div class="dropdown dropdown-inline mb-2 float-right">
                <a href="#" class="btn btn-white font-weight-bolder no-printme dropdown-toggle"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Quick Actions
                </a>
                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="width: 350px">
                    <ul class="navi navi-hover">
                        <li class="navi-header pb-1">
                            <span class="text-primary text-uppercase font-weight-bold font-size-sm">
                                Select Action:
                            </span>
                        </li>

                        <li class="navi-item">
                            <a class="navi-link cursor-pointer" wire:click="checkIfCanImportBorrowers()">
                                <i class="icon-xl la la-file-import mr-1"></i> Import Borrowers
                            </a>
                        </li>

                        <li class="navi-item">
                            <a class="navi-link cursor-pointer" wire:click="checkIfCanImportBorrowerLoans()">
                                <i class="icon-xl la la-file-import mr-1"></i> Import Borrower Loans
                            </a>
                        </li>

                        <li class="navi-item">
                            <a class="navi-link cursor-pointer" wire:click="checkIfCanImportLoanAmortizations()">
                                <i class="icon-xl la la-file-import mr-1"></i> Import Loan Amortizations
                            </a>
                        </li>

                        <li class="navi-item cursor-pointer">
                            <a class="navi-link" href="{{ route('borrowers.export') }}">
                                <i class="icon-xl la la-file-export mr-1"></i> Export Borrowers
                            </a>
                        </li>

                        <li class="navi-item cursor-pointer">
                            <a class="navi-link" href="{{ route('borrowers.exportBorrowerLoans') }}">
                                <i class="icon-xl la la-file-export mr-1"></i> Export Borrower Loans
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="card card-custom mb-10">
        <div class="card-header border-0 flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Borrowers
                </h3>
            </div>
            <div class="card-toolbar">
                <x-jet-button wire:click="openCreateModal">
                    <i class="icon-md la la-plus text-white mr-2"></i>Create Borrower
                </x-jet-button>

                <x-jet-dialog-modal wire:model="isModal">
                    <x-slot name="title">
                        {{ $borrowerId ? 'Edit' : 'Create' }} Borrower
                    </x-slot>

                    <x-slot name="content">
                        @include('livewire.borrowers.create')
                    </x-slot>
                </x-jet-dialog-modal>
            </div>
        </div>
        <div class="card-body">
            <div class="row justify-content-end">
                <div class="w-100">
                    <div class="form-group">
                        <div class="input-group">
                            <input wire:model="search" type="search" class="form-control" name="search"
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
                        @if ($borrowers->isNotEmpty())
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline table-head-bg">
                                <thead>
                                    <tr>
                                        <th class="whitespace-no-wrap"
                                            style="padding-left: 13px !important; width: 25%">Name</th>
                                        <th class="whitespace-no-wrap">Customer No</th>
                                        <th class="whitespace-no-wrap">Mobile Number</th>
                                        <th class="whitespace-no-wrap">Working Status</th>
                                        <th class="whitespace-no-wrap">Total Loan Amount</th>
                                        <th class="whitespace-no-wrap">Total Payment</th>
                                        <th class="whitespace-no-wrap">Total Balance</th>
                                        <th class="whitespace-no-wrap"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($borrowers as $borrower)
                                        <tr>
                                            <td style="padding-left: 13px !important; width: 25%">
                                                <div class="d-flex align-items-center">
                                                    @if ($borrower->image)
                                                        <a href="{{ $borrower->image }}" target="_blank"
                                                            class="img-thumbnail mr-3">
                                                            <img src="{{ $borrower->image }}" class="rounded-sm"
                                                                alt="image"
                                                                style="
                                                                min-width: 40px;
                                                                max-width:40px;
                                                                min-height: 40px;
                                                                max-height:40px;
                                                                object-fit: cover;">
                                                        </a>
                                                    @else
                                                        <div class="symbol symbol-50 symbol-light-success mr-3">
                                                            <div class="symbol-label text-md">
                                                                {{ getNameInitials($borrower->name) }}
                                                            </div>
                                                        </div>
                                                    @endif

                                                    <a href="{{ route('customers.show', $borrower->customer->id) }}"
                                                        class="text-primary line-height-sm d-block font-weight-bold">
                                                        {{ $borrower->name }}
                                                    </a>
                                                </div>
                                            </td>

                                            <td>
                                                <div>
                                                    <span class="text-dark-75 line-height-sm d-block">
                                                        {{ $borrower->borrower_no }}
                                                    </span>
                                                </div>
                                            </td>

                                            <td>
                                                <div>
                                                    <span class="text-dark-75 line-height-sm d-block">
                                                        {{ $borrower->customer->contact_number }}
                                                    </span>
                                                </div>
                                            </td>

                                            <td>
                                                <div>
                                                    <span class="text-dark-75 line-height-sm d-block">
                                                        {{ $borrower->working_status }}
                                                    </span>
                                                    @if ($borrower->company)
                                                        @php
                                                            $borrowerGroup = App\Models\BorrowerGroup::where('title', $borrower->company)->first();
                                                        @endphp
                                                        @if ($borrowerGroup)
                                                            <a href="{{ route('borrowerGroups.show', $borrowerGroup->id) }}"
                                                                class="text-muted hover:text-primary text-sm line-height-sm">
                                                                {{ $borrower->company }}
                                                            </a>
                                                        @endif
                                                    @endif
                                                </div>
                                            </td>

                                            <td>
                                                <div>
                                                    <span class="text-dark-75 line-height-sm d-block">
                                                        @money($borrower->loan_amount ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </td>

                                            <td>
                                                <div>
                                                    <span class="text-dark-75 line-height-sm d-block">
                                                        @money($borrower->loans->sum('total_amount') ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </td>

                                            <td>
                                                <div>
                                                    <span class="text-dark-75 line-height-sm d-block">
                                                        @money($borrower->loans->sum('balance') ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </td>

                                            <td class="text-right">
                                                <div class="dropdown dropdown-inline">
                                                    <a href="#"
                                                        class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
                                                        data-toggle="dropdown" aria-haspopup="true"
                                                        aria-expanded="true">
                                                        <i class="ki ki-bold-more-ver"></i>
                                                    </a>
                                                    <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right"
                                                        style="">
                                                        <ul class="navi navi-hover">
                                                            <li class="navi-item">
                                                                <a href="{{ route('borrowers.show', $borrower->id) }}"
                                                                    class="navi-link">

                                                                    <span class="navi-icon"><i
                                                                            class="la la-eye"></i></span>
                                                                    <span class="navi-text">View Details</span>
                                                                </a>
                                                            </li>

                                                            <li class="navi-item">
                                                                <a href="{{ route('borrowers.edit', $borrower->id) }}"
                                                                    class="navi-link">
                                                                    <span class="navi-icon"><i
                                                                            class="la la-pencil"></i></span>
                                                                    <span class="navi-text">Edit</span>
                                                                </a>
                                                            </li>

                                                            <li class="navi-item">
                                                                <a wire:click="confirm({{ $borrower->id }})"
                                                                    class="btn-delete-employee-schedule navi-link"
                                                                    style="cursor: pointer">
                                                                    <span class="navi-icon"><i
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
                        @else
                            <div class="w-100 d-flex justify-content-center">
                                <div class="d-flex flex-col align-items-center">
                                    <span class="svg-icon svg-icon-primary svg-icon-8x"><svg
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
                                        <span class="text-lg text-dark mt-5">There are no results found for
                                            "{{ $search }}".</span>
                                    @else
                                        <span class="text-lg text-dark mt-5">There are currently no borrowers.</span>
                                    @endif
                                </div>
                            </div>
                        @endif
                        <div class="d-flex justify-content-center">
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
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDelete(event.detail.borrowerId);
                }
            });
        });
    </script>
@endpush
