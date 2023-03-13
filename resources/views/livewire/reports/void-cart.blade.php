<div>
    <a wire:click="openVoidAlert({{ $cart->id }})" class="navi-link cursor-pointer">
        <span class="navi-icon">
            <i class="fas fa-times"></i>
        </span>
        <span class="navi-text">Void Cart</span>
    </a>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            window.addEventListener('void-cart-password-input', function(event) {
                Swal.fire({
                    title: 'Void Cart?',
                    icon: 'warning',
                    type: 'warning',
                    html: '<input id="void-cart-password" type="password" placeholder="Enter password." class="swal2-input">',
                    customClass: 'swal2-overflow',
                    confirmButtonText: 'Void',
                    cancelButtonText: 'Cancel',
                    showCancelButton: true,
                    showCloseButton: false,
                    reverseButtons: true,
                    preConfirm: function() {
                        return new Promise((resolve, reject) => {
                            const cartId = event.detail.cart.id;
                            @this.validateVoidPassword(
                                cartId, {
                                    'password': $('#void-cart-password').val()
                                }
                            ).then(validationMessage => {
                                if (validationMessage) {
                                    swal.showValidationMessage(validationMessage);
                                    Swal.enableButtons();
                                } else {
                                    swal.resetValidationMessage();
                                    resolve({
                                        'password': $('#void-cart-password').val(),
                                    });
                                }
                            });
                        });
                    },
                }).then(function(result) {
                    if (result.value) {
                        window.location = "{{ route('cart.voidCart', $cart->id) }}";
                    }
                });
            });
        });
    </script>
@endpush
