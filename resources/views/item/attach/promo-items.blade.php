@extends('layouts.admin')

@section('title', 'Attach Promo Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('items.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('items.show', $item->id) }}" class="text-primary">
            Item Details
        </a>
    </li>
    <li class="ml-2">
        <a class="text-muted">Attach Promo Item</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Attach Promo Item</h3>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('items.attachPromoItemStore', $item->id) }}">
                        @csrf
                        @method('PUT')
                        {{-- Items --}}
                        <div class="form-group row">
                            <label for="promo_item_id" class="col-md-4 col-form-label text-md-right">Promo Item:</label>

                            <div class="col-md-6">
                                <select id="items" name="promo_item_id" class="form-control 
                                    @error('promo_item_id') is-invalid @enderror"></select>

                                @error('promo_item_id')
                                    <span class="invalid-feedback ml-2" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        {{-- Items --}}

                        <div class="form-group row">
                            <label for="quantity" class="col-md-4 col-form-label text-md-right">
                                Quantity:
                            </label>
                        
                            <div class="col-md-6">
                                <input id="quantity" type="text" class="form-control text-right @error('quantity') is-invalid @enderror" 
                                    name="quantity" value="{{ old('quantity', object_get($promoItem, 'pivot.quantity', 0)) }}" placeholder="Quantity">
                                    
                                @error('quantity')
                                    <span class="invalid-feedback ml-2" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-8 offset-md-2 d-flex justify-content-end">
                                <a href="{{ route('items.show', $item->id) }}" 
                                    class="btn btn-primary mr-3">Cancel</a>
                                <button name="submit" type="submit" class="btn btn-primary">
                                    @if($promoItem) Update @else Add @endif
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            renderPromoItemSelect();
        });

        function renderPromoItemSelect() {
            $('#items').select2({
                placeholder: 'Select an item.',
                width: '100%',
                minimumInputLength: 3,
                ajax: {
                    url: "{{ route('items.related', ['item', $item->id]) }}",
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function (data) {
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });
            
            if("{{ object_get($promoItem, 'id', false) }}") {
                let $selected = $("<option selected='selected'></option>")
                    .val("{{ object_get($promoItem, 'id', null) }}")
                    .text("{{ object_get($promoItem, 'name', null) }}");
                $("#items").append($selected).trigger('change');
            }
        }
    </script>
@endpush