<div class="basket-wrapper" id="cart"><div class="card card-custom gutter-b">
    <div class="card-header pt-5 pl-5">
        <h3 class="card-title align-items-start flex-column mb-2"> Cart </h3>
    </div>
    <div class="card-body p-0">
            <input type="hidden" value="31" class="jquery-cart-id">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 30%">Item</th>
                            <th class="text-center">Qty</th>
                                                        <th class="text-center">Price</th>
                            <th class="text-right" style="width: 5%"></th>
                        </tr>
                    </thead>
                    <!--end::Cart Header-->
                    <tbody>
                        
                                                                                                                    <tr class="item-wrapper" style="border-bottom: 0" data-price="5.3600" data-cartitem="67">
                                    <td class="align-middle">
                                        <div class="d-inline-flex flex-column">
                                            <span class="jquery-item-name">Keratin Shampoo with Argan Oil x 22ml x 432's</span>
                                        </div>
                                                                                    <span class="label label-sm label-light-gray label-inline text-truncate">
                                                Symply G Marketing
                                            </span>
                                                                            </td>
                                    <td class="text-center align-middle qty-wrapper item-wrapper">
                                        <input type="hidden" class="jquery-item-id" value="1">
                                        <button class="btn btn-xs btn-light-success btn-icon mr-2 jquery-cart-qty-decrease" data-element="button" data-item="1">
                                            <i class="ki ki-minus icon-xs"></i>
                                        </button>
                                        <span class="mr-2 font-weight-bolder">
                                            <input type="text" value="1" style="width: 30px;" class="text-center jquery-qty-input" data-element="input" data-cartitem="67" data-item="1">
                                        </span>
                                        <button class="btn btn-xs btn-light-success btn-icon jquery-cart-qty-increase" data-element="button" data-item="1">
                                            <i class="ki ki-plus icon-xs"></i>
                                        </button>
                                    </td>
                                                                        <td class="text-center align-middle font-weight-bolder">
                                        <span class="jquery-cart-total-price">
                                            ₱5.40                                        </span>
                                    </td>
                                    <td class="text-right align-middle font-weight-bolder">
                                        <button class="btn btn-xs btn-light-danger btn-icon mr-2 jquery-cart-item-remove">
                                            <i class="ki ki-close icon-xs"></i>
                                        </button>
                                    </td>
                                </tr>

                                                                                    
                        <tr>
                            <td class="font-weight-bolder text-right border-bottom-0" colspan="2">
                                Vatable Sales
                            </td>
                            <td class="font-weight-bolder font-size-h4 text-right border-bottom-0" colspan="2">
                                ₱4.75                            </td>
                        </tr>

                        <tr>
                            <td class="font-weight-bolder text-right border-0" colspan="2">
                                Vat Amount
                            </td>
                            <td class="font-weight-bolder font-size-h4 text-right border-0" colspan="2">
                                ₱0.65                            </td>
                        </tr>

                        <tr>
                            <td class="font-weight-bolder text-right border-0" colspan="2">Total Sales</td>
                            <td class="font-weight-bolder font-size-h4 text-right border-0" colspan="2">
                                ₱5.40                            </td>
                        </tr>
                    </tbody>
                </table>

                <div class="p-5">
                    <div class="row">
                        <div class="col-md-6">
                            
                        </div>
                        <div class="col-md-6">
                            <div class="form-group ">
                                <label class="font-weight-bolder">Delivery Charge</label>
                                <div class="input-group">
                                    <input type="text" class="form-control text-right jquery-delivery-charge" placeholder="Delivery Charge" value="0.00">
                                </div>
                            </div>
                                                            <div class="form-group">
                                    <label class="font-weight-bolder">Discount</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control text-right jquery-discount" placeholder="Discount" value="0.00">
                                    </div>
                                </div>
                                                    </div>
                    </div>
                </div>
            </div>
            <!--end::Shopping Cart-->
            </div>
    <!--end::Body-->

    <div class="card-footer text-right">
        <button class="btn btn-success font-weight-bolder px-8 jquery-open-checkout-modal" data-toggle="modal" data-target="#checkoutModal" data-route="http://127.0.0.1:8000/cart/31/checkout">Check Out</button>
    </div>
</div>

<div class="modal fade" id="checkoutModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Checkout</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body jquery-modal-body jquery-modal-checkout-body"><i class="spinner-border spinner-border-sm mr-2"></i> Opening checkout form.</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary font-weight-bold jquery-checkout" data-route="http://127.0.0.1:8000/cart/31/charge">Charge</button>
            </div>
        </div>
    </div>
</div>
</div>