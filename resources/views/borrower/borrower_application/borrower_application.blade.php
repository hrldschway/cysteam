@extends('layouts.admin')

@section('title', 'Borrower Application')

@section('breadcrumb-items')
  <li class="breadcrumb-item">
      <a class="">Borrower Applications</a>
  </li>
@endsection

@section('content')
    @livewire('borrower-application.index')
@endsection