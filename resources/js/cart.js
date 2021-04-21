$(function () {
    toastr.options = {
        "closeButton": false,
        "debug": false,
        "newestOnTop": false,
        "progressBar": false,
        "positionClass": "toast-top-right",
        "preventDuplicates": false,
        "onclick": null,
        "showDuration": "300",
        "hideDuration": "1000",
        "timeOut": "5000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    };

    $('.jquery-select2-customer').select2({
        placeholder: 'Select a customer',
        allowClear: true
    });

    $('.jquery-select2-customer').on('select2:select', function (e) {
        addCutomer(1);
    });

    $('.jquery-select2-customer').on('select2:clear', function (e) {
        addCutomer(0);
    });

    $(document).on('change', '#paymentType', function () {
        if ($(this).val() == "Credit" || $(this).val() == "Trucking" || $(this).val() == "N/A") {
            $('.cash-form-wrapper').hide();
        }else{
            $('.cash-form-wrapper').show();
        }
    });

    $(document).on('change', '.jquery-add-size-qty', function () {
        addToCartBySize($(this), $(this).data('item-id'), $(this).val(), $(this).find('option:selected').data('quantity'), $(this).parents('.item-wrapper').find('.item-quantity').text());
    });

    // AJAX
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).on('click', '.jquery-cart-qty-decrease', function () {
        var qty = $(this).parents('.qty-wrapper').find('.jquery-qty-input').val();

        if (qty <= 0) {
            return;
        }

        qty = qty - 1;

        $(this).parents('.qty-wrapper').find('.jquery-qty-input').val(qty);

        addToCart($(this), qty, 'decrease');
    });

    $(document).on('click', '.jquery-cart-qty-increase', function () {
        var qty = $(this).parents('.qty-wrapper').find('.jquery-qty-input').val();

        qty++;

        $(this).parents('.qty-wrapper').find('.jquery-qty-input').val(qty);

        addToCart($(this), qty, 'increase');
    });

    $(document).on('keyup', '.jquery-qty-input', function () {
        var __this = $(this);
        setTimeout(function(){
            var qty = __this.val();
            addToCart(__this, qty, 'manual');
        }, 800);

    });

    $(document).on('keyup', '.jquery-cart-item-discount', function () {
        var __this = $(this);
        setTimeout(function(){
            var item_discount = __this.val();
            addItemDiscount(__this, item_discount);
        }, 1000);

    });

    $(document).on('keyup', '.jquery-discount', function () {
        setTimeout(function(){
            discount();
        }, 1500);
    });

    $(document).on('keyup', '.jquery-delivery-charge', function () {
        setTimeout(function(){
            deliveryCharge();
        }, 1500);
    });

    $(document).on('keyup', '.jquery-cash', function () {
        var total_payable = parseFloat($('.jquery-payable').val());
        var cash = parseFloat($('#cash').val());

        if (cash) {
            var change = parseFloat(cash - total_payable).toFixed(2);
            $('.jquery-change').html(change);
        }else{
            $('.jquery-change').html('00.00');
        }

    });

    $(document).on('click', '.jquery-cart-item-remove', function () {
        cartItemRemove($(this));
    });

    $(document).on('click', '.jquery-open-checkout-modal', function () {
        openChargeModal($(this));
    });

    $(document).on('click', '.jquery-checkout', function () {
        checkout($(this));
    });

    $(document).on('click', '.jquery-add-to-cart', function (event) {
        event.preventDefault();
        
        addToCart($(this), 1, 'increase', true);
    });

    $(document).on('click', '.btn-delete-size', function (event) {
        event.preventDefault();
        
        $.ajax({
            url: '/cart/' + $(this).data('cart-id') + '/cartItem/' + $(this).data('cart-item-id')
                + '/size/' + $(this).data('size-id') + '/detach',
            type: 'POST',
            data: {
                cart: $(this).data('cart-id'),
                cartItem: $(this).data('cart-item-id'),
                size: $(this).data('size-id'),
            },
            success:function(html) {
                $('.basket-wrapper').html(html);
                $('.jquery-select2-customer').select2({
                    placeholder: 'Select a customer',
                    allowClear: true
                });

                toastr.success('The size was detached to cart item.');
            },
            error: function (error) {
                console.log('this is the error', error);
                toastr.error("Something went wrong. Please try again.");
            },
        });
    });

    
});

