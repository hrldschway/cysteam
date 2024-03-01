<div style="height: 100%">
    <div class="board-container overflow-x-auto d-flex" style="height: 100%; padding-left: 5px;">
        @foreach ($states as $state)
            @php
                $receipts = App\Models\Cart::where('nfo_state', $state)
                    ->where('state', App\Enums\CartState::COMPLETED)->paginate($perPage);
            @endphp
            <div class="h-100">
                @if($receipts->isNotEmpty())
                    <div class="d-flex flex-col mr-3 board">
                        <div class="px-2">
                            <div class="board-title {{ Illuminate\Support\Str::slug($state, '-') }}">
                                <span class="text-dark-75">{{ $state }}</span>
                            </div>
                        </div>
                        <div class="board-receipts overflow-y-auto px-2" id="scroll-element">
                            @foreach ($receipts as $receipt)
                                <div class="board-card">
                                    <div class="d-flex flex-col">
                                        <div class="d-flex align-items-center board-actions">
                                            @can('carts_show')
                                                <a href="{{ route('reports.receiptDetail', $receipt->id) }}" target="_blank" 
                                                    class="mx-1" title="View receipt details" data-toggle="tooltip">
                                                    <span class="svg-icon svg-icon-success svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\General\Visible.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                            <rect x="0" y="0" width="24" height="24"/>
                                                            <path d="M3,12 C3,12 5.45454545,6 12,6 C16.9090909,6 21,12 21,12 C21,12 16.9090909,18 12,18 C5.45454545,18 3,12 3,12 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                            <path d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z" fill="#000000" opacity="0.3"/>
                                                        </g>
                                                    </svg><!--end::Svg Icon--></span>
                                                </a>
                                            @endcan
                                            <a href="{{ route('networkFlowOperations.index', ['cart' => $receipt->id]) }}" target="_blank" 
                                                class="mx-1" title="View network flow operations" data-toggle="tooltip">
                                                <span class="svg-icon svg-icon-warning svg-icon-md"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Navigation\Route.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <polygon points="0 0 24 0 24 24 0 24"/>
                                                        <path d="M8,7 C7.44771525,7 7,6.55228475 7,6 C7,5.44771525 7.44771525,5 8,5 L16,5 C18.209139,5 20,6.790861 20,9 C20,11.209139 18.209139,13 16,13 L8,13 C6.8954305,13 6,13.8954305 6,15 C6,16.1045695 6.8954305,17 8,17 L17,17 C17.5522847,17 18,17.4477153 18,18 C18,18.5522847 17.5522847,19 17,19 L8,19 C5.790861,19 4,17.209139 4,15 C4,12.790861 5.790861,11 8,11 L16,11 C17.1045695,11 18,10.1045695 18,9 C18,7.8954305 17.1045695,7 16,7 L8,7 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                        <path d="M9.79289322,3.79289322 C10.1834175,3.40236893 10.8165825,3.40236893 11.2071068,3.79289322 C11.5976311,4.18341751 11.5976311,4.81658249 11.2071068,5.20710678 L8.20710678,8.20710678 C7.81658249,8.59763107 7.18341751,8.59763107 6.79289322,8.20710678 L3.79289322,5.20710678 C3.40236893,4.81658249 3.40236893,4.18341751 3.79289322,3.79289322 C4.18341751,3.40236893 4.81658249,3.40236893 5.20710678,3.79289322 L7.5,6.08578644 L9.79289322,3.79289322 Z" fill="#000000" fill-rule="nonzero" transform="translate(7.500000, 6.000000) rotate(-270.000000) translate(-7.500000, -6.000000) "/>
                                                        <path d="M18.7928932,15.7928932 C19.1834175,15.4023689 19.8165825,15.4023689 20.2071068,15.7928932 C20.5976311,16.1834175 20.5976311,16.8165825 20.2071068,17.2071068 L17.2071068,20.2071068 C16.8165825,20.5976311 16.1834175,20.5976311 15.7928932,20.2071068 L12.7928932,17.2071068 C12.4023689,16.8165825 12.4023689,16.1834175 12.7928932,15.7928932 C13.1834175,15.4023689 13.8165825,15.4023689 14.2071068,15.7928932 L16.5,18.0857864 L18.7928932,15.7928932 Z" fill="#000000" fill-rule="nonzero" transform="translate(16.500000, 18.000000) scale(1, -1) rotate(270.000000) translate(-16.500000, -18.000000) "/>
                                                    </g>
                                                </svg><!--end::Svg Icon--></span>
                                            </a>
                                        </div>
                                        @if($receipt->customer)
                                            <a href="{{ route('customers.show', $receipt->customer->id) }}" class="font-weight-bolder text-md">
                                                {{ $receipt->customer->name }}
                                            </a>
                                        @endif
                                        <span class="text-dark-75 font-weight-bold text-sm">
                                            {{ $receipt->reference_number }}
                                        </span>
                                        <span class="text-dark-50 font-weight-bold text-sm">
                                            @if ($receipt->dr_number)
                                                DR #{{ $receipt->dr_number }}
                                            @elseif ($receipt->si_number)
                                                SI #{{ $receipt->si_number }}
                                            @endif
                                        </span>
                                        <span class="text-dark-50 font-weight-bold text-sm">{{ $receipt->payment_type }}</span>
                                        <span class="text-dark-50 font-weight-bold text-sm">@money($receipt->total_sales ?? 0, 'PHP')</span>
                                    </div>
                                </div>
                            @endforeach
                            @if ($receipts->hasMorePages())
                                <div class="w-100 d-flex justify-content-center mb-5">
                                    <button wire:click.prevent="loadMore" class="btn btn-sm btn-secondary" wire:loading.attr="disabled" wire:target="loadMore">
                                        <div class="d-flex align-items-center">
                                            <span wire:loading wire:target="loadMore" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                                            <span wire:loading wire:target="loadMore">Loading...</span>
                                        </div>
                                        <span wire:loading.remove wire:target="loadMore">Load More</span>
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="d-flex flex-col mr-3 board">
                        <div class="px-2">
                            <div class="board-fold-empty {{ Illuminate\Support\Str::slug($state, '-') }}">
                                <span class="text-dark-75">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                                      </svg>
                                </span>
                            </div>
                        </div>
                        <div class="px-2">
                            <div class="board-fold {{ Illuminate\Support\Str::slug($state, '-') }}">
                                <span class="vertical-text">{{ $state }}</span>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>
            
