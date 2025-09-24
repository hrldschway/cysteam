<div class="card card-custom gutter-b">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Item History
            </h3>
        </div>
    </div>

    <div class="card-body pt-0">
        {{-- Tab Navigation --}}
        <ul class="nav nav-tabs nav-tabs-line nav-tabs-bold nav-tabs-line-2x nav-tabs-line-primary mb-5">
            <li class="nav-item">
                <a class="nav-link {{ $activeTab === 'price' ? 'active' : '' }}" 
                   wire:click="setActiveTab('price')" href="javascript:void(0)" 
                   style="cursor: pointer;">
                    <span class="nav-text font-size-lg">Selling Price</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $activeTab === 'cost' ? 'active' : '' }}" 
                   wire:click="setActiveTab('cost')" href="javascript:void(0)"
                   style="cursor: pointer;">
                    <span class="nav-text font-size-lg">Purchase Price</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $activeTab === 'supplier' ? 'active' : '' }}" 
                   wire:click="setActiveTab('supplier')" href="javascript:void(0)"
                   style="cursor: pointer;">
                    <span class="nav-text font-size-lg">Supplier Price</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $activeTab === 'name' ? 'active' : '' }}" 
                   wire:click="setActiveTab('name')" href="javascript:void(0)"
                   style="cursor: pointer;">
                    <span class="nav-text font-size-lg">Name History</span>
                </a>
            </li>
        </ul>

        {{-- Tab Content --}}
        <div class="tab-content">
            <div wire:loading class="col-md-12">
                <div class="w-100 d-flex justify-content-center align-items-center">
                    <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                    <span class="text-dark-75 text-xl">Loading...</span>
                </div>
            </div>
            <div wire:loading.remove>
                {{-- Price Tab --}}
                @if ($activeTab === 'price')
                    <div class="tab-pane active">
                        @include('livewire.histories.partials.price-history-table', ['histories' => $histories, 'type' => 'selling price'])
                    </div>
                @endif
                
                {{-- Cost Tab --}}
                @if ($activeTab === 'cost')
                    <div class="tab-pane active">
                        @include('livewire.histories.partials.price-history-table', ['histories' => $histories, 'type' => 'purchase price'])
                    </div>
                @endif
                
                {{-- Supplier Tab --}}
                @if ($activeTab === 'supplier')
                    <div class="tab-pane active">
                        @include('livewire.histories.partials.price-history-table', ['histories' => $histories, 'type' => 'supplier price'])
                    </div>
                @endif
                
                {{-- Name Tab --}}
                @if ($activeTab === 'name')
                    <div class="tab-pane active">
                        @include('livewire.histories.partials.name-history-table', ['histories' => $histories])
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
