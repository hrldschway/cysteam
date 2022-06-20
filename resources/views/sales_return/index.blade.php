@extends('layouts.admin')

@section('title', 'Sales Return')

@section('breadcrumb-items')
  <li class="breadcrumb-item">
      <a class="">Sales Return</a>
  </li>
@endsection

@section('content')

@livewire('sales-returns.index')

@endsection
