<div class="w-100">
    <div class="w-100 d-flex justify-content-between align-items-center mb-8">
        <h2 class="text-dark-75 mb-0">Bank Transactions</h2>
        <div class="d-flex align-items-center">
            <div class="input-group">
                <input wire:model="search" type="search" class="form-control bg-transparent" placeholder="Search for..." />
                <div class="input-group-append">
                    <button class="btn btn-secondary" type="submit">Search</button>
                </div>
            </div>
        </div>
        <h2 class="text-dark-75 mb-0">System Transactions</h2>
    </div>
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
                    <div class="w-100 card card-custom">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                @if($bankTransaction->source_id)
                                    @switch($bankTransaction->source_type)
                                        @case(App\Models\CollectionTransaction::class)
                                                @php
                                                    $collectionTransaction = App\Models\CollectionTransaction::find($bankTransaction->source_id)
                                                @endphp
                                                @switch($collectionTransaction->source_type)
                                                    @case(App\Models\Cart::class)
                                                        <a href="{{ route('reports.receiptDetail', $collectionTransaction->source_id) }}" 
                                                            class="text-dark-50 text-lg text-hover-primary font-weight-bold text-left" target="_blank">
                                                            @money($bankTransaction->source_amount, 'PHP')
                                                        </a>
                                                        @break
                                                    @default
                                                        <span class="text-dark-50 text-lg font-weight-bold text-left">
                                                            @money($bankTransaction->source_amount, 'PHP')
                                                        </span>
                                                @endswitch
                                            @break
                                            @case(App\Models\PayableTransaction::class)
                                                    @php
                                                        $payableTransaction = App\Models\PayableTransaction::find($bankTransaction->source_id)
                                                    @endphp
                                                    @switch($payableTransaction->source_type)
                                                        @case(App\Models\PurchaseOrder::class)
                                                            <a href="{{ route('purchaseOrders.show', $payableTransaction->source_id) }}" 
                                                                class="text-dark-50 text-lg text-hover-primary font-weight-bold text-left" target="_blank">
                                                                @money($bankTransaction->source_amount, 'PHP')
                                                            </a>
                                                            @break
                                                        @default
                                                            <span class="text-dark-50 text-lg font-weight-bold text-left">
                                                                @money($bankTransaction->source_amount, 'PHP')
                                                            </span>
                                                    @endswitch
                                                @break
                                    @endswitch
                                @endif
                                <i wire:click="$emit('openModal', 'bank.transaction-form', {{ json_encode(['bankTransactionId' => $bankTransaction->id]) }})" class="la la-link cursor-pointer icon-xl text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="w-100 gutter-b" style="border-bottom: 1px solid #ebebeb"></div>
    @endforeach
</div>

