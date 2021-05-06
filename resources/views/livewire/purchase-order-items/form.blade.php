<div class="row">
    <div class="col-md-8">
        <div class="card card-custom gutter-b example example-compact">
            <div class="card-header">
                <h3 class="card-title"> Edit Purchase Order Item </h3>
            </div>

            <div class="card-body">
                <form method="POST" wire:submit.prevent="update">
                    @csrf

                    @method('PUT')

                    <div class="form-group row">
                        <label for="item_id" class="col-md-4 col-form-label text-md-right">Item:</label>
                        <div for="item_id" class="col-md-6 col-form-label text-right pr-7">
                            <a href="{{ route('items.show', $purchaseOrderItem->item_id) }}">
                                {{ $purchaseOrderItem->item->name }}
                            </a>
                        </div>
                    </div>

                    {{-- Price --}}
                    <div class="form-group row">
                        <label for="price" class="col-md-4 col-form-label text-md-right">Price:</label>

                        <div class="col-md-6">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">₱</span>
                                </div>

                                <input wire:model="price" type="text" class="form-control text-right 
                                    @error('price') is-invalid @enderror" name='price' placeholder="Price">

                                @error('price')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                        </div>
                    </div>
                    {{-- Price --}}

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                Update
                            </button>
                        </div>
                    </div>
                </form>
                <!--end::Form-->
            </div>
        </div>
        <!--end::Card-->
    </div>
</div>