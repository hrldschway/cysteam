<div class="card card-custom mb-10 row">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Agent
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            @if ($trucking->is_closed != 1)
                <a href="{{ route('agents.create', $trucking->id) }}" class="btn btn-primary font-weight-bolder">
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
                    @if ($agents->isNotEmpty())
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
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
                                                        {{ $agent->employee ? strToUpper(substr($agent->employee->first_name, 0, 3)) : strToUpper(substr($agent->user->name, 0, 3)) }}
                                                    </div>
                                                </div>
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $agent->employee 
                                                            ? $agent->employee->first_name . ' ' . $agent->employee->last_name 
                                                            : $agent->user->name }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $agent->job_description }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-right">
                                            <button wire:click="confirmDeleteAgent('{{ $trucking->id }}', '{{ $agent->id }}')" class="btn btn-sm btn-clean btn-icon" type="submit">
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
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        window.addEventListener('swal:confirmDeleteAgent', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete agent!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.deleteAgent(event.detail.truckingId, event.detail.agentId);
                }
            });
        });
    </script>
@endpush