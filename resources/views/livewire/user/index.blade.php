<div>
    @if (session()->has('message'))
        <div class="alert alert-success alert-styled-left alert-dismissible">
            <div>
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <span class="text-md">{{ session('message') }}</span>
            </div>
        </div>
    @endif

    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    User
                </h3>
            </div>
            <div class="card-toolbar">
                <x-jet-button wire:click="openCreateModal">
                    <i class="icon-xl la la-plus text-white mr-2"></i>Create User
                </x-jet-button>

                <x-jet-dialog-modal wire:model="isModal">
                    <x-slot name="title">
                        {{ $userId ? 'Edit' : 'Create' }} User
                    </x-slot>

                    <x-slot name="content">
                        @include('livewire.user.create')
                    </x-slot>
                </x-jet-dialog-modal>
            </div>
        </div>
    
        <div class="card-body">
            <div class="row justify-content-end">
                <div class="w-100">
                    <form action="" method="GET">
                        <div class="form-group">
                            <div class="input-group">
                                <input wire:model="search" type="text" class="form-control" name="search" placeholder="Search for..." />
                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
    
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        @if($users->isNotEmpty())
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th class="text-left">Name</th>
                                    <th class="text-center">Email</th>
                                    <th></th>
                                </tr>
                            </thead>
    
                            <tbody>
                                @foreach($users as $user)
                                <tr>
                                    <td class="text-left">
                                        <div class="d-flex align-items-center">
                                            <div class="d-flex align-items-center">
                                                @if ($user->file)
                                                    <img src="{{ $user->file->url }}"
                                                        class="img-thumbnail img-fluid text-center" style="height: 50px; width: 50px; object-fit:fill">
                                                @else
                                                    <div class="symbol symbol-50 symbol-light-success">
                                                        <div class="symbol-label font-size-h5">
                                                            {{ strToUpper(substr($user->name, 0, 3)) }}
                                                        </div>
                                                    </div>
                                                @endif
                                                <div class="ml-3 d-flex">
                                                    <div>
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{ $user->name }}
                                                        </span>
                                                        <span class="text-muted font-weight-bold">
                                                            #{{ $user->id }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="text-center">
                                        <div>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $user->email  }}
                                            </span>
                                        </div>
                                    </td>
    
                                    <td class="text-right">
                                        <div class="dropdown dropdown-inline">
                                            <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                <i class="ki ki-bold-more-ver"></i>
                                            </a>

                                            <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="width: 200px">
                                                <ul class="navi navi-hover">
                                                    <li class="navi-item">
                                                        <a href="{{ route('users.show', $user->id) }}" class="navi-link" style="cursor:pointer">
                                                            <span class="navi-icon"><i class="la la-eye"></i></span>
                                                            <span class="navi-text">View Details</span>
                                                        </a>
                                                    </li>

                                                    <li class="navi-item">
                                                        <a wire:click="openEditModal({{ $user->id }})" class="navi-link" style="cursor:pointer">
                                                            <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                            <span class="navi-text">Edit</span>
                                                        </a>
                                                    </li>

                                                    <li class="navi-item">
                                                        <a wire:click="confirm({{ $user->id }})"
                                                            class="btn-delete-employee-schedule navi-link" style="cursor: pointer">
                                                            <span class="navi-icon"><i class="la la-trash"></i></span>
                                                            <span class="navi-text">Delete</span>
                                                        </a>
                                                    </li>

                                                    @if($user->id == auth()->user()->id)
                                                        <li class="navi-item">
                                                            <a wire:click="$emit('openModal', 'user.change-password-form', {{ json_encode(['userId' => $user->id]) }})"
                                                                class="btn-delete-employee-schedule navi-link" style="cursor: pointer">
                                                                <span class="navi-icon"><i class="la la-key"></i></span>
                                                                <span class="navi-text">Change Password</span>
                                                            </a>
                                                        </li>
                                                    @endif
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @endif
    
                        @if(method_exists($users, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $users->links() }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        window.addEventListener('swal:confirm', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete user!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDelete(event.detail.userId);
                }
            });
        });
    </script>
@endpush