@extends('layouts.admin')

@section('title', 'Borrower')

@section('breadcrumb-items')
  <li class="breadcrumb-item">
      <a class="">Borrower</a>
  </li>
@endsection

@section('content')
    @livewire('borrowers.index')
@endsection
