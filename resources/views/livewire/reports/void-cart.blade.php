<div>
    <a wire:click="confirmCancelCart({{ $cart->id }})" class="navi-link cursor-pointer">
        <span class="navi-icon">
            <i class="fas fa-times"></i>
        </span>
        <span class="navi-text">Cancel Cart</span>
    </a>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            window.addEventListener('cancel-cart-password-input', function(event) {
                Swal.fire({
                    title: 'Cancel Cart',
                    icon: 'warning',
                    html: `
                        <span class="mb-2 font-weight-bolder"> ${'DR #' + event.detail.cart.dr_number || 'SI #' + event.detail.cart.si_number || 'N/A'} </span>
                        <input id="cancel-cart-password" type="password" placeholder="Enter password" class="swal2-input">
                        <input id="manager-code" type="text" placeholder="Enter manager's code" class="swal2-input">
                            <span class="text-md text-dark-75 font-normal">Are you sure you want to do this?</span>
                    `,
                    customClass: 'swal2-overflow',
                    confirmButtonText: 'Yes',
                    cancelButtonText: 'Cancel',
                    showCancelButton: true,
                    showCloseButton: false,
                    reverseButtons: true,
                    preConfirm: function() {
                        return new Promise((resolve, reject) => {
                            const password = $('#cancel-cart-password').val();
                            const managerCode = $('#manager-code').val();
                            const cartId = event.detail.cart.id;

                            if (!password) {
                                Swal.showValidationMessage('Please enter your password.');
                                return;
                            }
                            if (!managerCode) {
                                Swal.showValidationMessage('Please enter the manager\'s code.');
                                return;
                            }

                            // Validate both password and manager code in Livewire
                            Promise.all([
                                @this.validateUserPassword(cartId, { password }),
                                @this.validateManagerCode(cartId, { manager_code: managerCode })
                            ]).then(([passwordValidation, codeValidation]) => {
                                if (passwordValidation) {
                                    Swal.showValidationMessage(passwordValidation);
                                    Swal.enableButtons();
                                } else if (codeValidation) {
                                    Swal.showValidationMessage(codeValidation);
                                    Swal.enableButtons();
                                } else {
                                    Swal.resetValidationMessage();
                                    resolve({ password, manager_code: managerCode });
                                }
                            });
                        });
                    },
                }).then(function(result) {
                    if (result.value) {
                        @this.cancelCart(event.detail.cart);
                    }
                });
            });
        });
    </script>
@endpush
