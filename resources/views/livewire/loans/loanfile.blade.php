<div class="card card-custom mb-10 mt-5">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Files
            </h3>
        </div>

        <div class="card-toolbar">
            @livewire(
                'uploads.upload-care',
                [
                    'fileId' => $loan->id,
                    'fileType' => get_class($loan),
                    'parentLivewireComponent' => 'loans.loanfile',
                    'parentListener' => 'refresh',
                    'buttonLabel' => 'Add File',
                ],
                key('loan-upload-file-' . $loan->id),
            )
        </div>
    </div>

    <div class="card-body">
        @if ($files->isNotEmpty())
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>
                                        Name
                                    </th>
                                    <th>
                                        Link
                                    </th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($files as $file)
                                    <tr>
                                        <td>
                                            {{ $file->name }}
                                        </td>
                                        <td>
                                            <a href="{{ $file->url }}" target="_blank">
                                                {{ $file->url }}
                                            </a>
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
                                                            <a wire:click="confirmDeleteFile({{ $file->id }})"
                                                                class="btn-delete-employee-schedule navi-link"
                                                                style="cursor: pointer">
                                                                <span class="navi-icon">
                                                                    <i class="la la-trash"></i>
                                                                </span>
                                                                <span class="navi-text">
                                                                    Delete
                                                                </span>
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

                        @if (method_exists($files, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $files->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @else
            <div class="text-center">
                <span class="h1">
                    There are currently no files.
                </span>
            </div>
        @endif
    </div>
</div>
