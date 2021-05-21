@extends('layouts.admin')

@section('title', 'Ending Inventories')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Ending Inventories</a>
    </li>
@endsection

@section('content')
    @livewire('ending-inventories.index', key($user->id))
@endsection
