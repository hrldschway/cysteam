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
        addCutomer();
    });

    $('.jquery-select2-customer').on('select2:clear', function (e) {
        console.log('clear event');
    });

    $(document).on('change', '#paymentType', function () {
        if ($(this).val() == "Credit" || $(this).val() == "Trucking") {
            $('.cash-form-wrapper').hide();
        }else{
            $('.cash-form-wrapper').show();
        }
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
        cartItemQty($(this), qty);
    });

    $(document).on('click', '.jquery-cart-qty-increase', function () {
        var qty = $(this).parents('.qty-wrapper').find('.jquery-qty-input').val();

        qty++;

        $(this).parents('.qty-wrapper').find('.jquery-qty-input').val(qty);

        cartItemQty($(this), qty);
    });

    $(document).on('keyup', '.jquery-qty-input', function () {
        var __this = $(this);
        setTimeout(function(){
            var qty = __this.val();
            cartItemQty(__this, qty);
        }, 1000);
        
    });

    $(document).on('keyup', '.jquery-discount', function () {
        setTimeout(function(){
            discount();
        }, 1500);
    });

    $(document).on('keyup', '.jquery-cash', function () {
        var total_payable = parseFloat($('.jquery-payable').text());
        var cash = parseFloat($('#cash').val());

        if (cash) {
            var change = parseFloat(cash - total_payable).toFixed(2);
            console.log('change', change);
            $('.jquery-change').html(change);
        }else{
            $('.jquery-change').html('00.00');
        }
        
    });

    $(document).on('click', '.jquery-cart-item-remove', function () {
        cartItemRemove($(this));
    });

    $(document).on('click', '.jquery-open-checkout-modal', function () {
        getCart($(this));
    });
    $(document).on('click', '.jquery-checkout', function () {
        checkout($(this));
    });

    $(document).on('click', '.jquery-add-to-cart', function (event) {
        event.preventDefault();

        addToCart($(this));
    });
});

function getCart(__this)
{  
    $.getJSON( __this.data('route'), function(data) {
        $('.jquery-payable').html(data.payable);
    })
    .done(function() {
        console.log( "second success" );
    })
    .fail(function() {
        console.log( "error" );
    })
    .always(function() {
        console.log( "complete" );
    });
}

function checkout(__this)
{
    var customer_id = $('.jquery-select2-customer').val().length > 0 ? $('.jquery-select2-customer').val() : null;
    if ($('#paymentType').val() == "Credit") {
        $('#cash').val('');
        if ($('.jquery-select2-customer').val().length <= 0) {
            Swal.fire('Please add customer to this basket.');
            return;
        }
    }

    if ($('#paymentType').val() == "Cash") {
        if (parseFloat($('.jquery-payable').text()) > parseFloat($('#cash').val()) || $('#cash').val().length <= 0) {
            Swal.fire('Cash must greater than or equal to payable.');
            return;
        }
    }

    setTimeout(function(){
        $.ajax({
            url: __this.data('route') + '?customer='+customer_id,
            type: 'POST',
            data: {
                payment_type: $('#paymentType').val(),
                cash: $('#cash').val()
            },
            beforeSend: function(){
                __this.html('<i class="spinner-border spinner-border-sm mr-2"></i>').prop( "disabled", true );
            },
            success:function(html) {
                $('#cash').val('');
                
                Swal.fire({
                    title: "Success",
                    text: "Page will refresh in 3 seconds",
                    icon: "success",
                    buttonsStyling: false,
                    confirmButtonText: "Close",
                    customClass: {
                        confirmButton: "btn btn-success"
                    },
                    timer: 3000
                }).then(function(result) {
                    if (result.value || result.dismiss === "timer") {
                        location.reload();
                    }
                });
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

function addToCart(__this)
{   
    var customer_id = $('.jquery-select2-customer').val().length > 0 ? $('.jquery-select2-customer').val() : null;
    $.ajax({
        url: '/cart/medicine/' + __this.data('medicine') + '?customer=' + customer_id,
        type: 'POST',
        beforeSend: function(){
            __this.html('<i class="spinner-border spinner-border-sm mr-2"></i>').prop( "disabled", true );
        },
        success:function(html) {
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
        },
    });
}

function cartItemQty(__this, qty)
{
    var tempHtml = "";
    var customer_id = $('.jquery-select2-customer').val().length > 0 ? $('.jquery-select2-customer').val() : null;
    $.ajax({
        url: '/cart/cartItem/' + __this.parents('.item-wrapper').data('cartitem') + '?customer=' + customer_id,
        type: 'POST',
        data: {
            qty: qty
        },
        beforeSend: function(){
            if (__this.data('element') == "button") {
                tempHtml = __this.html();
                __this.html('<i class="spinner-border spinner-border-sm mr-2"></i>').prop( "disabled", true );
            }
        },
        success:function() {
            basket();
        },
        error: function (error) {
            if (__this.data('element') == "button") {
                __this.html(tempHtml).prop( "disabled", false );
            }
            console.log('this is the error', error);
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
        success:function() {
            toastr.success(__this.parents('.item-wrapper').find('.jquery-product-name').text() + ' is removed from the basket.');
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
        url: '/cart/basket?customer=' + customer_id,
        type: 'POST',
        success:function(html) {
            $('.basket-wrapper').html(html);
            $('.jquery-select2-customer').select2({
                placeholder: 'Select a customer',
                allowClear: true
            });
        },
        error: function (error) {
            console.log('this is the error', error);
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
            toastr.remove();
            toastr.success("Discount has been added to this basket.");
        },
        error: function (error) {
            toastr.remove();
            toastr.error("Something went wrong. Please make sure your discount value is valid");
        },
    });
}

function addCutomer()
{
    if ($('.jquery-cart-id').val().length <= 0) {
        return;
    }

    $.ajax({
        url: '/cart/' + $('.jquery-cart-id').val() + '/customer/' + $('.jquery-select2-customer').val(),
        type: 'POST',
        success:function() {
            toastr.success("Customer has been attached to this basket.");
        },
        error: function (error) {
            toastr.remove();
            toastr.error("Something went wrong. Please try again.");
        },
    });
}