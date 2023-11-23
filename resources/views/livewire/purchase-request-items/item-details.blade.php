<div class="bg-secondary" style="min-height: 98vh;">
    <div class="p-8">
        <div class="d-flex justify-content-between mb-3">
            <span class="font-weight-bold text-xl">Item Details</span>
            <span class="font-weight-bold text-xl">{{ $item->name }}</span>
            <i wire:click="close" wire:loading.remove wire:target="close" class="la la-close text-danger cursor-pointer"
                data-title="Close network flow operation" data-toggle="tooltip"></i>
            <span wire:loading wire:target="close" class="spinner spinner-track spinner-muted spinner-md mr-6" role="status"
                aria-hidden="true"></span>
        </div>
        <div class="col-md-12 px-0 d-flex">
            <div class="col-md-6 pr-4 pl-0 d-flex flex-col">
                @include('livewire.purchase-request-items.insights.item-insights')
                @include('livewire.purchase-request-items.insights.item-size')
                @include('livewire.purchase-request-items.insights.expiry-watcher')
            </div>
            <div class="col-md-6 pr-0 pl-4 d-flex flex-col">
                @include('livewire.purchase-request-items.insights.inventory-withdrawals')
                @include('livewire.purchase-request-items.insights.recent-inventory')
                @include('livewire.purchase-request-items.insights.inventory-adjustments')
            </div>
        </div>
    </div>
</div>
