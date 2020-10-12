@extends('layouts.admin')

@section('title', 'Attach Lot')

@section('content')

<x-attach-form :items="$lots" :parentModel="$inventory" :modelName="'Lot'" :routeName="'inventories.attachLotStore'" :routeParameters="$inventory->id"/>

@endsection
