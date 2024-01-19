@extends('layouts.admin')

@section('title', 'Show User')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('users.index') }}" class="text-primary">
            Overview
        </a>
    </li>

    <li class="breadcrumb-item">
        <a class="text-muted">
            User Details
        </a>
    </li>
@endsection

@section('content')
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    User Details
                </h3>
            </div>
            <div class="card-toolbar">
                @can('users_delete')
                    <form class="d-inline" action="{{ route('users.destroy', $user->id) }}" method="post">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger font-weight-bolder m-2" type="submit">
                            <i class="icon-xl la la-trash"></i>
                        </button>
                    </form>
                @endcan
            </div>
        </div>
        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    @livewire('upload-image.upload-image', ['imageId' => $user->id, 'model' => App\Models\User::class])
                    @livewire('user.user-details', ['userId' => $user->id], key($user->name . '-user-details'))
                </div>
            </div>
        </div>
    </div>

    @if (auth()->user()->hasAnyRole(['Super Admin', 'Manager']))
        @livewire('user.roles.index', ['userId' => $user->id])
        <div class="row">
            <div class="col-md-12">
                @livewire('user.notification', ['userId' => $user->id], key('user-notification-' . $user->id))
            </div>

            <div class="col-md-12">
                @livewire('user.user-device-index', ['userId' => $user->id], key('user-devices-index-' . $user->id))
            </div>

            @if ($user->id == auth()->user()->id)
                <div class="col-md-12 mb-2">
                    @livewire('user.change-password', ['userId' => $user->id], key('user-change-password-' . $user->id))
                </div>
            @endif
        </div>
    @endif
@endsection
