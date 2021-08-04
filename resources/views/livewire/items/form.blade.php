<div>
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>@if($itemId) Update @else Create @endif Item</h3>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ $itemId ? route('items.update', $itemId) : route('items.store', 
                    ['from' => request()->from,
                    'warehouseId' => request()->warehouseId,
                    'ingredientId' => request()->ingredientId,
                    'itemId' => request()->itemId]) }}">
                        @csrf
                        @if($item) @method('PUT') @endif
                        @include('item._form')

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">
                                    @if($item) Update @else Create @endif
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
