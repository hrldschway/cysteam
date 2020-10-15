@extends('layouts.admin')

@section('title', 'Lots')

@section('content')

{{-- Lots Items Table --}}
<x-items-table :items="$lots" :modelName="'Lot'" :columns="['lot_number', 'expiration_date']" />
{{-- Lots Items Table --}}

@endsection
