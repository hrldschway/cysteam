@extends('layouts.admin')

@section('title', 'Attach Medicine')

@section('content')

<x-attach-form :items="$medicines" :parentModel="$manufacturer" :modelName="'Medicine'" :routeName="'manufacturers.attachMedicineStore'" :routeParameters="$manufacturer->id" :attachMode="'multiple'"/>

@endsection