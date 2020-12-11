@extends('layouts.admin')

@section('title', 'Attach Medicine to Label')

@section('content')

<x-attach-form :items="$medicines" :parentModel="$label" :modelName="'Medicine'" :attachMode="'multiple'" :routeName="'labels.attachMedicineStore'" :routeParameters="$label->id"/>

@endsection
