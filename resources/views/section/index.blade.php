@extends('layouts.admin')

@section('title', 'Create Section')

@section('content')

{{-- Label Items table --}}
<x-items-table :items="$sections" :modelName="'Section'" :columns="['name']" :header="['routeText' => 'Create Section']"/>
{{-- Label Items table --}}

@endsection
