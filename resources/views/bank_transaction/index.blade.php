@extends('layouts.admin')

@section('title', 'Bank Transaction')

@section('breadcrumb-items')
  <li class="breadcrumb-item">
      <a class="">Bank Transaction</a>
  </li>
@endsection

@section('content')

	@livewire('bank-transaction-livewire')

@endsection
