@extends('layouts.admin')

@section('title', 'Show User')

@section('content')<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                User Details
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-primary font-weight-bolder m-2">
                <i class="icon-xl la la-pencil" text-success mr-5></i> 
            </a> 

            <form class="d-inline" action="{{ route('users.destroy', $user->id)}}" method="post">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger font-weight-bolder m-2"
                    type="submit">
                    <i class="icon-xl la la-trash"></i>
                </button>
            </form>
            <!--end::Button-->
        </div>
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                    @if($user->profilePhoto()->first())
                        <img src="{{ Storage::url($user->profilePhoto()->first()->id . '/' . $user->profilePhoto()->first()->file_name) }}" class="rounded mb-4 mx-auto d-block img-thumbnail text-center" style="width: 300px">

                        <div class="col-4 offset-4 d-flex justify-content-around">
                            <a href="{{ route('medias.attachProfilePhotoForm', ['users', $user->id]) }}" class="btn btn-sm btn-primary"><i class="icon-xl la la-refresh"></i>Update</a>

                            <a href="{{ route('medias.detachDocument', ['users', $user->id, $user->profilePhoto()->first()->id]) }}" class="btn btn-sm btn-danger"><i class="icon-xl la la-remove"></i>Remove</a>
                        </div>
                    @else
                        <img src="{{ asset('images/avatar.jpg') }}" class="rounded mb-4 mx-auto d-block img-thumbnail text-center" style="width: 300px">

                        <div class="col-4 offset-4 d-flex justify-content-around">
                            <a href="{{ route('medias.attachProfilePhotoForm', ['users', $user->id]) }}" class="btn btn-sm btn-primary"><i class="icon-xl la la-plus"></i>Upload</a>
                        </div>
                    @endif

                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <tbody>
                    
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Name</span>
                                </td>
                                <td>
                                    {{ $user->name }} 
                                </td>
                            </tr>
                            
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Email: </span>
                                </td>
                                <td>
                                    {{ $user->email }}
                                </td>
                            </tr>
                        </tbody>

                    </table>
                    <!--end: Datatable-->
                </div>
            </div>
        </div>
    </div>
</div>
<!--end::Card-->
<div class="row">
    <div class="col-sm-12">
        {{-- Items Table --}}
        <x-items-table 
            :items="$roles" 
            :modelName="'Role'" 
            :columns="['name']" 
            :listMode="'single'"
            :actionLinks="['destroy']" 
            :header="[
                'routeName' => 'users.attachRoleForm', 
                'routeParameters' => $user->id, 
                'routeText' => 'Attach Role']"
            :detachParameters="[$user->id]" />
        {{-- Items Table --}}
    </div>
</div>
@endsection
