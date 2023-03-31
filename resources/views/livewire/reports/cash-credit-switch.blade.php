<div>
    <a wire:click="openSwitchPaymentTypeAlert({{ $cart->id }})" class="navi-link cursor-pointer">
        <span class="navi-icon">
            <i class="fas fa-sync-alt"></i>
        </span>
        @if ($cart->payment_type == App\Enums\ModeOfPayment::CASH)
            <span class="navi-text">Cash to Credit</span>
        @elseif ($cart->payment_type == App\Enums\ModeOfPayment::CREDIT)
            <span class="navi-text">Credit to Cash</span>
        @endif
    </a>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            window.addEventListener('switch-payment-type-password-input', function(event) {
                Swal.fire({
                    title: @this.alertTitle,
                    icon: 'warning',
                    type: 'warning',
                    html: '<input id="switch-payment-type-password" type="password" placeholder="Enter password." class="swal2-input">',
                    customClass: 'swal2-overflow',
                    confirmButtonText: 'Convert',
                    cancelButtonText: 'Cancel',
                    showCancelButton: true,
                    showCloseButton: false,
                    reverseButtons: true,
                    preConfirm: function() {
                        return new Promise((resolve, reject) => {
                            const cartId = event.detail.cart.id;
                            @this.validateSwitchPaymentTypePassword(
                                cartId, {
                                    'password': $('#switch-payment-type-password').val()
                                }
                            ).then(validationMessage => {
                                if (validationMessage) {
                                    swal.showValidationMessage(validationMessage);
                                    Swal.enableButtons();
                                } else {
                                    swal.resetValidationMessage();
                                    resolve({
                                        'password': $('#switch-payment-type-password').val(),
                                    });
                                }
                            });
                        });
                    },
                }).then(function(result) {
                    if (result.value) {
                       @this.switchPaymentType();
                    }
                });
            });

            window.addEventListener('has-payment-alert', function() {
                Swal.fire({
                    title: 'Cannot Proceed',
                    text: 'The collection transaction of this receipt already has a payment. Please revert first the payment before converting the payment type to cash.',
                    icon: 'warning',
                    type: 'warning',
                    customClass: 'swal2-overflow',
                    cancelButtonText: 'Close',
                    showCancelButton: true,
                    showConfirmButton: false
                });
            });

            window.addEventListener('success-message', function(event) {
                Swal.fire({
                    title: 'Success',
                    timer: 5000,
                    text: event.detail.successMessage,
                    icon: 'success',
                    type: 'success',
                    customClass: 'swal2-overflow',
                    showCancelButton: false,
                    showConfirmButton: false
                });
            });
        });
    </script>
@endpush
