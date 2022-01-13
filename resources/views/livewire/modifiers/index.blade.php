<div class="row">
  <div class="col-6">
    <div class="form-group">
      <div class="input-group">
        <input wire:model="search" type="text" class="form-control" placeholder="Search for..." />
        <div class="input-group-append">
          <button class="btn btn-secondary" type="submit">Search</button>
        </div>
      </div>
    </div>
  </div>
  <div class="col-6">
    <a href="{{ route('modifiers.create') }}" class="btn btn-primary float-right">
      <i class="icon-xl la la-plus" text-success mr-5></i> Create Modifier
    </a>

    <a href="{{ route('modifiers.attachItemByCategory') }}" class="btn btn-primary float-right mr-3">
      <i class="icon-xl la la-plus" text-success mr-5></i> Attach Modifier by Category
    </a>
  </div>

  <div class="col-12">
    <div class="card card-custom mb-10 mt-5">
      <div class="card-header flex-wrap">
        <div class="card-title">
          <h3 class="card-label">
            Modifier
          </h3>
        </div>
      </div>

      <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
          <div class="row">
            <div class="col-md-12">
              <!--begin: Datatable-->
              <table
                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                <thead>
                  <tr>
                    <th>Name</th>
                    <th></th>
                  </tr>
                </thead>

                <tbody>
                  @foreach($modifiers as $modifier)
                  <tr>
                    <td>
                      <div class="d-flex align-items-center">
                        <div class="symbol symbol-50 symbol-light-success">
                          <div class="symbol-label font-size-h5">
                            {{ strToUpper(substr($modifier->name, 0, 3)) }}
                          </div>
                        </div>
                        <div class="ml-3">
                          <span class="text-dark-75 line-height-sm d-block pb-2">
                            {{ $modifier->name }}
                          </span>
                        </div>
                      </div>
                    </td>
                    <td class="text-right">
                      <div class="dropdown dropdown-inline">
                        <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown"
                          aria-haspopup="true" aria-expanded="true">
                          <i class="ki ki-bold-more-ver"></i>
                        </a>

                        <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                          <ul class="navi navi-hover">
                            <li class="navi-item">
                              <a href="{{ route('modifiers.show', $modifier->id) }}" class="navi-link">
                                <span class="navi-icon"><i class="la la-eye"></i></span>
                                <span class="navi-text">View</span>
                              </a>
                            </li>

                            <li class="navi-item">
                              <a href="{{ route('modifiers.edit', $modifier->id) }}" class="navi-link">
                                <span class="navi-icon"><i class="la la-pencil"></i></span>
                                <span class="navi-text">Edit</span>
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
              <!--end: Datatable-->

              @if(method_exists($modifiers, 'links'))
              <div class="d-flex justify-content-center">
                {{ $modifiers->links() }}
              </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
