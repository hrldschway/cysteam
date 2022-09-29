<div>
    @if (session()->has('message'))
        <div class="alert alert-success alert-styled-left alert-dismissible">
            <div>
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <span class="text-md">{{ session('message') }}</span>
            </div>
        </div>
    @endif 

    <div class="card card-custom mb-10 row">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Task Items
                </h3>
            </div>
            <div class="d-flex">
                    <div class="card-toolbar">
                        <x-jet-button wire:click="openCreateModal">
                            <i class="icon-xl la la-plus text-white mr-2"></i>Create Task Items
                        </x-jet-button>
        
                        <x-jet-dialog-modal wire:model="isModal">
                            <x-slot name="title">
                                {{ $taskItemId ? 'Edit' : 'Create' }} Task Items
                            </x-slot>
        
                            <x-slot name="content">
                                @include('livewire.task.task-items-create')
                            </x-slot>
        
                        </x-jet-dialog-modal>
                    </div>
            </div>
        </div>
        <div class="card-body">
            <div class="w-100">
                <form action="" method="GET">
                    <div class="form-group">
                        <div class="input-group">
                            <input wire:model="search" type="text" class="form-control" name="search"
                                value="{{ request()->get('search') }}" placeholder="Search for..." />
                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        @if ($taskItems->isNotEmpty())
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th width="40%">Description</th>
                                        <th class="text-center">State</th>
                                        <th class="text-center">Remarks</th>
                                        <th class="text-center"></th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($taskItems as $taskItem)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="symbol symbol-50 symbol-light-success">
                                                        <div class="symbol-label font-size-h5">
                                                            @if($taskItem)
                                                                {{ strToUpper(substr($taskItem->description, 0, 3)) }}
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center">
                                                        <div class="ml-3">
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                {{ $taskItem->description  }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
    
                                            <td class="text-center">
                                                <div>                                                
                                                    @if ($taskItem->is_state == 1)
                                                        <span class="font-weight-bolder label label-sm label-light-success label-inline p-2 min-w-45px">Completed</span>
                                                    @else
                                                        <span class="font-weight-bolder label label-sm label-light-danger label-inline p-2 min-w-45px">In-progress</span>
                                                    @endif
                                                </div>
                                            </td>
    
                                            <td class="text-center">
                                                <div>
                                                    {{ $taskItem->remarks }}
                                                </div>
                                            </td>
                 
                                            <td class="text-right">
                                                <div class="dropdown dropdown-inline">
                                                    <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                        <i class="ki ki-bold-more-ver"></i>
                                                    </a>
        
                                                    <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                                        <ul class="navi navi-hover">
                                                            <li class="navi-item">
                                                                <a wire:click="openEditModal({{ $taskItem->id }})" class="navi-link">
                                                                    <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                                    <span class="navi-text">Edit </span>
                                                                </a>
                                                            </li>
    
                                                            <li class="navi-item">
                                                                <a wire:click="confirmDeleteTaskItem({{ $taskItem->id }})"
                                                                    class="navi-link" style="cursor: pointer">
                                                                    <span class="navi-icon"><i class="la la-trash"></i></span>
                                                                    <span class="navi-text">Delete</span>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="d-flex justify-content-center">
                                {{ $taskItems->links() }}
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
        window.addEventListener('swal:confirmDeleteTaskItem', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete Task Item",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDelete(event.detail.taskItemId);
                }
            });
        });
    </script>
@endpush