<div>
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title d-flex justify-content-between">
                <h3 class="card-label">
                    Users
                </h3>
            </div>
            <div class="card-toolbar">
                <button class="btn btn-sm btn-primary"
                wire:click="$emit('openModal', 'user.form')">
                    <i class="flaticon-add icon-md"></i>
                    Create User
                </button>
            </div>
        </div>
  
        <div class="card-body pt-5">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="w-100 d-flex align-items-center">
                        <div class="form-group mb-0" style="width: 100%">
                            <div class="input-group">
                                <input wire:model="search" type="search" class="form-control" name="search" placeholder="Search for..."/>
                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div> 
                        </div>
                    </div>
                    <div wire:loading wire:target="search" class="col-md-12 mt-8">
                        <div class="w-100 d-flex justify-content-center align-items-center">
                            <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                            <span class="text-dark-75 text-xl">Loading...</span>
                        </div>
                    </div>
                    <div wire:loading.remove wire:target="search" class="col-md-12">
                        @if ($users->isNotEmpty())
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th></th>
                                </thead>
                                <tbody>
                                    @foreach ($users as $user)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="d-flex align-items-center">
                                                        @if ($user->file)
                                                            <img src="{{ $user->file->url }}"
                                                                class="img-thumbnail img-fluid text-center" style="height: 45px; width: 45px; object-fit:cover">
                                                        @else
                                                            <div class="symbol symbol-45 symbol-light-primary">
                                                                <div class="symbol-label text-md">
                                                                    {{ getNameInitials($user->name) }}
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
                                            <td>
                                                {{ $user->email }}
                                            </td>
                                            <td class="text-right">
                                                @if(!$user->hasAnyRole(['Super Admin']) || auth()->user()->hasAnyRole(['Super Admin']))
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
            
                                                                @if(auth()->user()->hasAnyRole(['Super Admin']))
                                                                    <li class="navi-item">
                                                                        <a wire:click="$emit('openModal', 'user.form', {{ json_encode(['userId' => $user->id]) }})" class="navi-link" style="cursor:pointer">
                                                                            <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                                            <span class="navi-text">Edit</span>
                                                                        </a>
                                                                    </li>
                                                                    <li class="navi-item">
                                                                        <a wire:click="delete({{ $user->id }})"
                                                                            class="btn-delete-employee-schedule navi-link" style="cursor: pointer">
                                                                            <span class="navi-icon"><i class="la la-trash"></i></span>
                                                                            <span class="navi-text">Delete</span>
                                                                        </a>
                                                                    </li>
                                                                @endif
            
                                                                @if(auth()->user()->hasAnyRole(['Super Admin', 'Approver']) && $user->id != auth()->user()->id && !$user->hasAnyRole(['Super Admin']))
                                                                    <li class="navi-item">
                                                                        <a wire:click="confirmSuspendUser({{ $user->id }})" class="navi-link" style="cursor:pointer">
                                                                            <span class="navi-icon"><i class="la la-ban"></i></span>
                                                                            <span class="navi-text">Suspend User</span>
                                                                        </a>
                                                                    </li>
                                                                @endif
            
                                                                @if($user->id == auth()->user()->id && !auth()->user()->hasRole('Super Admin'))
                                                                    <li class="navi-item">
                                                                        <a wire:click="$emit('openModal', 'user.change-password-form', {{ json_encode(['userId' => $user->id]) }})"
                                                                            class="btn-delete-employee-schedule navi-link" style="cursor: pointer">
                                                                            <span class="navi-icon"><i class="la la-key"></i></span>
                                                                            <span class="navi-text">Change Password</span>
                                                                        </a>
                                                                    </li>
                                                                @endif

                                                                @if(auth()->user()->hasAnyRole(['Super Admin']))
                                                                    <li class="navi-item">
                                                                        <a wire:click="$emit('openModal', 'user.superadmin-reset-password', {{ json_encode(['userId' => $user->id]) }})"
                                                                            class="btn-delete-employee-schedule navi-link" style="cursor: pointer">
                                                                            <span class="navi-icon"><i class="la la-key"></i></span>
                                                                            <span class="navi-text">Super Admin Reset Password</span>
                                                                        </a>
                                                                    </li>
                                                                @endif
                                                            </ul>
                                                        </div>
                                                    </div>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @if(method_exists($users, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $users->links() }}
                                </div>
                            @endif
                        @else
                            <div class="w-100 d-flex justify-content-center">
                                <div class="d-flex flex-col align-items-center">
                                    <span class="svg-icon svg-icon-primary svg-icon-8x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24"/>
                                            <path d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z" fill="#000000" opacity="0.3"/>
                                            <path d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z" fill="#000000"/>
                                        </g>
                                    </svg><!--end::Svg Icon--></span>
                                    @if ($search)
                                        <span class="text-lg text-dark mt-5">There are no results for <strong>"{{ $search }}"</strong>.</span>
                                    @else
                                        <span class="text-lg text-dark mt-5">There are currently no users.</span>
                                    @endif
                                </div>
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
        $(document).ready(function(e) {
            window.addEventListener('suspend-user-password-input', function(event) {
                Swal.fire({
                    title: 'Suspend User',
                    icon: 'warning',
                    html: `
                        <span class="mb-2 font-weight-bolder"> ${event.detail.user.name} </span>
                        <input id="suspend-user-password" type="password" placeholder="Enter password" class="swal2-input">
                        <input id="manager-code" type="text" placeholder="Enter manager's code" class="swal2-input">
                        <span class="text-md text-dark-75 font-normal">Are you sure you want to do this?</span>
                    `,
                    customClass: 'swal2-overflow',
                    confirmButtonText: 'Yes',
                    cancelButtonText: 'Cancel',
                    showCancelButton: true,
                    showCloseButton: false,
                    reverseButtons: true,
                    preConfirm: function() {
                        return new Promise((resolve, reject) => {
                            const password = $('#suspend-user-password').val();
                            const managerCode = $('#manager-code').val();
                            const userId = event.detail.user.id;

                            if (!password) {
                                Swal.showValidationMessage('Please enter your password.');
                                return;
                            }
                            if (!managerCode) {
                                Swal.showValidationMessage('Please enter the manager\'s code.');
                                return;
                            }

                            // Validate both password and manager code in Livewire
                            Promise.all([
                                @this.validateUserPassword(userId, { password }),
                                @this.validateManagerCode(userId, { manager_code: managerCode })
                            ]).then(([passwordValidation, codeValidation]) => {
                                if (passwordValidation) {
                                    Swal.showValidationMessage(passwordValidation);
                                    Swal.enableButtons();
                                } else if (codeValidation) {
                                    Swal.showValidationMessage(codeValidation);
                                    Swal.enableButtons();
                                } else {
                                    Swal.resetValidationMessage();
                                    resolve({ password, manager_code: managerCode });
                                }
                            });
                        });
                    },
                }).then(function(result) {
                    if (result.value) {
                        @this.suspendUser(event.detail.user);
                    }
                });
            });
        });
    </script>
@endpush
  