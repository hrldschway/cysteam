<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Promo Items</h3>
            </div>

            <div class="card-body">
                <form method="POST" wire:submit.prevent="save">
                    @csrf

                    <div class="offset-md-1 col-md-9">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th row="50%">Item</th>
                                        <th class="text-center pl-30">Quantity</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($promoItems as $promoItem)
                                        <tr class="item-wrapper" style="border-bottom: 0">
                                            <td style="width: 50%" class="align-middle">
                                                <div class="d-inline-flex flex-column">
                                                    <a href="{{ route('items.show', $promoItem->id) }}">
                                                        {{ $promoItem->name }}
                                                    </a>
                                                </div>
                                            </td>
                                            <td class="text-right align-middle">
                                                <a wire:click="decreaseSelectedQuantity({{ $promoItem->id }})" class="btn btn-xs btn-light-success btn-icon mr-2">
                                                    <div wire:loading wire:target="decreaseSelectedQuantity({{ $promoItem->id }})">
                                                        <i class="spinner-border spinner-border-sm"></i>
                                                    </div>
                                                    <div wire:loading.remove wire:target="decreaseSelectedQuantity({{ $promoItem->id }})">
                                                        <i class="ki ki-minus icon-xs"></i>
                                                    </div>
                                                </a>
                                                <span class="mr-2 font-weight-bolder">
                                                    <input wire:change="manualSelectedQuantity($event.target.value, {{ $promoItem->id }})"
                                                        wire:model="quantities.{{ $promoItem->id }}.quantity"
                                                        type="text" style="width: 25%;" class="text-center" 
                                                        data-element="input">
                                                </span>
                                                <a wire:click="increaseSelectedQuantity({{ $promoItem->id }})" 
                                                    class="btn btn-xs btn-light-success btn-icon" 
                                                    data-element="button" data-item="1">
                                                    <div wire:loading wire:target="increaseSelectedQuantity({{ $promoItem->id }})">
                                                        <i class="spinner-border spinner-border-sm"></i>
                                                    </div>
                                                    <div wire:loading.remove wire:target="increaseSelectedQuantity({{ $promoItem->id }})">
                                                        <i class="ki ki-plus icon-xs"></i>
                                                    </div>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                Save
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {

        });
    </script>
@endpush