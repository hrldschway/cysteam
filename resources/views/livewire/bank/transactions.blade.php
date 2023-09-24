<div class="w-100">
    <div class="w-100 mb-3">
        <div class="w-50 d-flex align-items-center">
            <div class="d-flex flex-col">
                <div class="d-flex flex-col line-height-md px-2">
                    <span class="text-xs text-muted">Statement Balance</span>
                    <span class="text-dark-75 font-weight-bolder">
                        <span class="text-dark-50 text-md">{{ $bankTransactions->sum('amount') < 0 ? '-' : '' }}₱</span>
                        <span class="text-xl">
                            {{ number_format($bankTransactions->sum('amount'), 2) }}
                        </span>
                    </span>
                </div>
                <div class="my-2" style="border-bottom: 1px solid #ddd"></div>
                <div class="d-flex flex-col line-height-md px-2">
                    <span class="text-xs text-muted">System Balance</span>
                    <span class="text-dark-75 font-weight-bolder">
                        <span class="text-dark-50 text-md">{{ $bankTransactions->sum('source_amount') < 0 ? '-' : '' }}₱</span>
                        <span class="text-xl">
                            {{ number_format($bankTransactions->sum('source_amount'), 2) }}
                        </span>
                    </span>
                </div>
            </div>
            <span class="text-dark-75 text-xl font-weight-bolder mx-2">=</span>
            <div class="d-flex flex-col line-height-md px-2">
                <span class="text-xs text-muted">Unreconciled</span>
                <span class="text-dark-75 font-weight-bolder">
                    <span class="text-dark-50 text-md">{{ ($bankTransactions->sum('amount') - $bankTransactions->sum('source_amount')) < 0 ? '-' : '' }}₱</span>
                    <span class="text-xl">
                        {{ number_format(abs($bankTransactions->sum('amount') - $bankTransactions->sum('source_amount')), 2) }}
                    </span>
                </span>
            </div>
        </div>
    </div>
    <div class="w-100 d-flex align-items justify-content-end mb-5">
        <div class="w-100 d-flex align-items-center">
            <div class="input-group mr-3 px-0">
                <input wire:model="search" type="search" class="form-control bg-transparent" placeholder="Search for..." />
                <div class="input-group-append">
                    <button class="btn btn-secondary" type="submit">Search</button>
                </div>
            </div>
            <div wire:ignore class="px-0 mr-3">
                <div class="input-group d-flex flex-nowrap">
                    <select wire:model="selectedBank" name="filter" id="bank-select"
                        class="form-control bg-transparent" style="width: 204px">
                    </select>
    
                    <div class="input-group-append">
                        <span class="input-group-text" type="submit">Bank
                            <i class="la la-filter"></i>
                        </span>
                    </div>
                </div>
            </div>
            <div wire:ignore class="px-0">
                <div class="input-group d-flex flex-nowrap">
                    <select wire:model="selectedFilter" name="filter" id="filter-select"
                        class="form-control bg-transparent" style="width: 204px">
                        <option value="All">All</option>
                        <option value="reconciled">Reconciled</option>
                        <option value="unreconciled">Unreconciled</option>
                        <option value="zero-source-amount">Zero Source Amount</option>
                    </select>
    
                    <div class="input-group-append">
                        <span class="input-group-text" type="submit">Filter
                            <i class="la la-filter"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="w-100 d-flex justify-content-between align-items-center mb-8">
        <h2 class="text-dark-75 mb-0">Bank Transactions</h2>
        <h2 class="text-dark-75 mb-0">System Bank Transactions</h2>
    </div>
    <div wire:loading class="col-md-12 mt-8">
        <div class="w-100 d-flex justify-content-center align-items-center">
            <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
            <span class="text-dark-75 text-xl">Loading...</span>
        </div>
    </div>
    <div wire:loading.remove>
        @if ($bankTransactions->isNotEmpty())
            @foreach ($bankTransactions as $bankTransaction)
                <div class="col-md-12 d-flex aling-items-center px-0 gutter-b">
                    <div class="col-md-4 px-0">
                        <div class="card card-custom">
                            <div class="card-body d-flex aling-items-center">
                                <div class="d-flex flex-col">
                                    <span class="text-lg font-weight-bolder">
                                        @if($bankTransaction->type == 'debit')
                                            -@money($bankTransaction->amount, 'PHP')
                                        @else
                                            @money($bankTransaction->amount, 'PHP')
                                        @endif
                                    </span>
                                    <div class="d-flex align-items-center">
                                        <span class="text-dark-50 font-weight-bold mr-2">Description:</span>
                                        <span class="text-dark-75 font-weight-bold">{{ $bankTransaction->description }}</span>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <span class="text-dark-50 font-weight-bold mr-2">Bank:</span>
                                        <span class="text-dark-75 font-weight-bold">{{ $bankTransaction->bank->name }}</span>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <span class="text-dark-50 font-weight-bold mr-2">Type:</span>
                                        <span class="text-dark-75 font-weight-bold">{{ ucwords($bankTransaction->type) }}</span>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <span class="text-dark-50 font-weight-bold mr-2">Bank Date:</span>
                                        <span class="text-dark-75 font-weight-bold">{{ date('F j, Y', strtotime($bankTransaction->bank_date)) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-center px-0">
                        <div class="h-100 d-flex justify-content-center align-items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-15 h-15 text-muted -mr-2">
                                <path fill-rule="evenodd" d="M7.28 7.72a.75.75 0 010 1.06l-2.47 2.47H21a.75.75 0 010 1.5H4.81l2.47 2.47a.75.75 0 11-1.06 1.06l-3.75-3.75a.75.75 0 010-1.06l3.75-3.75a.75.75 0 011.06 0z" clip-rule="evenodd" />
                            </svg>    
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-15 h-15 text-muted -ml-2">
                                <path fill-rule="evenodd" d="M16.72 7.72a.75.75 0 011.06 0l3.75 3.75a.75.75 0 010 1.06l-3.75 3.75a.75.75 0 11-1.06-1.06l2.47-2.47H3a.75.75 0 010-1.5h16.19l-2.47-2.47a.75.75 0 010-1.06z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                    <div class="col-md-4 text-right px-0">
                        <div class="h-100 w-100 d-flex justify-content-center align-items-center">
                            <div class="w-100 card card-custom @if($bankTransaction->source_amount != $bankTransaction->amount && $bankTransaction->source_amount > 0)) bg-warning @elseif ($bankTransaction->source_amount == 0) bg-danger @endif">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="@if($bankTransaction->source_amount != $bankTransaction->amount) text-white @else text-dark-50 @endif text-lg font-weight-bold text-left">
                                            @money($bankTransaction->source_amount, 'PHP')
                                        </span>
                                        <button class="btn btn-sm btn-primary" wire:click="$emit('openModal', 'bank.transaction-form', {{ json_encode(['bankTransactionId' => $bankTransaction->id]) }})">
                                            {{ ($bankTransaction->source_amount == $bankTransaction->amount) ? 'Update' : 'Reconcile' }} Transactions
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="w-100 gutter-b" style="border-bottom: 1px solid #ebebeb"></div>
            @endforeach
            @if (method_exists($bankTransactions, 'links'))
                <div class="w-100 d-flex justify-content-center">
                    {{ $bankTransactions->links() }}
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
                        <span class="text-lg text-dark mt-5">There are currently no bank transactions.</span>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>

<script>
    $(document).ready(function() {
        renderBanksSelect();
        renderFilterSelect();
        
        function renderBanksSelect() {
            $('#bank-select').select2({
                placeholder: 'Select bank.',
                width: "200px",
                ajax: {
                    url: "{{ route('bankTransactions.selectBanks') }}",
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1,
                        }

                        return query;
                    },
                    processResults: function (data) {
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });

            $('#bank-select').on('change', function(e) {
                @this.set('selectedBank', e.target.value);
            });
        }

        function renderFilterSelect() {
            $('#filter-select').select2({
                placeholder: 'Select a value.',
                width: "200px",
            });

            $('#filter-select').on('change', function(e) {
                @this.set('selectedFilter', e.target.value);
            });
        }
    });
</script>

