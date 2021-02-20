@extends('layouts.admin')

@section('title', 'Create Chart Of Account')

@section('content')
{{-- Items Table --}}
<x-items-table :items="$chartOfAccounts" :modelName="'ChartOfAccount'" :columns="['name', 'code']" :header="['routeText' => 'Create Chart Of Account']"/>
{{-- Items Table --}}
@endsection


