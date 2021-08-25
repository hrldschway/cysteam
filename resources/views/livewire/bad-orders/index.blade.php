<div>
  <div class="card card-custom mb-10">
      <div class="card-header flex-wrap">
          <div class="card-title">
              <h3 class="card-label">
                  Bad Orders
              </h3>
          </div>
          <div class="card-toolbar">
              <!--begin::Button-->
              <a href="{{ route('badOrders.create') }}" class="btn btn-primary">
                  <i class="icon-xl la la-plus" text-success mr-5></i>Create Bad Order
              </a>
              <!--end::Button-->
          </div>
      </div>
      <div class="card-body">
          <div class="row justify-content-end">
              <div class="w-100">
                  <form action="" method="GET">
                      <div class="form-group">
                          <div class="input-group">
                              <input wire:model="search" type="text" class="form-control" name="search"
                                  value="{{ request()->get('search') }}" placeholder="Search for..."
                               />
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
                      @if ($badOrders->isNotEmpty())
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Customer</th>
                                    <th>Estimated Total Amount</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($badOrders as $badOrder)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">
                                                        {{ strToUpper(substr($badOrder->customer->name, 0, 3)) }}</div>
                                                </div>
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $badOrder->customer->name }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    @money($badOrder->total_amount ?? 0, 'PHP')
                                                </span>
                                            </div>
                                        </td>

                                        <td class="text-right">
                                            <div class="d-inline-flex">
                                                <a href="{{ route('badOrders.show', $badOrder->id) }}"
                                                    class="btn btn-sm btn-clean btn-icon" data-toggle="tooltip" title='Bad Order Details'>
                                                    <i class="la la-eye"></i>
                                                </a>
                                                <a href="{{ route('badOrders.edit', $badOrder->id) }}"
                                                    class="btn btn-sm btn-clean btn-icon" data-toggle="tooltip" title="Edit Bad Order">
                                                    <i class="la la-edit"></i>
                                                </a>

                                                <form class="d-inline" action="{{ route('badOrders.destroy', $badOrder->id)}}"
                                                    method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-clean btn-icon" type="submit" data-toggle="tooltip" title='Delete Bad Order'>
                                                        <i class="la la-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center">
                            {{ $badOrders->links() }}
                        </div>
                      @endif
                  </div>
              </div>
          </div>
      </div>
  </div>
</div>
