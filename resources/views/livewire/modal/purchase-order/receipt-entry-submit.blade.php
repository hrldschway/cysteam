<div>
    <div class="card card-custom">
        <div class="card-header">
            <h3 class="card-title">Purchase Order</h3>
        </div>
        <div class="card-body">
            <div class="form-group">
                <label class="col-sm-4 col-form-label text-md-right">Purchase Order No.:</label>
                <label class="col-sm-6 col-form-label pr-7">
                    <a href="{{ route('purchaseOrders.show', $purchaseOrder->id) }}">
                        {{ $purchaseOrder->purchase_order_no }}
                    </a>
                </label>
            </div>

            <div class="form-group">
                <label class="col-sm-4 col-form-label text-md-right">Name:</label>
                <label class="col-sm-6 col-form-label pr-7">
                    {{ $purchaseOrder->name }}
                </label>
            </div>

            <div class="form-group">
                <label class="col-sm-4 col-form-label text-md-right">Supplier:</label>
                <label class="col-sm-6 col-form-label pr-7">
                    <a href="{{ route('suppliers.show', $purchaseOrder->supplier->id) }}">
                        {{ $purchaseOrder->supplier->name }}
                    </a>
                </label>
            </div>

            <div class="form-group row">
                <label for="total_amount" class="col-md-4 col-form-label text-md-right">Actual Payable Amount:</label>
            
                <div class="col-md-6">
                    <input name="total_amount" id="total_amount"
                        wire:model="totalAmount" 
                        type="text" class="form-control mb-2"
                        placeholder="Total Payable Amount">
                        @error('totalAmount') <span class="error text-danger"> {{ $message }} </span> @enderror
                    
                    <button wire:click="update" style="float: right;">
                        <div wire:loading wire:target="update">
                            <i class="spinner-border spinner-border-sm"></i>
                        </div>
                        <div wire:loading.remove wire:target="update">
                            <span class="font-weight-bold text-primary">Update</span>
                        </div>
                    </button>
                </div>
            </div>
        </div>

        <div class="card-footer d-flex justify-content-end">
            <button wire:click="$emit('closeModal')" type="button" class="btn btn-secondary mr-2">Cancel</button>

            <a href="{{ route('receiptEntries.completePurchaseOrder', $purchaseOrder->id) }}"
                class="btn btn-primary">
                Submit
            </a>
        </div>
    </div>
</div>
