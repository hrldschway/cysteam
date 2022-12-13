@extends('layouts.admin')

@section('title', 'Add Collateral')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('collaterals.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('borrowers.show', $loan->borrower->id ) }}" class="text-primary">
            {{ $loan->borrower->customer->name }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('loans.show', $loan->id ) }}" class="text-primary">
            Loan Details
        </a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Amortization</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-custom mb-10">
            <div class="card-header">
                <div class="card-title">
                    <h3 class="card-label">
                        Create Amortizations
                    </h3>
                </div>
            </div>

            <div class="card-body">
                <form class="form-app-create" method="POST" action="#">
                    @csrf
                    
                    <div class="form-group row">
                        <label for="principal_amount" class="col-md-4 col-form-label text-md-right">Principal Amount:</label>
                    
                        <div class="col-md-6">
                            <input id="principal_amount" type="number" class="form-control @error('principal_amount') is-invalid @enderror" name="principal_amount" value="" placeholder="Enter principal amount" required autofocus>
                    
                            @error('principal_amount')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                             @enderror
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label for="borrower" class="col-md-4 col-form-label text-md-right">Interest:</label>
                        <div class="col-md-6">
                            <select name="interest" class="form-control searchable-select" id="interest" data-placeholder="Select interest" required>
                                <option value=""></option>
                                <option value="1">1%</option>
                                <option value="2">2%</option>
                                <option value="3">3%</option>
                                <option value="4">4%</option>
                                <option value="5">5%</option>
                            </select>
                
                            @error('interest')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="first_due_date" class="col-md-4 col-form-label text-md-right">First Due Date:</label>
                    
                        <div class="col-md-6">
                            <input id="first_due_date" type="date" class="form-control @error('first_due_date') is-invalid @enderror" name="first_due_date" value="" required autofocus>
                    
                            @error('first_due_date')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                             @enderror
                        </div> 
                    </div>
                    
                    <div class="form-group row">
                            <label for="terms" class="col-md-4 col-form-label text-md-right">Terms:</label>
                        
                        <div class="col-md-6 d-flex p-0">
                            <div class="col-md-6">
                                <input id="terms" type="number" class="form-control @error('terms') is-invalid @enderror" name="terms" placeholder="Enter term" required autofocus>
                        
                                @error('terms')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <select name="options" class="form-control searchable-select" id="options" data-placeholder="Select term" required>
                                    <option value=""></option>
                                    <option value="Months">Months</option>
                                    <option value="Years">Years</option>
                                </select>
                        
                                @error('options')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="borrower" class="col-md-4 col-form-label text-md-right">Repayment Frequency:</label>
                        <div class="col-md-6">
                            <select name="repayment_frequency" class="form-control searchable-select" id="repayment_frequency" data-placeholder="Select repayment frequency" required>
                                <option value=""></option>
                                @foreach ($repaymentFrequencies as $repaymentFrequency)
                                    <option value="{{ $repaymentFrequency }}">{{ $repaymentFrequency }}</option>
                                @endforeach
                            </select>
                
                            @error('repayment_frequency')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button class="btn btn-primary">
                                Generate Amortization
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
        @include('loans.amortizations.amortization_schedule')
    </div>
</div>

@endsection
