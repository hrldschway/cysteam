@extends('layouts.admin')

@section('title', 'Create Category')

@section('content')

{{-- Category Items table --}}
<x-items-table :items="$categories" :modeName="'Category'" :columns="['name']" :header="['routeText' => 'Create Category']"/>
{{-- Category Items table --}}

@endsection
