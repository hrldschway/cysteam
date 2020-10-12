@extends('layouts.admin')

@section('title', 'Attach Purchase Order')

@section('content')

<x-attach-form :items="$purchaseOrders" :parentModel="$agencyProject" :modelName="'PurchaseOrder'" :routeName="'agencyProjects.attachPurchaseOrderStore'" :attachMode="'multiple'" :routeParameters="$agencyProject->id"/>

@endsection
