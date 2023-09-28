<div>
    <div class="card card-custom">
        <div class="card-header">
            <h3 class="card-title">Payable Amount Confirmation</h3>
        </div>
        @if (session()->has('message'))
            <div class="alert alert-success alert-styled-left alert-dismissible m-2">
                <div>
                    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    <p class="text-md">{{ session('message') }}</p>
                </div>
            </div>
        @endif
        <div class="card-body">
            <div class="form-group row">
                <label class="col-md-5 col-form-label text-md-right">
                    Purchase Order No.:
                </label>
                <label class="col-md-7 col-form-label">
                    <a href="{{ route('purchaseOrders.show', $purchaseOrder->id) }}">
                        {{ $purchaseOrder->purchase_order_no }}
                    </a>
                </label>
            </div>

            <div class="form-group row">
                <label for="total_amount" class="col-md-5 col-form-label text-md-right">
                    Total Cost/Payable Amount:
                </label>

                <div class="col-md-7">
                    <input name="total_amount" id="total_amount" wire:model="totalAmount" type="text"
                        class="form-control mb-2 text-right" placeholder="Total Payable Amount">

                    @error('totalAmount')
                        <span class="error text-danger"> {{ $message }} </span>
                    @enderror
                </div>
            </div>

            <div class="form-group row">
                <label for="invoice_number" class="col-md-5 col-form-label text-md-right">
                    Invoice No:
                </label>

                <div class="col-md-7">
                    <input name="invoice_number" id="invoice_number" wire:model="invoiceNo" type="text"
                        class="form-control mb-2 text-right" placeholder="Invoice No.">

                    @error('invoiceNo')
                        <span class="error text-danger"> {{ $message }} </span>
                    @enderror
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-5 col-form-label text-md-right">
                    Invoice Date:
                </label>
                <div class="col-md-7">
                    <div class="input-group date">
                        <input id="invoice-date" wire:model="invoiceAt" type="date" name="invoiceAt"
                            class="form-control datepicker @error('invoiceAt') is-invalid @enderror"
                            placeholder="Select date" />
                        <div class="input-group-append">
                            <span class="input-group-text">
                                <i class="la la-calendar-check-o"></i>
                            </span>
                        </div>

                        @error('invoiceAt')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-group row mt-5">
                <div class="col-md-12">
                    <p class="text-muted text-justify">
                        Note: If the total cost/payable amount differs from the value indicated 
                        in the received document, kindly ensure that you update the amount in the input 
                        field above before proceeding to click the "Submit" button.
                    </p>
                </div>
            </div>
        </div>

        <div class="card-footer d-flex justify-content-end">
            <button wire:click="$emit('closeModal')" type="button" class="btn btn-secondary mr-2">Cancel</button>

            <button wire:loading wire:target="submitPayableTransaction" class="btn btn-primary" disabled>
                <i class="spinner-border spinner-border-sm mr-2"></i> Submitting...
            </button>

            <button wire:click="submitPayableTransaction" wire:loading.remove wire:target="submitPayableTransaction"
                class="btn btn-primary">
                Submit
            </button>
        </div>
    </div>
</div>
