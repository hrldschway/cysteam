<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Purchase Planning
            </h3>
        </div>
        <div class="card-toolbar">
            <a href="{{ route('purchasePlannings.create') }}" class="btn btn-primary">
                <i class="icon-xl la la-plus" text-success mr-5></i> Create Purchase Planning
            </a>
        </div>
    </div>

    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <div class="input-group">
                        <input wire:model="searchQuery" type="text" class="form-control" placeholder="Search for..." />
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
                    @if($purchasePlannings->isNotEmpty())
                        <!--begin: Datatable-->
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>From Date</th>
                                    <th>To Date</th>
                                    <th>Description</th>
																		<th>Amount</th>
                                    <th ></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($purchasePlannings as $purchasePlanning)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ Carbon\Carbon::parse($purchasePlanning->from_at)->format('F j, Y') }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ Carbon\Carbon::parse($purchasePlanning->to_at)->format('F j, Y') }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $purchasePlanning->description }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

																				<td>
																					<div class="d-flex align-items-center">
																							<div class="ml-3">
																									<span class="text-dark-75 line-height-sm d-block pb-2">
																										@money($purchasePlanning->purchaseRequests->sum('total_amount') ?? 0, 'PHP')
																									</span>
																							</div>
																					</div>
																			</td>

                                        <td class="text-right">
                                            <div class="d-inline-flex">
                                                <a href="{{ route('purchasePlannings.show', $purchasePlanning->id) }}"
                                                    class="btn btn-sm btn-clean btn-icon" data-toggle="tooltip" title='Employee Details'>
                                                    <i class="la la-eye"></i>
                                                </a>
                                                <a href="{{ route('purchasePlannings.edit', $purchasePlanning->id) }}"
                                                    class="btn btn-sm btn-clean btn-icon" data-toggle="tooltip" title="Edit Employee">
                                                    <i class="la la-edit"></i>
                                                </a>
    
                                                <form class="d-inline" action="{{ route('purchasePlannings.destroy', $purchasePlanning->id)}}"
                                                    method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-clean btn-icon" type="submit" data-toggle="tooltip" title='Delete Employee'>
                                                        <i class="la la-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <!--end: Datatable-->
                    @endif

                    @if(method_exists($purchasePlannings, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $purchasePlannings->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>