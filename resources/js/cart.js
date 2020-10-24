$(function () {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).on('click', '.jqueryAddToCart', function (event) {
        event.preventDefault();

        addToCart($(this));
    });
});

function addToCart(__this)
{   
    $.ajax({
        url: '/cart/medicine/' + __this.data('medicine'),
        contentType : "application/json",
        type: 'POST',
        dataType: 'json',
        beforeSend: function(){
            __this.html('<i class="spinner-border spinner-border-sm mr-2"></i>').prop( "disabled", true );
        },
        success:function(data) {
            console.log('sucess', data);
        },
        complete:function(){
            __this.html('+ Cart').prop( "disabled", false );
            basket();
        },
        error: function (error) {
            console.log('this is the error', error);
        },
    });
}

function basket()
{
    $.ajax({
        url: '/cart/basket',
        contentType : "application/json",
        type: 'GET',
        dataType: 'json',
        success:function(data) {
            console.log('basket', data);
        },
        error: function (error) {
            console.log('this is the error', error);
        }
    });
}
