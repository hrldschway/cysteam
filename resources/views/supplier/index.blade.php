@extends('layouts.admin')

@section('title', 'Create Supplier')

@section('content')

<div class="row">
    <div class="col-lg-12">
        <a class="btn btn-primary font-weight-bolder m-2 float-right" href="{{ route('suppliers.export') }}">
            <i class="icon-xl la la-download"></i> Export
        </a>

        <a class="btn btn-primary font-weight-bolder m-2 float-right" href="{{ route('suppliers.importForm') }}">
            <i class="icon-xl la la-upload"></i> Import
        </a>
    </div>
</div>

{{-- Items Table --}}
<x-items-table :items="$suppliers" :columns="['name', 'email', 'contacts', 'mode_of_payment', 'terms']"/>
{{-- Items Table --}}

@endsection


