<div>
    <div class="card card-custom gutter-b">
        <div class="card-header">
            <h3 class="card-title">Base Controls</h3>
        </div>
        <div class="card-body">
            {{-- <div class="form-group">
                <label>Email address 
                <span class="text-danger">*</span></label>
                <input type="email" class="form-control" placeholder="Enter email">
                <span class="form-text text-muted">We'll never share your email with anyone else.</span>
            </div>
            <div class="form-group">
                <label for="exampleInputPassword1">Password 
                <span class="text-danger">*</span></label>
                <input type="password" class="form-control" id="exampleInputPassword1" placeholder="Password">
            </div> --}}
            {{-- <div class="form-group">
                <label>Static:</label>
                <p class="form-control-plaintext text-muted">email@example.com</p>
            </div> --}}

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
                <label class="col-sm-4 col-form-label text-md-right">State:</label>
                <label class="col-sm-6 col-form-label pr-7">
                    {{ $purchaseOrder->state }}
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

            <div class="form-group">
                <label class="col-sm-4 col-form-label text-md-right">Total Ordered Amount:</label>
                <label class="col-sm-6 col-form-label pr-7">
                    @money($purchaseOrder->total_ordered_amount ?? 0, 'PHP')
                </label>
            </div>

            <div class="form-group">
                <label class="col-sm-4 col-form-label text-md-right">Total Cost Amount:</label>
                <label class="col-sm-6 col-form-label pr-7">
                    @money($purchaseOrder->receiptEntries->sum('total_cost') ?? 0, 'PHP')
                </label>
            </div>

            <div class="form-group row">
                <label for="total_amount" class="col-md-4 col-form-label text-md-right">Total Received Amount:</label>
            
                <div class="col-md-6">
                    <input name="total_amount" id="total_amount"
                        wire:model="totalAmount" 
                        type="text" class="form-control"
                        placeholder="Total Received Amount">
                        @error('totalAmount') <span class="error text-danger"> {{ $message }} </span> @enderror
                        
                        <button wire:click="update" style="float: right;">
                            <small class="font-weight-bold text-primary">Update</small>
                        </button>
                </div>
            </div>
        </div>

        <div class="card-footer">
            {{-- <button type="button" class="btn btn-primary mr-2">Submit</button> --}}

            <a href="{{ route('receiptEntries.completePurchaseOrder', $purchaseOrder->id) }}"
                class="btn btn-primary mr-2">
                Submit
            </a>

            <button wire:click="$emit('closeModal')" type="button" class="btn btn-secondary">Cancel</button>
        </div>
    </div>
</div>
