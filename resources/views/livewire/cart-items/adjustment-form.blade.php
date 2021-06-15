<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Adjustment</div>

            <div class="card-body">
                <form wire:submit.prevent="adjustItem" method="POST">
                    @csrf

                    <div class="form-group row">
                        <label for="state" class="col-md-4 col-form-label text-md-right">Transaction:</label>
                        <div class="col-md-7">
                            <span class="form-control border-0" for="state">{{ $state }}</span>
                            <input wire:model="state" type="hidden" name="state">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="notes" class="col-md-4 col-form-label text-md-right">Notes:</label>

                        <div class="col-md-7">
                            <textarea wire:model.lazy="notes" name="notes" class="form-control 
                                @error('notes') is-invalid @enderror" rows="3" placeholder="Enter notes">
                                {{ old('notes', $notes ?? null) }}
                            </textarea>

                            @error('notes')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-md-12">
                            <h4 class="offset-md-1 text-center">Adjust Quantity</h4>
                            <div class="offset-md-2 col-md-9">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Size Name</th>
                                                <th class="text-center">Unit Of Measurement</th>
                                                <th class="text-right">Total Quantity</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($cartItemSizes as $cartItemSize)
                                                <tr class="item-wrapper" style="border-bottom: 0">
                                                    @php $currentSize = App\Models\Size::find($cartItemSize['id']) @endphp
                                                    <td class="align-middle">
                                                        <div class="d-inline-flex flex-column">
                                                            <span>
                                                                <a href="{{ route('sizes.show', $currentSize->id) }}">
                                                                    {{ $currentSize->name }}
                                                                </a>
                                                            </span>
                                                        </div>
                                                    </td>
                                                    <td class="align-middle text-center">
                                                        <div class="d-inline-flex flex-column">
                                                            <span>
                                                                {{ $currentSize->unit_of_measurement }}
                                                            </span>
                                                        </div>
                                                    </td>
                                                    <td class="text-right align-middle">
                                                        <div class="d-block">
                                                            <a wire:click="decreaseSelectedSize({{ $cartItemSize['id'] }})" 
                                                                class="btn btn-xs btn-light-success btn-icon mr-2">
                                                                <div wire:loading wire:target="decreaseSelectedSize({{ $cartItemSize['id'] }})">
                                                                    <i class="spinner-border spinner-border-sm"></i>
                                                                </div>
                                                                <div wire:loading.remove wire:target="decreaseSelectedSize({{ $cartItemSize['id'] }})">
                                                                    <i class="ki ki-minus icon-xs"></i>
                                                                </div>
                                                            </a>
                                                            <span class="mr-2 font-weight-bolder">
                                                                <input wire:change="manualSelectedSize($event.target.value, {{ $cartItemSize['id'] }})"
                                                                    wire:model="cartItemSizes.{{ $cartItemSize['id'] }}.total"
                                                                    type="text" style="width: 50px;" class="text-center" 
                                                                    data-element="input">
                                                            </span>
                                                            <a wire:click="increaseSelectedSize({{ $cartItemSize['id'] }})"
                                                                class="btn btn-xs btn-light-success btn-icon" 
                                                                data-element="button" data-item="1">
                                                                <div wire:loading wire:target="increaseSelectedSize({{ $cartItemSize['id'] }})">
                                                                    <i class="spinner-border spinner-border-sm"></i>
                                                                </div>
                                                                <div wire:loading.remove wire:target="increaseSelectedSize({{ $cartItemSize['id'] }})">
                                                                    <i class="ki ki-plus icon-xs"></i>
                                                                </div>
                                                            </a>
                                                        </div>
                                                        <div class="d-block mt-2">
                                                            @php $selectedSize = $cartItem->sizes()
                                                                ->where('sizes.id', $cartItemSize['id'])->first() 
                                                            @endphp
                                                            <span class="form-text text-muted">
                                                                Maximum Quantity: {{ object_get($selectedSize->pivot, 'total', 0) }}
                                                            </span>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            
                                            @if($cartItem->quantity_by_piece)
                                                <tr class="item-wrapper" style="border-bottom: 0">
                                                    <td class="align-middle">
                                                        <div class="d-inline-flex flex-column">
                                                            <span>Piece</span>
                                                        </div>
                                                    </td>
                                                    <td class="align-middle text-center">
                                                        <div class="d-inline-flex flex-column">
                                                            <span>PC</span>
                                                        </div>
                                                    </td>
                                                    <td class="text-right align-middle">
                                                        <div class="d-block">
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
                                                                    type="text" style="width: 50px;" class="text-center" 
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
                                                        </div>
                                                        <div class="d-block">
                                                            <span class="form-text text-muted">
                                                                Maximum Quantity: {{ $cartItem->quantity_by_piece }}
                                                            </span>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-md-7 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary"
                                @if($totalAdjustItemQuantity == 0) disabled @endif>
                                <div wire:loading wire:target="adjustItem">
                                    <i class="spinner-border spinner-border-sm"></i> Saving Changes...
                                </div>
                                <div wire:loading.remove wire:target="adjustItem">
                                    Save Changes
                                </div>
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>