@extends('layouts.admin')

@section('title', 'Item Ingredients')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Item Ingredient</a>
</li>
@endsection

@section('content')

    @livewire('item-ingredients.index')

@endsection
