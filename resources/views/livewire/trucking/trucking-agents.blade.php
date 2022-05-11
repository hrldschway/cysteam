<div class="card card-custom mb-10 row">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Agent
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            @if (!$trucking->is_closed)
                <a href="{{ route('truckings.attachEmployeeForm', $trucking->id) }}" class="btn btn-primary"
                    target="_blank">
                    <i class="icon-xl la la-plus" text-success mr-5></i>Attach Agent
                </a>
            @endif
            <!--end::Button-->
        </div>
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    <div class="w-100">
                        <div class="form-group">
                            <div class="input-group">
                                <input wire:model="search" type="text" class="form-control" name="search"
                                    placeholder="Search for...">
                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if ($agents->isNotEmpty())
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Job Description</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($agents as $agent)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">
                                                        {{ strToUpper(substr($agent->first_name, 0, 3)) }}
                                                    </div>
                                                </div>
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $agent->full_name }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $agent->pivot->job_description }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-right">
                                            <button wire:click="confirmDetachAgent('{{ $agent->id }}')"
                                                class="btn btn-sm btn-clean btn-icon" type="submit">
                                                <i class="la la-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center">
                            {{ $agents->links() }}
                        </div>
                    @else
                        <div class="h2 text-center">
                            @if ($search)
                                No agent found.
                            @else
                                No agent attached.
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
