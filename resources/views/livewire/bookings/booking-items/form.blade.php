<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>@if($bookingItem->id) Edit @else Create @endif Booking Item</h3>
            </div>

            <div class="card-body">
                <form method="POST" action="@if($bookingItem->id){{ route('bookingItems.update', [$booking->id, $bookingItem->id]) }}@else{{ route('bookingItems.store', $booking->id) }}@endif" wire:submit.prevent="save">
                    @csrf
                    <div class="form-group row">
                        <label for="booking_id" class="col-md-4 col-form-label text-md-right">Booking:</label>
                        <label for="booking_id" class="col-md-6 col-form-label pr-7">
                            @if (!$booking->customer->company)
                                {{ $booking->customer->personnel_name }}
                            @else
                                ({{ $booking->customer->company }}) - {{ $booking->customer->personnel_name }}
                            @endif
                        </label>
                    </div>

                    <div class="form-group row">
                        <label for="bookingItem.item_id" class="col-md-4 col-form-label text-md-right">Item:</label>
                        <div class="col-md-6">
                            <div wire:ignore>
                                <select wire:model="bookingItem.item_id" name="bookingItem.item_id" id="item_id" class="form-control searchable-select @error('bookingItem.item_id') is-invalid @enderror" data-placeholder="Select item.">
                                    <option value=""></option>
                                    @foreach($items as $item)
                                        <option value="{{ $item->id }}"
                                            @if((isset($bookingItem) && $bookingItem->item_id == $item->id) 
                                                    || (request('itemId') && request('itemId') == $item->id)
                                                    || (session('itemId') && session('itemId') == $item->id))
                                                    selected="selected" 
                                                @endif>
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            @error('bookingItem.item_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="bookingItem.price" class="col-md-4 col-form-label text-md-right">Price:</label>

                        <div class="col-md-6">

                            <input wire:model="bookingItem.price" id="bookingItem.price" type="text" class="form-control text-right @error('bookingItem.price') is-invalid @enderror" name="bookingItem.price" readonly>

                            @error('bookingItem.price')
                                <span class="invalid-feedback mr-2" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="bookingItem.quantity" class="col-md-4 col-form-label text-md-right">Quantity:</label>

                        <div class="col-md-6">
                            <input wire:model.lazy="bookingItem.quantity" id="bookingItem.quantity" type="number" min="0" class="form-control text-right @error('bookingItem.quantity') is-invalid @enderror" placeholder="Quantity">

                            @error('bookingItem.quantity')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                @if($bookingItem->id) Update @else Create @endif
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
            $('#item_id').on('change', function (e) {
                @this.set('bookingItem.item_id', e.target.value);
            });
        });
</script>