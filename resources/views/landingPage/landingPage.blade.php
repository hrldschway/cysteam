@extends('layouts.admin_noside')

@section('content')

<div class="min-vh-75 container-fluid main_container">

<div class="row mt-30 m-auto container">
    {{-- Total Sales --}}


    <a class="nav-link py-10 rounded  role" data-toggle="pill" href="#tab_forms_widget_5">
        <i class="fas fa-desktop role__icon"></i>
        <span class="nav-text font-size-lg py-2 font-weight-bolder text-center">
            POS
        </span>
    </a>

    <a class="nav-link py-10 rounded  role" data-toggle="pill" href="#tab_forms_widget_5">
        <i class="fas fa-desktop role__icon"></i>
        <span class="nav-text font-size-lg py-2 font-weight-bolder text-center">
            Receipts
        </span>
    </a>

    <a class="nav-link py-10 rounded  role" data-toggle="pill" href="#tab_forms_widget_5">
        <i class="fas fa-desktop role__icon"></i>
        <span class="nav-text font-size-lg py-2 font-weight-bolder text-center">
            Collection
        </span>
    </a>

    <a class="nav-link py-10 rounded  role" data-toggle="pill" href="#tab_forms_widget_5">
        <i class="fas fa-desktop role__icon"></i>
        <span class="nav-text font-size-lg py-2 font-weight-bolder text-center">
            Customer
        </span>
    </a>

    <a class="nav-link py-10 rounded  role" data-toggle="pill" href="#tab_forms_widget_5">
        <i class="fas fa-desktop role__icon"></i>
        <span class="nav-text font-size-lg py-2 font-weight-bolder text-center">
            Item
        </span>
    </a>
</div>



@endsection
