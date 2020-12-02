@extends('layouts.admin')

@section('title', 'Create Municipality')

@section('content')
{{-- Items Table --}}
<x-items-table :items="$municipalities" :modelName="'Municipality'" :columns="['name', 'address']"/>
{{-- Items Table --}}
@endsection
