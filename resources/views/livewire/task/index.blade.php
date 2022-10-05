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
                    Tasks List
                </h3>
            </div>

            <div class="card-toolbar">
                <x-jet-button wire:click="openCreateModal">
                    <i class="icon-xl la la-plus text-white mr-2"></i>Create Task
                </x-jet-button>
      
                <x-jet-dialog-modal wire:model="isModal">
                    <x-slot name="title">
                        {{ $taskId ? 'Edit' : 'Create' }} Task
                    </x-slot>
        
                    <x-slot name="content">
                        @include('livewire.task.create')
                    </x-slot>
                </x-jet-dialog-modal>
            </div>
        </div>

        <div class="card-body">
            <div class="row justify-content-end">
                <div class="w-100">
                    <div class="form-group">
                        <div class="input-group">
                            <input wire:model="search" type="text" class="form-control" placeholder="Search for..." />

                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
  
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        @if ($tasks->isNotEmpty())
                            <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th class="text-center">User</th>
                                        <th class="text-center">Due Date</th>
                                        <th class="text-center">State</th>
                                        <th class="text-center">Notes</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($tasks as $task)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="symbol symbol-50 symbol-light-success">
                                                        <div class="symbol-label font-size-h5">
                                                            {{ strToUpper(substr($task->title, 0, 3)) }}</div>
                                                    </div>
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{ $task->title }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="text-center">
                                                <div>
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $task->user->name  }}
                                                    </span>
                                                </div>
                                            </td>

                                            <td class="text-center">
                                                <div class="ml-3">
                                                    <span class="line-height-sm d-block pb-2">
                                                        {{ Carbon\Carbon::parse($task->due_date)->format('F j, Y') }}
                                                    </span>
                                                </div>
                                            </td>

                                            <td class="text-center">
                                                <div>
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $task->state  }}
                                                    </span>
                                                </div>
                                            </td>

                                            <td class="text-center">
                                                <div>
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $task->notes  }}
                                                    </span>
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
                                                                <a href="{{ route('tasks.show', $task->id) }}"
                                                                    class="navi-link">
                                                                    <span class="navi-icon mr-1"><i class="la la-eye"></i></span>
                                                                    <span class="navi-text">View</span>
                                                                </a>
                                                            </li>
                                                            {{-- <li class="navi-item">
                                                                <a wire:click="openEditModal({{ $task->id }})" class="navi-link" style="cursor:pointer">
                                                                    <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                                    <span class="navi-text">Edit</span>
                                                                </a>
                                                            </li> --}}

                                                            <li class="navi-item">
                                                                <a wire:click="confirm({{ $task->id }})"
                                                                    class="btn-delete-employee-schedule navi-link" style="cursor: pointer">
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
                              {{ $tasks->links() }}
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
                confirmButtonText: "Yes, delete task!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDelete(event.detail.taskId);
                }
            });
        });
    </script>
@endpush