function openChargeModal(__this)
{
    $.ajax({
        url: __this.data('route'),
        type: 'GET',
        beforeSend: function(){
            $('.jquery-modal-checkout-body').html('<i class="spinner-border spinner-border-sm mr-2"></i> Opening checkout form.');
        },
        success:function(html) {
            $('.jquery-modal-checkout-body').html(html);
        },
        complete:function(){
            __this.html('Checkout').prop( "disabled", false );
        },
        error: function (error) {
            Swal.fire('Something went wrong. Please try again or contact your system administrator.');
        },
    });
}

function checkout(__this)
{
    if ($('#paymentType').val() == "Credit") {
        $('#cash').val('');
        if ($('.jquery-select2-customer').val().length <= 0) {
            Swal.fire('Please add customer to this basket.');
            return;
        }
    }

    if ($('#paymentType').val() == "Cash") {
        if (parseFloat($('.jquery-payable').val()) > parseFloat($('#cash').val()) || $('#cash').val().length < 0) {
            Swal.fire('Cash must greater than or equal to payable.');
            return;
        }
    }

    setTimeout(function(){
        $.ajax({
            url: __this.data('route'),
            type: 'POST',
            data: {
                payment_type: $('#paymentType').val(),
                cash: $('#cash').val(),
                payable: parseFloat($('.jquery-payable').val())
            },
            beforeSend: function(){
                __this.html('<i class="spinner-border spinner-border-sm mr-2"></i>').prop( "disabled", true );
            },
            success:function(data) {
                if (data.status == "success") {
                    $('#cash').val(0);
                    window.location.href = '/reports/cart/' + data.cartId + '/receipt-detail';
                } else if (data.status == "credited") {
                    window.location.href = '/collections/customers/' + data.customerId + '/transaction';
                } else {
                    Swal.fire(data.message);
                }
                
            },
            complete:function(){
                __this.html('Checkout').prop( "disabled", false );
            },
            error: function (error) {
                Swal.fire('Something went wrong. Please try again or contact your system administrator.');
            },
        });
    }, 300);
}

function addToCart(__this, qty, state, isNew = false)
{
    $.ajax({
        url: '/cart/' + $('.jquery-cart-id').val() + '/item/' + __this.parents('.item-wrapper').find('.jquery-item-id').val(),
        type: 'POST',
        data: {
            qty: qty,
            state: state
        },
        beforeSend: function(){
            __this.html('<i class="spinner-border spinner-border-sm mr-2"></i>').prop( "disabled", true );
        },
        success:function(html) {
            let item = __this.parents('.item-wrapper').find('.jquery-item-name').text();
            
            if(isNew) {
                toastr.success(item + ' has been added to the basket.');
            }

            $('.basket-wrapper').html(html);
            $('.jquery-select2-customer').select2({
                placeholder: 'Select a customer',
                allowClear: true
            });
        },
        complete:function(){
            __this.html('<i class="ki ki-plus icon-xs"></i> Cart').prop( "disabled", false );
        },
        error: function (error) {
            console.log('this is the error', error);
            toastr.error("Something went wrong. Please try again.");
        },
    });
}

function addItemDiscount(__this, item_discount)
{
    $.ajax({
        url: '/cart/' + $('.jquery-cart-id').val() + '/cartItem/' + __this.data('cartitem') + '/add-item-discount',
        type: 'POST',
        data: {
            item_discount: item_discount
        },
        beforeSend: function(){
        },
        success:function(html) {
            basket();
        },
        complete:function(){
            __this.html('<i class="ki ki-plus icon-xs"></i> Cart').prop( "disabled", false );
        },
        error: function (error) {
            console.log('this is the error', error);
            toastr.error("Something went wrong. Please try again.");
        },
    });
}

