@extends('layouts.admin')

@section('title', 'Attach Supplier')

@section('content')

<x-attach-form :items="$suppliers" :parentModel="$medicine" :modelName="'Supplier'" :routeName="'medicines.attachSupplierStore'" :routeParameters="$medicine->id"/>

@endsection
