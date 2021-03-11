<div class="container1 d-flex justify-content-between">
    <div class="left-side">
        <div class="pos__header d-flex justify-content-between align-items-start my-5">
            <div class="ml-8 pos__header-logo">
                <a href="{{ route('dashboard') }}" class="text-secondary pos__header-logo--name">
                    <img src="{{ asset('images/logo/sd-logo-blue.png') }}" alt="" class="h-30 w-80">
                </a>
            </div>
            <div class="search mr-8 d-flex align-items-center">
                <input wire:model="search" type="text" class="search__field input-group h-10 p-5" placeholder="Search Item">
                <svg class="search__icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
        </div>
        <div class="menu">
            <div class="menu__items d-flex justify-content-start align-items-center">
                {{-- <button value="all" class="menu__items-item text-secondary mr-8 text-nowrap">All Items</button> --}}
                @foreach($sections as $section)
                    {{-- <input class="menu__items-item text-secondary mr-8 text-nowrap" type="radio" name="section" value="{{ $section->id }}"> --}}
                    <button value="all" class="menu__items-item text-secondary mr-8 text-nowrap">All Items</button>
                @endforeach
                <a href="#" class="menu__items-item text-secondary mr-8 text-nowrap">Alcohol</a>
                <a href="#" class="menu__items-item text-secondary mr-8 text-nowrap">Cold Drinks</a>
                <a href="#" class="menu__items-item text-secondary mr-8 text-nowrap">Appliances</a>
                <a href="#" class="menu__items-item text-secondary mr-8 text-nowrap">Essentials</a>
                <a href="#" class="menu__items-item text-secondary mr-8 text-nowrap">Kitchenomics</a>
                <a href="#" class="menu__items-item text-secondary mr-8 text-nowrap">Hardware</a>
                <a href="#" class="menu__items-item text-secondary mr-8 text-nowrap">Beverages</a>
                <a href="#" class="menu__items-item text-secondary mr-8 text-nowrap">Tea</a>
            </div>
        </div>
        <div wire:loading.delay.class="opacity-50" class="items d-flex justify-content-start align-items-start flex-wrap">
            @foreach($items as $item)
                <a wire:click="addToBasket({{ $cart->id }}, {{ $item->id }})" @if($loop->last) id="last_item"@endif class="items__item d-flex flex-col justify-content-between">
                    <div class="items__item-info d-flex flex-col justify-content-between">
                        <div class="items__item-info-title d-flex flex-col justify-content-start">
                                <span class="items__item-info-title--name text-secondary d-inline-block text-truncate">
                                    {{ $item->name }}
                                </span>
                            <span class="items__item-info-title--desc">
                                @if($item->brand && $item->brand->name) {{ $item->brand->name }} @endif
                            </span>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="items__item-info-price d-flex align-self-end">@money($item->price ?? 0, 'PHP')</span>
                        @if($item->thumbnails()->first() && $item->thumbnails()->first()->thumbnail_url)
                            <div class="items__item-info-pic d-flex align-self-end">
                                <img src="{{ $item->thumbnails()->first()->thumbnail_url }}" class="h-30 w-30 d-flex align-self-center rounded-md" alt="{{ $item->name }} image.">
                            </div>
                        @else
                            <div class="symbol symbol-50 symbol-light-success">
                                <div class="symbol-label font-size-h3">
                                    @if($item)
                                        {{ strToUpper(substr($item->name, 0, 3)) }}
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </a>
            @endforeach

            @if($loadAmount >= $totalItems)
                <p class="text-gray-600 text-center text-lg font-medium items__item">No items remaining!</p>
            @endif
        </div>
    </div>
    <div class="right-side">
        <div class="transaction p-5">
            <div class="transaction__header d-flex justify-content-between align-items-center">
                <span class="transaction__header--1">Transaction</span>
                <div class="transaction__header-2 d-flex align-items-center">
                    <a href="{{ route('small_pos.kitchen_monitor') }}">
                        <svg class="transaction__header-2--icon text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                          </svg>
                    </a>
                    <a href="{{ route('small_pos.cart') }}">
                        <svg class="transaction__header-2--icon text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </a>
                    <button wire:click="confirmClear({{ $cart->id }})" type="submit" class="transaction__header-2--btn">Clear all</button>
                </div>
            </div>
            <div class="transaction__customer d-flex align-items-center">
                <input wire:model="customer" type="text" class="transaction__customer-field" placeholder="Customer">
            </div>
            <div class="transaction__items">
                @if (isset($cart))
                    <input type="hidden" value="{{ $cart->id }}">
                <!--begin::Shopping Cart-->
                    @foreach($cart->cartItems()->paginate() as $cartItem)
                        <div class="transaction__items-item d-flex align-items-center">
                            <div class="transaction__items-item-label d-flex align-items-center col-4">
                                @if($cartItem->item->thumbnails()->first() && $cartItem->item->thumbnails()->first()->thumbnail_url)
                                    <img src="{{ $cartItem->item->thumbnails()->first()->thumbnail_url }}" class="transaction__items-item-label--pic mr-2" alt="{{ $item->name }} image.">
                                @else
                                    <div class="symbol symbol-35 symbol-light-success">
                                        <div class="symbol-label font-size-h5 mr-2">
                                            @if($cartItem->item)
                                                {{ strToUpper(substr($cartItem->item->name, 0, 3)) }}
                                            @endif
                                        </div>
                                    </div>
                                @endif
                                <div class="transaction__items-item-label-labels d-flex flex-col">
                                    <span class="transaction__items-item-label-labels--name text-secondary d-inline-block text-truncate">
                                        {{ $cartItem->item->name }}
                                    </span>
                                    <span class="transaction__items-item-label-labels--desc">
                                        @if($cartItem->item->brand && $cartItem->item->brand->name) 
                                            {{ $cartItem->item->brand->name }}
                                        @endif
                                    </span>
                                </div>
                            </div>
                            <div class="transaction__items-item-quantity d-flex justify-content-center col-4">
                                @if($cartItem->quantity > 0 && $cartItem->quantity === 1)
                                    <a wire:click="confirmDelete({{ $cartItem->id }})" class="transaction__items-item-quantity-del text-danger">
                                        <svg class="transaction__items-item-quantity-del--icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </a>
                                @else
                                    <a wire:click="decreaseQuantity({{ $cartItem->id }})" class="transaction__items-item-quantity-sub text-secondary">
                                        <i wire:loading wire:target="decreaseQuantity({{ $cartItem->id }})" class="text-center spinner-border spinner-border-sm ml-2 mt-2"></i>
                                        <svg wire:loading.remove wire:target="decreaseQuantity({{ $cartItem->id }})" class="transaction__items-item-quantity-sub--icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 12H6" />
                                        </svg>
                                    </a>
                                @endif
                                
                                <input wire:model.debounce.500ms="selectedItemsQuantities.{{ $cartItem->id }}" type="text" class="transaction__items-item-quantity-field mx-1">

                                <a wire:click="increaseQuantity({{ $cartItem->id }})" class="transaction__items-item-quantity-add text-secondary">
                                    <i wire:loading wire:target="increaseQuantity({{ $cartItem->id }})" class="text-center spinner-border spinner-border-sm ml-2 mt-2"></i>
                                    <svg wire:loading.remove wire:target="increaseQuantity({{ $cartItem->id }})" class="transaction__items-item-quantity-add--icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                </a>
                            </div>
                            <div class="transaction__items-item-price col-4">
                                <span class="transaction__items-item-price-label">
                                    @money($cartItem->item->price * $cartItem->quantity ?? 0, 'PHP')
                                </span>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
            <div class="transaction__vat">
                <div class="transaction__vat-sales d-flex justify-content-between align-items-center">
                    <span class="transaction__vat-sales--label label-text text-secondary">Vatable Sales:</span>
                    <span class="transaction__vat-sales--value label-text text-secondary">
                        @money($vatableSales ?? 0, 'PHP')
                    </span>
                </div>
                <div class="transaction__vat-amount d-flex justify-content-between align-items-center">
                    <span class="transaction__vat-amount--label label-text text-secondary">Vatable Amount:</span>
                    <span class="transaction__vat-amount--value label-text text-secondary">
                        @money($vatAmount ?? 0, 'PHP')
                    </span>
                </div>
                <div class="transaction__vat-discount d-flex justify-content-between align-items-center">
                    <span class="transaction__vat-discount--label label-text text-secondary">Discount:</span>
                    <span class="transaction__vat-discount--value label-text text-secondary">₱0.00</span>
                </div>
                <div class="transaction__vat-total d-flex justify-content-between align-items-center">
                    <span class="transaction__vat-total--label total-text text-secondary">Total:</span>
                    <span class="transaction__vat-total--value total-text text-secondary">
                        @money($totalAmount ?? 0, 'PHP')
                    </span>
                </div>
            </div>
            <div class="transaction__btn d-flex flex-col">
                <a wire:target="checkout({{ $cart->id }})" class="transaction__btn-checkout text-white">CHECKOUT</a>
                {{-- <a  href="{{ route('small_pos.checkout') }}" class="transaction__btn-checkout text-white">CHECKOUT</a> --}}
                <a wire:click="save()" class="transaction__btn-save text-white">SAVE</a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        window.addEventListener('swal:confirmDelete', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    Swal.fire(
                        "Added successfully!",
                        "The cart item was removed.",
                        "success"
                    );
                    @this.removeBasketItem(event.detail.cartItemId);
                } else if (result.dismiss === "cancel") {
                    Swal.fire(
                        "Cancelled",
                        "The cart item was not removed.",
                        "error"
                    );
                }
            });
        });

        window.addEventListener('swal:confirmClear', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    Swal.fire(
                        "Added successfully!",
                        "The cart items was cleared.",
                        "success"
                    );
                    @this.clearAll(event.detail.cartId);
                } else if (result.dismiss === "cancel") {
                    Swal.fire(
                        "Cancelled",
                        "The cart item was not cleared.",
                        "error"
                    );
                }
            });
        });

        const lastItem = document.getElementById('last_item')
                    const options = {
                        root: null,
                        threshold: 1,
                        rootMargin: '0px'
                    }
   
        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    @this.loadMore()
                }
            })
        })

        observer.observe(lastItem)
    </script>
@endpush