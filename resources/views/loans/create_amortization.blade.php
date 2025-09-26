@extends('layouts.admin')

@section('title', 'Add Collateral')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('borrowers.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('borrowers.show', $loan->borrower->id ) }}" class="text-muted">
            {{ $loan->borrower->name ?? $loan->borrower->company }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('loans.show', $loan->id ) }}" class="text-muted">
            Loan Details
        </a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Create Amortization</span>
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
                <div class="form-app-create">
                    @csrf
                    <div class="form-group row">
                        <label for="principalAmount" class="col-md-4 col-form-label text-md-right">Principal Amount:</label>
                    
                        <div class="col-md-6">
                            <input id="principalAmount" type="number" class="form-control field" disabled value="{{ $loan->amount }}" placeholder="Enter principal amount" required autofocus>
                    		<span id="principalAmountError" class="invalid-feedback" role="alert"></span>
                        </div>
                    </div>
                    
					<div class="form-group row">
                        <label for="interestMethod" class="col-md-4 col-form-label text-md-right">Interest Method:</label>
                        <div class="col-md-6">
                            <select class="form-control searchable-select field" id="interestMethod" data-placeholder="Select interest Method">
                                <option value=""></option>
                                <option value="Flat Interest">Flat Interest</option>
                                <option value="Diminishing Balance">Diminishing Balance</option>
                            </select>
                			<span id="interestMethodError" class="invalid-feedback" role="alert"> </span> 
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="interest" class="col-md-4 col-form-label text-md-right">Interest:</label>
                        <div class="col-md-6">
                            <select class="form-control searchable-select field" id="interest" data-placeholder="Select interest">
                                <option value=""></option>
                                <option value="1">1%</option>
                                <option value="2">2%</option>
                                <option value="3">3%</option>
                                <option value="4">4%</option>
                                <option value="5">5%</option>
								<option value="6">6%</option>
								<option value="7">7%</option>
								<option value="8">8%</option>
								<option value="9">9%</option>
								<option value="10">10%</option>
                            </select>
                			<span id="interestError" class="invalid-feedback" role="alert"> </span> 
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="vatPercentage" class="col-md-4 col-form-label text-md-right">VAT:</label>
                        <div class="col-md-6">
                            <select class="form-control searchable-select field" id="vatPercentage" data-placeholder="Select VAT percentage">
                                <option value=""></option>
                                <option value="0">0%</option>
                                <option value="{{ config('company.tax') }}">{{ config('company.tax') * 100 }}%</option>
                            </select>
                			<span id="interestError" class="invalid-feedback" role="alert"> </span> 
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="firstDueDate" class="col-md-4 col-form-label text-md-right">
                            First Due Date:
                        </label>

                        <div class="col-md-6">
                            <div class="input-group date">
                                <input id="firstDueDate" type="text"
                                    class="form-control datepicker field" name="due_date" readonly
                                    placeholder="Select date" />
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                        <i class="la la-calendar-check-o"></i>
                                    </span>
                                </div>
                            </div>
                            <span id="firstDueDateError" class="invalid-feedback" role="alert"></span>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                            <label for="terms" class="col-md-4 col-form-label text-md-right">Terms:</label>
                        
                        <div class="col-md-6 d-flex p-0">
                            <div class="col-md-6">
                                <input id="terms" type="number" class="form-control field" placeholder="Enter number of term">
								<span id="termsError" class="invalid-feedback" role="alert"></span>
                            </div>
                            
                            <div class="col-md-6">
                                <select class="form-control searchable-select field" id="termsType" data-placeholder="Select term">
                                    <option value=""></option>
                                    <option value="Months">Months</option>
                                </select>
								<span id="termsTypeError" class="invalid-feedback" role="alert"></span>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="borrower" class="col-md-4 col-form-label text-md-right">Repayment Frequency:</label>
                        <div class="col-md-6">
                            <select class="form-control searchable-select field" id="repaymentFrequency" data-placeholder="Select repayment frequency">
                                <option value=""></option>
                                @foreach ($repaymentFrequencies as $repaymentFrequency)
                                    <option value="{{ $repaymentFrequency }}">{{ $repaymentFrequency }}</option>
                                @endforeach
                            </select>
                
                            <span id="repaymentFrequencyError" class="invalid-feedback" role="alert"></span>
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button class="btn btn-primary" id="btnGenerateAmortizationSchedule">
                                Generate Amortization
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        @include('loans.amortizations.amortization_schedule')
		@include('loans.amortizations.js_script', ["endpointAmortizationUrl" => "/borrowers/$loan->borrower_id/loans/$loan->id/generate-amortizations"])
    </div>
</div>

@endsection
