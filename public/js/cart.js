/******/ (function(modules) { // webpackBootstrap
/******/ 	// The module cache
/******/ 	var installedModules = {};
/******/
/******/ 	// The require function
/******/ 	function __webpack_require__(moduleId) {
/******/
/******/ 		// Check if module is in cache
/******/ 		if(installedModules[moduleId]) {
/******/ 			return installedModules[moduleId].exports;
/******/ 		}
/******/ 		// Create a new module (and put it into the cache)
/******/ 		var module = installedModules[moduleId] = {
/******/ 			i: moduleId,
/******/ 			l: false,
/******/ 			exports: {}
/******/ 		};
/******/
/******/ 		// Execute the module function
/******/ 		modules[moduleId].call(module.exports, module, module.exports, __webpack_require__);
/******/
/******/ 		// Flag the module as loaded
/******/ 		module.l = true;
/******/
/******/ 		// Return the exports of the module
/******/ 		return module.exports;
/******/ 	}
/******/
/******/
/******/ 	// expose the modules object (__webpack_modules__)
/******/ 	__webpack_require__.m = modules;
/******/
/******/ 	// expose the module cache
/******/ 	__webpack_require__.c = installedModules;
/******/
/******/ 	// define getter function for harmony exports
/******/ 	__webpack_require__.d = function(exports, name, getter) {
/******/ 		if(!__webpack_require__.o(exports, name)) {
/******/ 			Object.defineProperty(exports, name, { enumerable: true, get: getter });
/******/ 		}
/******/ 	};
/******/
/******/ 	// define __esModule on exports
/******/ 	__webpack_require__.r = function(exports) {
/******/ 		if(typeof Symbol !== 'undefined' && Symbol.toStringTag) {
/******/ 			Object.defineProperty(exports, Symbol.toStringTag, { value: 'Module' });
/******/ 		}
/******/ 		Object.defineProperty(exports, '__esModule', { value: true });
/******/ 	};
/******/
/******/ 	// create a fake namespace object
/******/ 	// mode & 1: value is a module id, require it
/******/ 	// mode & 2: merge all properties of value into the ns
/******/ 	// mode & 4: return value when already ns object
/******/ 	// mode & 8|1: behave like require
/******/ 	__webpack_require__.t = function(value, mode) {
/******/ 		if(mode & 1) value = __webpack_require__(value);
/******/ 		if(mode & 8) return value;
/******/ 		if((mode & 4) && typeof value === 'object' && value && value.__esModule) return value;
/******/ 		var ns = Object.create(null);
/******/ 		__webpack_require__.r(ns);
/******/ 		Object.defineProperty(ns, 'default', { enumerable: true, value: value });
/******/ 		if(mode & 2 && typeof value != 'string') for(var key in value) __webpack_require__.d(ns, key, function(key) { return value[key]; }.bind(null, key));
/******/ 		return ns;
/******/ 	};
/******/
/******/ 	// getDefaultExport function for compatibility with non-harmony modules
/******/ 	__webpack_require__.n = function(module) {
/******/ 		var getter = module && module.__esModule ?
/******/ 			function getDefault() { return module['default']; } :
/******/ 			function getModuleExports() { return module; };
/******/ 		__webpack_require__.d(getter, 'a', getter);
/******/ 		return getter;
/******/ 	};
/******/
/******/ 	// Object.prototype.hasOwnProperty.call
/******/ 	__webpack_require__.o = function(object, property) { return Object.prototype.hasOwnProperty.call(object, property); };
/******/
/******/ 	// __webpack_public_path__
/******/ 	__webpack_require__.p = "/";
/******/
/******/
/******/ 	// Load entry module and return exports
/******/ 	return __webpack_require__(__webpack_require__.s = 1);
/******/ })
/************************************************************************/
/******/ ({

/***/ "./resources/js/cart.js":
/*!******************************!*\
  !*** ./resources/js/cart.js ***!
  \******************************/
/*! no static exports found */
/***/ (function(module, exports) {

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
    } else {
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
    setTimeout(function () {
      var qty = __this.val();
      addToCart(__this, qty, 'manual');
    }, 800);
  });
  $(document).on('keyup', '.jquery-cart-item-discount', function () {
    var __this = $(this);
    setTimeout(function () {
      var item_discount = __this.val();
      console.log(__this.val());
      addItemDiscount(__this, item_discount);
    }, 1000);
  });
  $(document).on('keyup', '.jquery-discount', function () {
    setTimeout(function () {
      discount();
    }, 1500);
  });
  $(document).on('keyup', '.jquery-delivery-charge', function () {
    setTimeout(function () {
      deliveryCharge();
    }, 1500);
  });
  $(document).on('keyup', '.jquery-cash', function () {
    var total_payable = parseFloat($('.jquery-payable').val());
    console.log(total_payable);
    var cash = parseFloat($('#cash').val());
    if (cash) {
      var change = parseFloat(cash - total_payable).toFixed(2);
      console.log('change', change);
      $('.jquery-change').html(change);
    } else {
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
      url: '/cart/' + $(this).data('cart-id') + '/cartItem/' + $(this).data('cart-item-id') + '/size/' + $(this).data('size-id') + '/detach',
      type: 'POST',
      data: {
        cart: $(this).data('cart-id'),
        cartItem: $(this).data('cart-item-id'),
        size: $(this).data('size-id')
      },
      success: function success(html) {
        $('.basket-wrapper').html(html);
        $('.jquery-select2-customer').select2({
          placeholder: 'Select a customer',
          allowClear: true
        });
        toastr.success('The size was detached to cart item.');
      },
      error: function error(_error) {
        console.log('this is the error', _error);
      }
    });
  });
});
function openChargeModal(__this) {
  $.ajax({
    url: __this.data('route'),
    type: 'GET',
    beforeSend: function beforeSend() {
      $('.jquery-modal-checkout-body').html('<i class="spinner-border spinner-border-sm mr-2"></i> Opening checkout form.');
    },
    success: function success(html) {
      $('.jquery-modal-checkout-body').html(html);
    },
    complete: function complete() {
      __this.html('Checkout').prop("disabled", false);
    },
    error: function error(_error2) {
      Swal.fire('Something went wrong. Please try again or contact your system administrator.');
    }
  });
}
function checkout(__this) {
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
  setTimeout(function () {
    $.ajax({
      url: __this.data('route'),
      type: 'POST',
      data: {
        payment_type: $('#paymentType').val(),
        cash: $('#cash').val(),
        payable: parseFloat($('.jquery-payable').val())
      },
      beforeSend: function beforeSend() {
        __this.html('<i class="spinner-border spinner-border-sm mr-2"></i>').prop("disabled", true);
      },
      success: function success(data) {
        if (data.status == "success") {
          $('#cash').val(0);
          window.location.href = '/reports/cart/' + data.cartId + '/receipt-detail';
        } else if (data.status == "credited") {
          window.location.href = '/collections/customers/' + data.customerId + '/transaction';
        } else {
          Swal.fire(data.message);
        }
      },
      complete: function complete() {
        __this.html('Checkout').prop("disabled", false);
      },
      error: function error(_error3) {
        Swal.fire('Something went wrong. Please try again or contact your system administrator.');
      }
    });
  }, 300);
}
function addToCart(__this, qty, state) {
  var isNew = arguments.length > 3 && arguments[3] !== undefined ? arguments[3] : false;
  $.ajax({
    url: '/cart/' + $('.jquery-cart-id').val() + '/item/' + __this.parents('.item-wrapper').find('.jquery-item-id').val(),
    type: 'POST',
    data: {
      qty: qty,
      state: state
    },
    beforeSend: function beforeSend() {
      __this.html('<i class="spinner-border spinner-border-sm mr-2"></i>').prop("disabled", true);
    },
    success: function success(html) {
      var item = __this.parents('.item-wrapper').find('.jquery-item-name').text();
      if (isNew) {
        toastr.success(item + ' has been added to the basket.');
      }
      $('.basket-wrapper').html(html);
      $('.jquery-select2-customer').select2({
        placeholder: 'Select a customer',
        allowClear: true
      });
    },
    complete: function complete() {
      __this.html('<i class="ki ki-plus icon-xs"></i> Cart').prop("disabled", false);
    },
    error: function error(_error4) {
      console.log('this is the error', _error4);
    }
  });
}
function addItemDiscount(__this, item_discount) {
  $.ajax({
    url: '/cart/' + $('.jquery-cart-id').val() + '/cartItem/' + __this.data('cartitem') + '/add-item-discount',
    type: 'POST',
    data: {
      item_discount: item_discount
    },
    beforeSend: function beforeSend() {
      console.log('updating...');
    },
    success: function success(html) {
      basket();
    },
    complete: function complete() {
      __this.html('<i class="ki ki-plus icon-xs"></i> Cart').prop("disabled", false);
    },
    error: function error(_error5) {
      console.log('this is the error', _error5);
    }
  });
}
function addCutomer(attach) {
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
    success: function success(data) {
      if (data.action == 'attach') {
        $('.jquery-add-qty').show();
      } else {
        $('.jquery-add-qty').hide();
      }
      toastr.success(data.message);
    },
    error: function error(_error6) {
      console.log(data);
      toastr.remove();
      toastr.error("Something went wrong. Please try again.");
    }
  });
}
function cartItemRemove(__this) {
  var tempHtml = "";
  $.ajax({
    url: '/cart/cartItem/' + __this.parents('.item-wrapper').data('cartitem'),
    type: 'DELETE',
    beforeSend: function beforeSend() {
      tempHtml = __this.html();
      __this.html('<i class="spinner-border spinner-border-sm mr-2"></i>').prop("disabled", true);
    },
    success: function success(data) {
      console.log('item removed: ', data);
      toastr.success(__this.parents('.item-wrapper').find('.jquery-item-name').text() + ' is removed from the basket.');
    },
    complete: function complete() {
      basket();
    },
    error: function error(_error7) {
      toastr.error("Something went wrong. Please try again.");
    }
  });
}
function basket() {
  var customer_id = $('.jquery-select2-customer').val().length > 0 ? $('.jquery-select2-customer').val() : null;
  $.ajax({
    url: '/cart/basket',
    type: 'POST',
    data: {
      cart_id: $('.jquery-cart-id').val()
    },
    success: function success(html) {
      $('.basket-wrapper').html(html);
      $('.jquery-select2-customer').select2({
        placeholder: 'Select a customer',
        allowClear: true
      });
    },
    error: function error(_error8) {
      console.log('this is the error', _error8);
    }
  });
}
function discount() {
  if ($('.jquery-cart-id').val().length <= 0) {
    return;
  }
  $.ajax({
    url: '/cart/' + $('.jquery-cart-id').val() + '/discount',
    type: 'POST',
    data: {
      discount: $('.jquery-discount').val()
    },
    success: function success(html) {
      basket();
      toastr.remove();
      toastr.success("Discount has been added to this basket.");
    },
    error: function error(_error9) {
      toastr.remove();
      toastr.error("Something went wrong. Please make sure your discount value is valid");
    }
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
    success: function success(html) {
      basket();
      toastr.remove();
      toastr.success("Delivery charge has been added to this basket.");
    },
    error: function error(_error10) {
      console.log(_error10);
      toastr.remove();
      toastr.error("Something went wrong. Please make sure your delivery charge value is valid.");
    }
  });
}
function addToCartBySize(__this, item_id, size_id, size_quantity, item_quantity) {
  if ($('.jquery-cart-id').val().length <= 0) {
    Swal.fire("", "Something went wrong. Please try again or contact your system administrator", "error").then(function () {
      __this.prop('selectedIndex', 0);
    });
    return;
  }
  if (parseFloat(size_quantity) > parseFloat(item_quantity)) {
    Swal.fire("", "Item's quantity is not enough.", "warning").then(function () {
      __this.prop('selectedIndex', 0);
    });
    return;
  }
  if ($('.jquery-select2-customer').val().length <= 0) {
    Swal.fire("", "Please select customer.", "warning").then(function () {
      __this.prop('selectedIndex', 0);
    });
    return;
  }
  $.ajax({
    url: '/cart/' + $('.jquery-cart-id').val() + '/item/' + __this.parents('.item-wrapper').find('.jquery-item-id').val() + '/size/' + size_id,
    type: 'POST',
    data: {},
    success: function success(html) {
      $('.basket-wrapper').html(html);
      $('.jquery-select2-customer').select2({
        placeholder: 'Select a customer',
        allowClear: true
      });
      __this.prop('selectedIndex', 0);
    },
    error: function error(_error11) {
      toastr.remove();
      toastr.error("Something went wrong. Please make sure your discount value is valid");
    }
  });
}

/***/ }),

/***/ 1:
/*!************************************!*\
  !*** multi ./resources/js/cart.js ***!
  \************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

module.exports = __webpack_require__(/*! /Users/cyrusjayson/Documents/Apps/sprinty-coders/systems/business-system/resources/js/cart.js */"./resources/js/cart.js");


/***/ })

/******/ });