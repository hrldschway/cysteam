@extends('layouts.admin')

@section('title', 'Adjustment')

@section('content')
    @livewire('cart-items.adjustment-form', 
        ['cartId' => $cart->id, 'cartItemId' => $cartItem->id], 
        key('cart-item-adjustment-form-' . $cartItem->id))
@endsection
