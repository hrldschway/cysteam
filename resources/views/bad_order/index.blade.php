@extends('layouts.admin')

@section('title', 'Bad Order')

@section('breadcrumb-items')
  <li class="breadcrumb-item">
      <span class="text-muted">Bad Orders</span>
  </li>
@endsection

@section('content')
    @livewire('bad-orders.index')
@endsection
