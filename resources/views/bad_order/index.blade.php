@extends('layouts.admin')

@section('title', 'Bad Order')

@section('breadcrumb-items')
  <li class="breadcrumb-item">
      <a class="">Bad Orders</a>
  </li>
@endsection

@section('content')

{{-- @livewire('booking.index') --}}
    @livewire('bad-orders.index')

@endsection
