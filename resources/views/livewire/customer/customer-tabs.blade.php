<div>
    <div class="card card-custom gutter-b">
        <div class="d-flex justify-content-between align-items-center py-5 px-10">
            <ul class="nav nav-tabs nav-tabs-line">
                <li class="nav-item">
                    <a wire:click="changeTabDisplay('transactions')" 
                        class="nav-link @if ($customerTab == 'transactions') active @endif 
                            cursor-pointer">Transactions</a>
                </li>
                <li class="nav-item">
                    <button wire:click.prevent="changeTabDisplay('discounts')" 
                        class="nav-link @if ($customerTab == 'discounts') active @endif  
                            cursor-pointer">Discounts</button>
                </li>
                <li class="nav-item">
                    <button wire:click.prevent="changeTabDisplay('wallet-transactions')" 
                        class="nav-link @if ($customerTab == 'wallet-transactions') active @endif  
                            cursor-pointer">Wallet Transactions</button>
                </li>
                @if(config('modules.lending') && $customer->borrower)
                    <li class="nav-item">
                        <button wire:click.prevent="changeTabDisplay('loans')" 
                            class="nav-link @if ($customerTab == 'loans') active @endif  
                                cursor-pointer">Loans</button>
                    </li>
                @endif
                <li class="nav-item">
                    <a href="/customers/{{ $customer->id }}?customerTab={{ urldecode('upload-image') }}" 
                        class="nav-link @if ($customerTab == 'upload-image') active @endif  
                            cursor-pointer">Upload Image</a>
                </li>
            </ul>
            <div class="d-flex align-items-center">
                @if($customerTab != 'wallet-transactions' && $customerTab != 'discounts' && $customerTab != 'upload-image')
                    <div class="form-group mb-0 mr-2">
                        <div class="input-group">
                            <input wire:model="search" type="search" class="form-control" name="search"
                                placeholder="Search for..." />
                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                @endif
                @if($customerTab == 'discounts')
                    <button class="btn btn-sm btn-primary ml-5 whitespace-no-wrap"
                        wire:click="$emit('openModal', 'customer.discounts.form', {{ json_encode(['customerId' => $customer->id]) }})">
                        <i class="flaticon-add icon-md"icon-md"></i> Add Customer Discount
                    </button>
                @endif
            </div>
        </div>
        <div class="card-body pt-0">
            <div wire:loading class="col-md-12 my-3">
                <div class="w-100 d-flex justify-content-center align-items-center">
                    <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                    <span class="text-dark-75 text-xl">Loading...</span>
                </div>
            </div>
            <div wire:loading.remove>
                @switch($customerTab)
                    @case('transactions')
                            @livewire('customer.transaction', ['customerId' => $customer->id, 'search' => $search])
                        @break
                    @case('discounts')
                            @livewire('customer.discounts.index', ['customerId' => $customer->id, 'search' => $search])
                        @break
                    @case('wallet-transactions')
                            @livewire('customer.wallet.transaction', ['walletId' => $customer->wallet->id])
                        @break
                    @case('loans')
                            @livewire('customer.loans.index', ['customerId' => $customer->id, 'search' => $search])
                        @break
                    @case('upload-image')
                            @livewire('upload-image.upload-image', ['imageId' => $customer->id, 'model' => App\Models\Customer::class])
                        @break
                @endswitch
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
         $(document).ready(function() {
            renderSourceSelect();
            renderTypeSelect();

            window.addEventListener('wallet-transaction-selects', function() {
                    renderSourceSelect();
                    renderTypeSelect();
                });

            function renderSourceSelect()
            {
                $('#source').select2({
                    placeholder: 'Select source.',
                    width: "100%",
                    // disabled: @this.loanPenalty.id ? true : false,
                });

                
                $('#source').on('change', function (e) {
                    @this.set('selectedSource', e.target.value);
                });
            }

            function renderTypeSelect()
            {
                $('#type').select2({
                    placeholder: 'Select type.',
                    width: "100%",
                    // disabled: @this.loanPenalty.id ? true : false,
                });

              
                $('#type').on('change', function (e) {
                    @this.set('selectedType', e.target.value);
                });
            }
         });
    </script>
@endpush
