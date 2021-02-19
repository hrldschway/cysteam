@extends('layouts.admin')

@section('title', 'Add Account Title')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Add Account Title</h3>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('chartOfAccounts.accountTitleStore', $chartOfAccount->id) }}">
                    @csrf
                    
                    <div class="form-group row">
                        <label for="parent_id" class="col-md-4 col-form-label text-md-right">Chart Of Account:</label>
                    
                        <a href="{{ route('chartOfAccounts.show', $chartOfAccount->id) }}" class="col-md-4 col-form-label">
                            {{ $chartOfAccount->name }}
                        </a>
                    </div>
                    <div class="form-group row">
                        <label for="name" class="col-md-4 col-form-label text-md-right">Name:</label>
                    
                        <div class="col-md-6">
                            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" placeholder="Name" required autofocus>
                    
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label for="code" class="col-md-4 col-form-label text-md-right">Code:</label>
                    
                        <div class="col-md-6">
                            <input id="code" type="text" class="form-control @error('code') is-invalid @enderror" name="code" placeholder="Code" required autofocus>
                    
                            @error('code')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                Add
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
