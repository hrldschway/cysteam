@extends('layouts.admin')

@section('title', 'Show Customer')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Customer Info</div>

                <div class="card-body">
                    {{--Personnel Name --}}
                    <div class="form-group row">
                        <label for="personnel_name" class="col-md-3 col-form-label text-md-right">Personnel Name:</label>

                        <div class="col-md-6">
                            <label for="personnel_name" class="col-md-9 col-form-label text-md-left">{{ $customer->personnel_name }}</label>
                        </div>
                    </div>
                    {{--Personnel Name --}}

                    {{-- Company --}}
                    <div class="form-group row">
                        <label for="company" class="col-md-3 col-form-label text-md-right">Company:</label>

                        <div class="col-md-6">
                            <label for="company" class="col-md-9 col-form-label text-md-left">{{ $customer->company }}</label>
                        </div>
                    </div>
                    {{-- Company--}}

                    {{-- Details --}}
                    <div class="form-group row">
                        <label for="details" class="col-md-3 col-form-label text-md-right">Details:</label>

                        <div class="col-md-6">
                            <label for="details" class="col-md-9 col-form-label text-md-left">{{ $customer->details }}</label>
                        </div>
                    </div>
                    {{-- Details--}}

                    {{-- Address --}}
                    <div class="form-group row">
                        <label for="address" class="col-md-3 col-form-label text-md-right">Address:</label>

                        <div class="col-md-6">
                            <label for="address" class="col-md-9 col-form-label text-md-left">{{ $customer->address }}</label>
                        </div>
                    </div>
                    {{-- Address --}}

                    {{-- Contact no --}}
                    <div class="form-group row">
                        <label for="contact_number" class="col-md-3 col-form-label text-md-right">Contact No:</label>

                        <div class="col-md-6">
                            <label for="contact_number" class="col-md-9 col-form-label text-md-left">{{ $customer->contact_number }}</label>
                        </div>
                    </div>
                    {{-- Contact no --}}

                    {{-- Email --}}
                    <div class="form-group row">
                        <label for="email" class="col-md-3 col-form-label text-md-right">Email:</label>

                        <div class="col-md-6">
                            <label for="email" class="col-md-9 col-form-label text-md-left">{{ $customer->email }}</label>
                        </div>
                    </div>
                    {{-- Email--}}

                    {{-- Mode of payment--}}
                    <div class="form-group row">
                        <label for="mode_of_payment" class="col-md-3 col-form-label text-md-right">Mode of Payment:</label>

                        <div class="col-md-6">
                            <label for="mode_of_payment" class="col-md-9 col-form-label text-md-left">{{ $customer->mode_of_payment }}</label>
                        </div>
                    </div>
                    {{-- Mode of payment --}}

                    {{-- Credit Limit --}}
                    <div class="form-group row">
                        <label for="credit_limit" class="col-md-3 col-form-label text-md-right">Credit Limit:</label>

                        <div class="col-md-6">
                            <label for="credit_limit" class="col-md-9 col-form-label text-md-left">{{ $customer->credit_limit }}</label>
                        </div>
                    </div>
                    {{-- Credit Limit--}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
