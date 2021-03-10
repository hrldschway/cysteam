@extends('layouts.admin')

@section('title', 'Ending Inventories')

@section('content')
    @livewire('ending-inventories.index', key($user->id))
@endsection
