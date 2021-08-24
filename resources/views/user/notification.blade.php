@extends('layouts.admin')

@section('title', 'Attach Notification')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('users.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('users.show', $user->id) }}" class="text-primary">{{ $user->name }}</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Attach Notification</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Attach Notification</h3>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('users.attachReceiveNotificationStore', $user->id) }}">
                    @csrf
                    <div class="form-group">
                        <div class="checkbox-list">
                            @foreach($notificationTypes as $notificationType)
                                <label class="checkbox">
                                <input type="checkbox" class="form-control @error('notificationType') is-invalid @enderror" name="notificationType[]" value="{{ $notificationType }}" @if($user->receiveNotifications()->where('type', $notificationType)->exists()) checked="checked" @endif>
                                <span></span>{{ $notificationType }}</label>
                            @endforeach
                        </div>
                        
                        @foreach($errors->all() as $error)
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $error }}</strong>
                            </span>
                        @endforeach
                    </div>
                    @error('notificationType')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                Attach
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
