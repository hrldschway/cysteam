@extends('layouts.admin')

@section('title', 'Material Receiving Reports')

@section('breadcrumb-items')
    <div class="flex no-printme">
        <li class="breadcrumb-item">
            <a class="text-muted">
                Material Receiving Report
            </a>
        </li>
    </div>
@endsection

@section('content')
    @livewire('material-receiving-report.index', key('material-receiving-reports'))
@endsection
