<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Files
            </h3>
        </div>

        <div class="card-toolbar">
            <x-jet-button wire:click="openCreateModal">
                <i class="icon la la-plus text-white mr-2"></i>Create File
            </x-jet-button>

            <x-jet-dialog-modal wire:model="isModal">
                <x-slot name="title">
                    {{ $loanFileId ? 'Edit' : 'Create' }} File
                </x-slot>

                <x-slot name="content">
                    @include('livewire.loans.create_loan_file')
                </x-slot>
            </x-jet-dialog-modal>
        </div>
    </div>

    <div class="card-body">
        @if ($loanFiles->isNotEmpty())
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th class="text-center">Filename</th>
                                    <th class="text-center">link</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($loanFiles as $loanFile)
                                    <tr>
                                        <td class="text-center">
                                            {{ $loanFile->filename }}
                                        </td>
                                        <td class="text-center">
                                            {{ $loanFile->link }}
                                        </td>
                                        <td class="text-right">
                                            <div class="dropdown dropdown-inline">
                                                <a href="#"
                                                    class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
                                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="ki ki-bold-more-ver"></i>
                                                </a>

                                                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right"
                                                    style="">
                                                    <ul class="navi navi-hover">

                                                        <li class="navi-item">
                                                            <a wire:click="openEditModal({{ $loanFile->id }})"
                                                                class="navi-link" style="cursor:pointer">
                                                                <span class="navi-icon"><i
                                                                        class="la la-pencil"></i></span>
                                                                <span class="navi-text">Edit</span>
                                                            </a>
                                                        </li>

                                                        <li class="navi-item">
                                                            <a wire:click="confirm({{ $loanFile->id }})"
                                                                class="btn-delete-employee-schedule navi-link"
                                                                style="cursor: pointer">
                                                                <span class="navi-icon"><i
                                                                        class="la la-trash"></i></span>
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

                        @if (method_exists($loanFiles, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $loanFiles->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @else
            <h1 class="text-center">
                There are currently no loan files.
            </h1>
        @endif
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
                confirmButtonText: "Yes, delete file!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDelete(event.detail.loanFileId);
                }
            });
        });
    </script>
@endpush
