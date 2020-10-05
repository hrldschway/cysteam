@extends('layouts.admin')

@section('title', 'Medicines')

@section('content')

{{-- Items Table --}}
<x-items-table :items="$medicines"/>
{{-- Items Table --}}

@endsection
