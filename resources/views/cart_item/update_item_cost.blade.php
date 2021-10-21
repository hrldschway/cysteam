@extends('layouts.admin')

@section('title', 'Updated Item Cost')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a  
            @if (isset($floatingInventory))
                href="{{ route('floatingInventories.index') }}"
            @else
                href="{{ route('dashboard.cartItems') }}"
            @endif class="text-primary">
            Overview
        </a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Update Item Cost</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Update Item Cost</h3>
                </div>

                <div class="card-body">
                    <form class="form-app-create" method="POST" 
                        @if (isset($floatingInventory))
                            action="{{ route('floatingInventories.cartItemCostStore', $floatingInventory->id) }}"
                        @else
                            action="{{ route('dashboard.cartItemCostStore', $cartItem->id) }}"
                        @endif>

                        @csrf
                        @method('PUT')

                        <div class="form-group row d-flex align-items-center">
                            <label class="col-md-4 col-form-label text-md-right">Cart:</label>
                            <div class="col-md-6">
                                <a href="{{ route('reports.receiptDetail', $cartItem->cart->id) }}">
                                    {{ object_get($cartItem->cart, 'reference_number', null) }}
                                </a>
                            </div>
                        </div>

                        <div class="form-group row d-flex align-items-center">
                            <label class="col-md-4 col-form-label text-md-right">Item:</label>
                            <div class="col-md-6">
                                <a href="{{ route('items.show', $cartItem->item->id) }}">
                                    {{ object_get($cartItem->item, 'name', null) }}
                                </a>
                            </div>
                        </div>

                        @if (isset($floatingInventory) && $floatingInventory->item
                            && ($floatingInventory->is_item_ingredient || $floatingInventory->is_modifier_item))
                            <div class="form-group row d-flex align-items-center">
                                <label class="col-md-4 col-form-label text-md-right">
                                    @if ($floatingInventory->is_item_ingredient)
                                        Item Ingredient:
                                    @elseif ($floatingInventory->is_modifier_item)
                                        Modifier Item:
                                    @endif
                                </label>
                                <div class="col-md-6">
                                    <a href="{{ route('items.show', $floatingInventory->item->id) }}">
                                        {{ $floatingInventory->item->name_with_brand }}
                                    </a>
                                </div>
                            </div>
                        @endif

                        {{-- Cost --}}
                        <div class="form-group row d-flex align-items-center">
                            <label for="cost" class="col-md-4 col-form-label text-md-right">Cost:</label>

                            <div class="col-md-6">
                                <div class="input-group">
                                    <input id="cost" type="text" class="form-control @error('cost') is-invalid @enderror" 
                                        name="cost" 
                                        @if (isset($floatingInventory) && $floatingInventory->is_item_ingredient)
                                            value="{{ old('cost', $floatingInventory->item_ingredient_cost ?? null) }}"
                                        @elseif (isset($floatingInventory) && $floatingInventory->is_modifier_item)
                                            value="{{ old('cost', $floatingInventory->modifier_item_cost ?? null) }}"
                                        @else
                                            value="{{ old('cost', $cartItem->cost ?? null) }}"
                                        @endif
                                        placeholder="Item Cost" required>

                                    @error('cost')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        {{-- Cost --}}

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary btn-app-create">
                                    Update
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