<style>
    .board-container::-webkit-scrollbar {
        height: 0;
    }
    
    .board {
        height: 100%;
    }

    .board-actions {
        position: absolute;
        right: 10px;
        bottom: 10px;
    }

    .board-title {
        margin-bottom: 15px;
        padding: 10px;
        border-radius: 5px;
        font-size: 13px;
        width: 250px;
        text-transform: uppercase;
        background-color: #fff;
        box-shadow: rgba(60, 64, 67, 0.3) 0px 1px 2px 0px, rgba(60, 64, 67, 0.15) 0px 1px 3px 1px;
    }

    .board-receipts {
        padding-top: 5px;
        max-height: 59vh;
    }

    .board-receipts::-webkit-scrollbar {
        width: 0;
        height: 0;
    }

    .board-receipts:hover::-webkit-scrollbar {
        width: 5px;
    }

    .board-receipts:hover::-webkit-scrollbar-thumb {
    background-color: #808080
}

    .board-card {
        position: relative;
        background-color: #fff;
        padding: 10px;
        margin-bottom: 10px;
        border-radius: 5px;
        box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 3px 0px, rgba(0, 0, 0, 0.06) 0px 1px 2px 0px;
    }

    .board-fold-empty {
        margin-bottom: 15px;
        padding: 10px;
        border-top-left-radius: 5px;
        border-top-right-radius: 5px;
        background-color: #fff;
        box-shadow: rgba(60, 64, 67, 0.3) 0px 1px 2px 0px, rgba(60, 64, 67, 0.15) 0px 1px 3px 1px;
    }

    .board-fold {
        height: 59vh;
        margin-top: 5px;
        background-color: #fff;
        padding: 15px 10px;
        border-end-start-radius: 5px;
        border-end-end-radius: 5px;
        text-transform: uppercase;
        box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 3px 0px, rgba(0, 0, 0, 0.06) 0px 1px 2px 0px;
    }

    .vertical-text {
        writing-mode: vertical-lr;
    }

    .booking {
        border-top: 3px solid #7F77F0;
    }

    .cart {
        border-top: 3px solid #F4C37C;
    }

    .due-date {
        border-top: 3px solid #1190E1;
    }

    .delivery-schedule {
        border-top: 3px solid #AB8C80;
    }

    .warehouse {
        border-top: 3px solid #3DB98A;
    }

    .pick-up {
        border-top: 3px solid #E16B17;
    }

    .delivered {
        border-top: 3px solid #EF5F99;
    }

    .bad-order {
        border-top: 3px solid #B661E1;
    }

    .sales-return {
        border-top: 3px solid #6885FF;
    }

    .countering {
        border-top: 3px solid #595C66;
    }

    .collection {
        border-top: 3px solid #F64E60;
    }

    .remittance {
        border-top: 3px solid #53C5BD;
    }

    .bank-deposit {
        border-top: 3px solid #FEE666;
    }
    
    .match-point-verification {
        border-top: 3px solid #0F9D9F;
    }
</style>
            
@push('scripts')
<script>
    document.addEventListener('livewire:load', function () {
        let scrollElement = document.querySelector('#scroll-element');

        scrollElement.addEventListener('scroll', function () {
            if (scrollElement.scrollHeight - scrollElement.scrollTop <= scrollElement.clientHeight) {
                Livewire.emit('loadMore');
            }
        });
    });
</script>
@endpush
