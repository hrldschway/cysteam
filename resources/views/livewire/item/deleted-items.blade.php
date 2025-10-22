<div class="w-100">
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <div class="d-flex flex-col align-items-start">
                    <h3 class="card-label">
                        Deleted Items
                    </h3>
                    @if($deletedItems->isNotEmpty())
                        <span class="text-muted text-sm">
                            Items that have been removed from the active list. You can review or restore them if needed.
                        </span>
                    @endif
                </div>
            </div>
            <div class="card-toolbar">
                <div class="d-flex align-items-center">
                    <span class="text-muted">
                        Total Deleted Items: 
                    </span>
                    <span class="text-danger">
                        &nbsp;{{ formattedNumber($totalDeletedItems) }}
                    </span>
                </div>
            </div>
        </div>
    
        <div class="card-body pt-0">
            <div class="row align-items-center">
                <div class="col-md-12 mt-5">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 input-icon">
                            <input wire:model="search" type="text" class="form-control form-control-solid" placeholder="Search for...">
                            <span>
                                <i class="fas fa-search text-muted"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div wire:loading class="col-md-12 mt-8">
                <div class="w-100 d-flex justify-content-center align-items-center">
                    <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                    <span class="text-dark-75 text-xl">Loading...</span>
                </div>
            </div>
            <div wire:loading.remove>
                @if ($deletedItems->isNotEmpty())
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-md-12">
                                <table
                                    class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline table-head-bg">
                                    <thead>
                                        <tr>
                                            <th class="whitespace-no-wrap" style="padding-left: 13px !important; width: 30%">
                                                Name
                                            </th>
                                            <th>
                                                Price
                                            </th>
                                            <th>
                                                Deleted At
                                            </th>
                                            <th>
                                                Deleted By
                                            </th>
                                            <th></th>
                                        </tr>
                                    </thead>
        
                                    <tbody>
                                        @foreach ($deletedItems as $item)
                                            <tr>
                                                <td style="padding-left: 13px !important">
                                                    <a href="{{ route('items.show', $item->id) }}">
                                                        {{ $item->name }}
                                                    </a>
                                                </td>
                                                <td>
                                                    @money($item->price_with_tax, 'PHP')
                                                </td>
                                                <td>
                                                    <span class="text-uppercase whitespace-no-wrap">
                                                        {{ date('M-d-Y h:i A', strtotime($item->deleted_at)) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @if($item->deletedBy)
                                                        <a href="{{ route('users.show', $item->deletedBy->id) }}">
                                                            {{ $item->deletedBy->name }}
                                                        </a>
                                                    @endif
                                                </td>
                                                <td style="padding-right: 13px !important" class="text-right">
                                                    @if(auth()->user()->hasAnyRole(['Super Admin', 'Approver']))
                                                        <span wire:click="confirmRestoreItem({{ $item->id }})" class="label label-primary label-inline cursor-pointer">
                                                            RESTORE
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
        
                                @if (method_exists($deletedItems, 'links'))
                                    <div class="d-flex justify-content-center">
                                        {{ $deletedItems->links() }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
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
                                <span class="text-lg text-dark mt-5">There are currently no deleted items.</span>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function(e) {
            window.addEventListener('restore-item-password-input', function(event) {
                Swal.fire({
                    title: 'Restore Item',
                    icon: 'warning',
                    html: `
                        <span class="mb-2 font-weight-bolder"> ${event.detail.item.name} </span>
                        <input id="restore-item-password" type="password" placeholder="Enter password" class="swal2-input">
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
                            const password = $('#restore-item-password').val();
                            const managerCode = $('#manager-code').val();
                            const itemId = event.detail.item.id;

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
                                @this.validateUserPassword(itemId, { password }),
                                @this.validateManagerCode(itemId, { manager_code: managerCode })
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
                        @this.restoreItem(event.detail.item.id);
                    }
                });
            });
        });
    </script>
@endpush