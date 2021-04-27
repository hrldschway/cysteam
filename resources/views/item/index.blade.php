@extends('layouts.admin')

@section('title', 'Items')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Item</a>
</li>
@endsection

@section('content')

@livewire('item.index')

@endsection