function addCutomer(attach)
{
    if ($('.jquery-cart-id').val().length <= 0) {
        return;
    }

    $.ajax({
        url: '/cart/' + $('.jquery-cart-id').val() + '/customer',
        type: 'POST',
        data: {
            customer: $('.jquery-select2-customer').val(),
            attach: attach
        },
        success:function(data) {
            if(data.action == 'attach') {
                $('.jquery-add-qty').show();
            } else {
                $('.jquery-add-qty').hide();
            }

            toastr.success(data.message);
        },
        error: function (error) {
            console.log(data);
            toastr.remove();
            toastr.error("Something went wrong. Please try again.");
        },
    });
}

function cartItemRemove(__this)
{
    var tempHtml = "";
    $.ajax({
        url: '/cart/cartItem/' + __this.parents('.item-wrapper').data('cartitem'),
        type: 'DELETE',
        beforeSend: function(){
            tempHtml = __this.html();
            __this.html('<i class="spinner-border spinner-border-sm mr-2"></i>').prop( "disabled", true );
        },
        success:function(data) {
            toastr.success(__this.parents('.item-wrapper').find('.jquery-item-name').text() + ' is removed from the basket.');
        },
        complete:function(){
            basket();
        },
        error: function (error) {
            toastr.error("Something went wrong. Please try again.");
        },
    });
}

function basket()
{
    var customer_id = $('.jquery-select2-customer').val().length > 0 ? $('.jquery-select2-customer').val() : null;
    $.ajax({
        url: '/cart/basket',
        type: 'POST',
        data: {
            cart_id: $('.jquery-cart-id').val()
        },
        success:function(html) {
            $('.basket-wrapper').html(html);
            $('.jquery-select2-customer').select2({
                placeholder: 'Select a customer',
                allowClear: true
            });
        },
        error: function (error) {
            console.log('this is the error', error);
            toastr.error("Something went wrong. Please try again.");
        },
    });
}

function discount()
{
    if ($('.jquery-cart-id').val().length <= 0) {
        return;
    }

    $.ajax({
        url: '/cart/' + $('.jquery-cart-id').val() + '/discount',
        type: 'POST',
        data: {
            discount: $('.jquery-discount').val()
        },
        success:function(html) {
            basket();

            toastr.remove();
            toastr.success("Discount has been added to this basket.");
        },
        error: function (error) {
            toastr.remove();
            toastr.error("Something went wrong. Please make sure your discount value is valid");
        },
    });
}

function deliveryCharge() {
    if ($('.jquery-cart-id').val().length <= 0) {
        return;
    }

    $.ajax({
        url: '/cart/' + $('.jquery-cart-id').val() + '/deliveryCharge',
        type: 'POST',
        data: {
            deliveryCharge: $('.jquery-delivery-charge').val()
        },
        success:function(html) {
            basket();

            toastr.remove();
            toastr.success("Delivery charge has been added to this basket.");
        },
        error: function (error) {
            toastr.remove();
            toastr.error("Something went wrong. Please make sure your delivery charge value is valid.");
        },
    });
}

function addToCartBySize(__this, item_id, size_id, size_quantity, item_quantity)
{
    if ($('.jquery-cart-id').val().length <= 0) {
        Swal.fire(
            "",
            "Something went wrong. Please try again or contact your system administrator",
            "error")
        .then(() => {
            __this.prop('selectedIndex',0);
          });
        return;
    }

    if (parseFloat(size_quantity) > parseFloat(item_quantity)) {
        Swal.fire(
            "",
            "Item's quantity is not enough.",
            "warning")
        .then(() => {
            __this.prop('selectedIndex',0);
          });
        
        return;
    }

    if ($('.jquery-select2-customer').val().length <= 0) {
        Swal.fire(
            "",
            "Please select customer.",
            "warning")
        .then(() => {
            __this.prop('selectedIndex',0);
          });
          
        return;
    }

    $.ajax({
        url: '/cart/' + $('.jquery-cart-id').val() + '/item/' + __this.parents('.item-wrapper').find('.jquery-item-id').val() + '/size/' + size_id,
        type: 'POST',
        data: {},
        success:function(html) {
            $('.basket-wrapper').html(html);

            $('.jquery-select2-customer').select2({
                placeholder: 'Select a customer',
                allowClear: true
            });

            __this.prop('selectedIndex',0);
        },
        error: function (error) {
            toastr.remove();
            toastr.error("Something went wrong. Please make sure your discount value is valid");
        },
    });
}
