<div class="bg-secondary" style="min-height: 98vh;">
    <div class="p-8">
        <div class="d-flex justify-content-between mb-3">
            <div class="col-md-4 px-0 d-flex">
                <div wire:click="previousDay">
                    <span wire:loading wire:target="previousDay" class="spinner spinner-track spinner-muted spinner-md mr-5" role="status" aria-hidden="true"></span>
                    <i wire:loading.remove wire:target="previousDay" class="flaticon2-left-arrow text-muted text-hover-primary cursor-pointer"></i>
                </div>
                <span class="text-xl font-weight-bolder px-5">{{ date('F j, Y', strtotime($date)) }}</span>
                <div wire:click="nextDay">
                    <span wire:loading wire:target="nextDay" class="spinner spinner-track spinner-muted spinner-md mr-8" role="status" aria-hidden="true"></span>
                    <i wire:loading.remove wire:target="nextDay" class="flaticon2-right-arrow text-muted text-hover-primary cursor-pointer"></i>
                </div>
            </div>
            <i wire:click="close" wire:loading.remove wire:target="close" class="la la-close text-danger cursor-pointer"
                data-title="Close network flow operation" data-toggle="tooltip"></i>
            <span wire:loading wire:target="close" class="spinner spinner-track spinner-muted spinner-md mr-6" role="status"
                aria-hidden="true"></span>
        </div>
        <div class="col-md-12 px-0 d-flex">
            <div class="col-md-6 pr-4 pl-0 d-flex flex-col">
                <span class="text-lg font-weight-bolder mb-3 text-center">Cash In</span>
                @include('livewire.accounting.cash-flow.details.cash-in.advance-cash-in-projections')
                @if(!config('modules.lending'))
                    @include('livewire.accounting.cash-flow.details.cash-in.carts')
                @endif
                @include('livewire.accounting.cash-flow.details.cash-in.account-receivables')
                @include('livewire.accounting.cash-flow.details.cash-in.collection-transactions')
                @include('livewire.accounting.cash-flow.details.cash-in.credit-memo')
            </div>
            <div class="col-md-6 pr-0 pl-4 d-flex flex-col">
                <span class="text-lg font-weight-bolder mb-3 text-center">Cash Out</span>
                @include('livewire.accounting.cash-flow.details.cash-out.advance-cash-out-projections')
                @include('livewire.accounting.cash-flow.details.cash-out.expenses')
                @include('livewire.accounting.cash-flow.details.cash-out.purchase-orders')
                @if(!config('modules.lending'))
                    @include('livewire.accounting.cash-flow.details.cash-out.bad-orders')
                    @include('livewire.accounting.cash-flow.details.cash-out.sales-returns')
                @endif
                @include('livewire.accounting.cash-flow.details.cash-out.payables')
                @include('livewire.accounting.cash-flow.details.cash-out.disbursements')
                @if(config('modules.lending'))
                    @include('livewire.accounting.cash-flow.details.cash-out.released-loans')
                    @include('livewire.accounting.cash-flow.details.cash-out.for-release-loans')
                @endif
            </div>
        </div>
        <div class="w-100 mb-5" style="border-bottom: 1px solid #ddd"></div>
        <div class="col-md-12 px-0 d-flex flex-col">
            <span class="text-lg font-weight-bolder mb-3 text-center">Inventory</span>
            <div class="col-md-12 d-flex px-0">
                @include('livewire.accounting.cash-flow.details.inventory.total-inventory-value')
                @include('livewire.accounting.cash-flow.details.inventory.purchase-inventory-projections')
                @include('livewire.accounting.cash-flow.details.inventory.projected-inventory-withdrawals')
            </div>
        </div>
    </div>
</div>
