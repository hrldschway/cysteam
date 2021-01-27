@extends('layouts.admin')

@section('title', 'Attach Supplier')

@section('content')

<x-attach-form :items="$suppliers" :parentModel="$item" :modelName="'Supplier'" :routeName="'items.attachSupplierStore'" :attachMode="'multiple'" :routeParameters="$item->id"/>

@endsection
