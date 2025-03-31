<div>
    <!-- Main Content Card -->
    <div class="card card-custom shadow-sm">
        <!-- Search and Filter Section -->
        <div class="card-header py-5">
            <h3 class="card-title align-items-start flex-column">
                <span class="card-label font-weight-bolder font-size-h4 text-dark-75">Loan Disbursements</span>
                <span class="text-muted mt-1 font-weight-bold font-size-sm">Manage and process approved loans pending disbursement</span>
            </h3>
            <div class="card-toolbar">
                <div class="d-flex align-items-center">
                    <div class="input-icon mr-2">
                        <input wire:model.debounce.500ms="search" type="text" class="form-control form-control-solid" placeholder="Search borrower name or number..."/>
                        <span><i class="flaticon2-search-1 text-muted"></i></span>
                    </div>
                    <div class="dropdown dropdown-inline">
                        <button type="button" class="btn btn-light-primary font-weight-bolder dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="la la-filter"></i>
                            @if($filter == '')
                                Filter
                            @elseif($filter == 'highest')
                                Highest Amount
                            @elseif($filter == 'recent')
                                Most Recent
                            @endif
                        </button>
                        <div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
                            <ul class="py-2 navi">
                                <li class="navi-item">
                                    <a href="#" wire:click.prevent="setFilter('')" class="navi-link {{ $filter == '' ? 'active' : '' }}">
                                        <span class="navi-icon"><i class="la la-list"></i></span>
                                        <span class="navi-text">All Applications</span>
                                    </a>
                                </li>
                                <li class="navi-item">
                                    <a href="#" wire:click.prevent="setFilter('highest')" class="navi-link {{ $filter == 'highest' ? 'active' : '' }}">
                                        <span class="navi-icon"><i class="la la-sort-amount-down"></i></span>
                                        <span class="navi-text">Highest Amount</span>
                                    </a>
                                </li>
                                <li class="navi-item">
                                    <a href="#" wire:click.prevent="setFilter('recent')" class="navi-link {{ $filter == 'recent' ? 'active' : '' }}">
                                        <span class="navi-icon"><i class="la la-calendar-check"></i></span>
                                        <span class="navi-text">Most Recent</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body">
            <!-- Data Display (always visible when loaded) -->
            @if($borrowerApplications->isEmpty() && $search)
                <!-- Empty search results display -->
                <div class="d-flex flex-column align-items-center py-10">
                    <span class="svg-icon svg-icon-6x svg-icon-primary opacity-25 mb-5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                            <path d="M6 2v6h.01L6 8.01 10 12l-4 4 .01.01H6V22h12v-5.99h-.01L18 16l-4-4 4-3.99-.01-.01H18V2H6zm10 14.5V20H8v-3.5l4-4 4 4zm0-9l-4 4-4-4V4h8v3.5z" fill="currentColor"></path>
                        </svg>
                    </span>
                    <div class="d-flex flex-column align-items-center text-center">
                        <h4 class="font-weight-bolder text-dark mb-2">No Results Found</h4>
                        <p class="text-muted font-size-lg mb-4">No loan applications match your search <strong>"{{ $search }}"</strong></p>
                        <button wire:click="$set('search', '')" class="btn btn-light-primary font-weight-bolder">
                            <i class="la la-times"></i> Clear Search
                        </button>
                    </div>
                </div>
            @elseif($borrowerApplications->isEmpty())
                <!-- No disbursements display -->
                <div class="d-flex flex-column align-items-center py-10">
                    <span class="svg-icon svg-icon-6x svg-icon-primary opacity-25 mb-5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                            <path d="M6 2v6h.01L6 8.01 10 12l-4 4 .01.01H6V22h12v-5.99h-.01L18 16l-4-4 4-3.99-.01-.01H18V2H6zm10 14.5V20H8v-3.5l4-4 4 4zm0-9l-4 4-4-4V4h8v3.5z" fill="currentColor"></path>
                        </svg>
                    </span>
                    <div class="d-flex flex-column align-items-center text-center">
                        <h4 class="font-weight-bolder text-dark mb-2">No Pending Disbursements</h4>
                        <p class="text-muted font-size-lg mb-4">There are currently no approved loans awaiting disbursement</p>
                        <a href="/borrowers/borrower-applications" class="btn btn-light-primary font-weight-bolder">
                            <i class="la la-arrow-left"></i> Return to Loan Applications
                        </a>
                    </div>
                </div>
            @else
                <!-- Results Table -->
                <div class="table-responsive">
                    <table class="table table-vertical-center">
                        <thead>
                            <tr class="text-uppercase">
                                <th style="min-width: 250px">Borrower</th>
                                <th>Application Date</th>
                                <th>Loan Amount</th>
                                <th>Deductions</th>
                                <th>Net Proceeds</th>
                                <th class="text-center" style="width: 200px">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($borrowerApplications as $borrowerApplication)
                                <tr class="font-weight-bold">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="symbol symbol-50 symbol-light-primary mr-4">
                                                <span class="symbol-label font-size-h5">
                                                    {{ getNameInitials($borrowerApplication->loan->borrower->name) }}
                                                </span>
                                            </div>
                                            <div>
                                                <a href="{{ route('loans.show', $borrowerApplication->loan->id) }}" class="text-dark-75 font-size-h6 font-weight-bolder text-hover-primary">
                                                    {{ $borrowerApplication->loan->borrower->name }}
                                                </a>
                                                <div class="d-flex align-items-center mt-1">
                                                    <span class="label label-inline label-light-success font-weight-bolder">
                                                        #{{ $borrowerApplication->loan->borrower->borrower_no }}
                                                    </span>
                                                    <span class="ml-2 text-muted">{{ $borrowerApplication->loan->borrower->mobile_number ?? 'No phone' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-muted">
                                        <span class="text-dark-75">{{ \Carbon\Carbon::parse($borrowerApplication->created_at)->format('M d, Y') }}</span><br>
                                        <small>{{ \Carbon\Carbon::parse($borrowerApplication->created_at)->diffForHumans() }}</small>
                                    </td>
                                    <td>
                                        <span class="text-dark-75 font-size-h6 font-weight-boldest">
                                            @money($borrowerApplication->approved_amount ?? 0, 'PHP')
                                        </span>
                                    </td>
                                    <td>
                                        @php
                                            $deductions = $borrowerApplication->approved_amount - ($borrowerApplication->loan->net_proceeds ?? 0);
                                        @endphp
                                        <span class="text-dark-75 font-size-h6 font-weight-boldest text-danger">
                                            -@money($deductions, 'PHP')
                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-dark-75 font-size-h6 font-weight-boldest text-success">
                                            @money($borrowerApplication->loan->net_proceeds ?? 0, 'PHP')
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('loans.show', $borrowerApplication->loan->id) }}" 
                                           class="btn btn-icon btn-light-primary btn-sm mr-2" 
                                           data-toggle="tooltip" 
                                           data-placement="top" 
                                           title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button type="button" 
                                            class="btn btn-primary btn-sm font-weight-bolder px-4"
                                            wire:click="$emit('openDisbursementModal', {{ $borrowerApplication->id }})">
                                            <i class="far fa-money-bill-alt mr-1"></i> Disburse
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                @if(method_exists($borrowerApplications, 'links'))
                    <div class="d-flex justify-content-center mt-5">
                        {{ $borrowerApplications->links() }}
                    </div>
                @endif
            @endif

            <!-- Fixed Loading Overlay -->
            <div id="loadingOverlay" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(255,255,255,0.7); z-index: 9999; justify-content: center; align-items: center;">
                <div style="background: white; padding: 20px; border-radius: 5px; box-shadow: 0 0 15px rgba(0,0,0,0.1); text-align: center;">
                    <div class="spinner spinner-primary spinner-lg"></div>
                    <div class="mt-3">Loading data...</div>
                </div>
            </div>
        </div>
    </div>
    
    @livewire('loan-disbursements.disbursement-modal')
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        $('[data-toggle="tooltip"]').tooltip();
        
        // Custom loading indicator handling
        Livewire.hook('message.sent', () => {
            document.getElementById('loadingOverlay').style.display = 'flex';
        });
        
        Livewire.hook('message.processed', () => {
            document.getElementById('loadingOverlay').style.display = 'none';
        });
        
        // Fallback to hide loader if something goes wrong
        setTimeout(() => {
            document.getElementById('loadingOverlay').style.display = 'none';
        }, 3000);
    });
</script>

<style>
    .min-h-150px {
        min-height: 150px;
    }
    
    .table th, .table td {
        vertical-align: middle;
        padding: 1.25rem;
    }
    
    .table th {
        font-weight: 600;
        font-size: 0.9rem;
        color: #B5B5C3;
        background-color: #F3F6F9;
        border-top: 0;
    }
    
    .table tr {
        border-bottom: 1px solid #EBEDF3;
    }
    
    .table tr:last-child {
        border-bottom: none;
    }
    
    .symbol-light-primary .symbol-label {
        background-color: rgba(54, 153, 255, 0.1);
        color: #3699FF;
    }

    .card-body {
        position: relative;
        min-height: 200px;
    }

    .bg-opacity-75 {
        opacity: 0.75;
    }

    /* Remove problematic loading styles */
    [wire\:loading], [wire\:loading\.flex] {
        display: none !important; /* Force hide any default Livewire loaders */
    }

    /* Active filter styling */
    .navi .navi-link.active {
        background-color: #F3F6F9;
        font-weight: bold;
    }
    
    .navi .navi-link.active .navi-text {
        color: #3699FF;
    }
</style>
@endpush
