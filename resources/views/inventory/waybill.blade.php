@extends('layouts.admin')

@section('title', 'Attach Waybill')

@section('content')

<x-attach-form :items="$waybills" :parentModel="$inventory" :modelName="'Waybill'" :routeName="'inventories.attachWaybillStore'" :routeParameters="$inventory->id"/>

@endsection
