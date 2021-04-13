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
                        <label for="item_id" class="col-md-6 col-form-label text-right pr-7">
                            {{ $purchaseOrderItem->item->name }}
                        </label>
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

                    <div class="form-group row">
                        <label for="discountRate" class="col-md-4 col-form-label text-md-right">Discount Rate:</label>
                        <div class="col-md-6">
                            <input wire:model="discountRate" type="text" id="discountRate" class="form-control text-right 
                                @error('discountRate') is-invalid @enderror" name="discountRate" placeholder="Discount Rate">

                            @error('discountRate')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="discount" class="col-md-4 col-form-label text-md-right">Discount:</label>
                        <div class="col-md-6">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">₱</span>
                                </div>

                                <input wire:model="discount" type="text" id="discount" class="form-control text-right 
                                    @error('discount') is-invalid @enderror" name="discount" placeholder="Discount">

                                @error('discount')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Discounted Price --}}
                    <div class="form-group row">
                        <label for="discountedPrice" class="col-md-4 col-form-label text-md-right">Discounted Price:</label>
                        
                        <div class="col-md-6">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">₱</span>
                                </div>
                                
                                <input wire:model="discountedPrice" type="text" id="discountedPrice" 
                                    class="form-control text-right  @error('discountedPrice') is-invalid @enderror" name="discountedPrice" placeholder="Discount Price" readonly>

                                @error('discountedPrice')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    {{-- Discounted Price --}}
                    
                    {{-- Sizes --}}
                    <div class="form-group row">
                        <label for="size" class="col-md-4 col-form-label text-md-right">Select Sizes:</label>
                        <div class="col-md-6">
                            <select class="form-control" id="selectedSize">
                                <option value="" disabled selected>Select a size.</option>
                                @foreach ($sizes as $size)
                                    <option value="{{ $size->id }}">
                                        {{ ucwords(object_get($size, 'name', null)) }}
                                    </option>
                                @endforeach
                            </select>

                            @error('selectedSizes')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    {{-- Sizes --}}

                    {{-- Selected Sizes --}}
                    <div class="offset-md-1 col-md-9">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th style="width: 30%">Size Name</th>
                                        <th class="text-center">Total Qty</th>
                                        <th class="text-right" style="width: 5%"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($selectedSizes as $selectedSize)
                                        <tr class="item-wrapper" style="border-bottom: 0">
                                            <td class="align-middle">
                                                <div class="d-inline-flex flex-column">
                                                    <span>
                                                        {{ object_get(App\Models\Size::find($selectedSize['id']), 'name', null) }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="text-center align-middle">
                                                <a wire:click="decreaseSelectedSize({{ $selectedSize['id'] }})" class="btn btn-xs btn-light-success btn-icon mr-2" data-element="button" data-item="1">
                                                    <div wire:loading wire:target="decreaseSelectedSize({{ $selectedSize['id'] }})">
                                                        <i class="spinner-border spinner-border-sm"></i>
                                                    </div>
                                                    <div wire:loading.remove wire:target="decreaseSelectedSize({{ $selectedSize['id'] }})">
                                                        <i class="ki ki-minus icon-xs"></i>
                                                    </div>
                                                </a>
                                                <span class="mr-2 font-weight-bolder">
                                                    <input wire:change="manualSelectedSize($event.target.value, {{ $selectedSize['id'] }})"
                                                        wire:model="selectedSizes.{{ $selectedSize['id'] }}.total"
                                                        type="text" style="width: 30px;" class="text-center" 
                                                        data-element="input">
                                                </span>
                                                <a wire:click="increaseSelectedSize({{ $selectedSize['id'] }})" 
                                                    class="btn btn-xs btn-light-success btn-icon" 
                                                    data-element="button" data-item="1">
                                                    <div wire:loading wire:target="increaseSelectedSize({{ $selectedSize['id'] }})">
                                                        <i class="spinner-border spinner-border-sm"></i>
                                                    </div>
                                                    <div wire:loading.remove wire:target="increaseSelectedSize({{ $selectedSize['id'] }})">
                                                        <i class="ki ki-plus icon-xs"></i>
                                                    </div>
                                                </a>
                                            </td>
                                            <td class="text-right align-middle font-weight-bolder">
                                                <a wire:click="detachSize({{ $selectedSize['id'] }})" 
                                                    class="btn btn-xs btn-light-danger btn-icon mr-2">
                                                    <div wire:loading wire:target="detachSize({{ $selectedSize['id'] }})">
                                                        <i class="spinner-border spinner-border-sm"></i>
                                                    </div>
                                                    <div wire:loading.remove wire:target="detachSize({{ $selectedSize['id'] }})">
                                                        <i class="ki ki-close icon-xs"></i>
                                                    </div>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach

                                    <tr class="item-wrapper" style="border-bottom: 0">
                                        <td class="align-middle">
                                            <div class="d-inline-flex flex-column">
                                                <span>Piece</span>
                                            </div>
                                        </td>
                                        <td class="text-center align-middle">
                                            <a wire:click="decreaseSelectedSize('piece')" class="btn btn-xs btn-light-success btn-icon mr-2" data-element="button" data-item="1">
                                                <div wire:loading wire:target="decreaseSelectedSize('piece')">
                                                    <i class="spinner-border spinner-border-sm"></i>
                                                </div>
                                                <div wire:loading.remove wire:target="decreaseSelectedSize('piece')">
                                                    <i class="ki ki-minus icon-xs"></i>
                                                </div>
                                            </a>
                                            <span class="mr-2 font-weight-bolder">
                                                <input wire:change="manualSelectedSize($event.target.value, 'piece')"
                                                    wire:model="quantityByPiece"
                                                    type="text" style="width: 30px;" class="text-center" 
                                                    data-element="input">
                                            </span>
                                            <a wire:click="increaseSelectedSize('piece')" 
                                                class="btn btn-xs btn-light-success btn-icon" 
                                                data-element="button" data-item="1">
                                                <div wire:loading wire:target="increaseSelectedSize('piece')">
                                                    <i class="spinner-border spinner-border-sm"></i>
                                                </div>
                                                <div wire:loading.remove wire:target="increaseSelectedSize('piece')">
                                                    <i class="ki ki-plus icon-xs"></i>
                                                </div>
                                            </a>
                                        </td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    {{-- Selected Sizes --}}

                    {{-- Quantity --}}
                    <div class="form-group row">
                        <label for="quantity" class="col-md-4 col-form-label text-md-right">Total Quantity:</label>

                        <div class="col-md-6">
                            <input wire:model="totalQuantity" class="form-control text-right 
                                @error('totalQuantity') is-invalid @enderror" name="quantity" readonly>

                            @error('totalQuantity')
                                <span class="invalid-feedback mr-2" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    {{-- Quantity --}}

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

@push('scripts')
    <script>
        $('#selectedSize').on('change', function (e) {
            @this.addSelectedSize(e.target.value);
            $('#selectedSize').val('');
        });
    </script>
@endpush