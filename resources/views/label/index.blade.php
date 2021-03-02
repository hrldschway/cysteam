@extends('layouts.admin')

@section('title', 'Create Label')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-primary">Labels</a>
    </li>
@endsection

@section('content')

{{-- Label Items table --}}
<x-items-table :items="$labels" :modeName="'Label'" :columns="['name']" />
{{-- Label Items table --}}

@endsection
