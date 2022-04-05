@extends('layouts.admin')

@section('title', 'Show Claim')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('claims.index') }}" class="text-primary">Claim</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Claim Details</a>
    </li>
@endsection

@section('content')
  <div class="card-toolbar d-flex justify-content-end w-100 mb-3">
    @if (!$claim->is_submitted && $claim->amount > 0)
        <a href="{{ route('claims.submit', $claim->id) }}" class="btn btn-primary btn-submit-claim">
            <i class="icon-xl la la-send" text-success mr-5></i> Submit
        </a>
    @elseif ($claim->is_submitted && $claim->amount > 0)
        <button class="btn btn-light" disabled>
            Submitted
        </button>
    @endif
  </div>

  <div class="card card-custom mb-10">
      <div class="card-header flex-wrap">
          <div class="card-title">
              <h3 class="card-label">
                  Claim Details
              </h3>
          </div>
          <div class="card-toolbar">
              @if (!$claim->is_submitted)
                  <a href="{{ route('claims.edit', $claim->id) }}" class="btn btn-primary font-weight-bolder m-2">
                      <i class="icon-xl la la-pencil" text-success mr-5></i>
                  </a>

                  <form class="d-inline" action="{{ route('claims.destroy', $claim->id)}}" method="post">
                      @csrf
                      @method('DELETE')
                      <button class="btn btn-danger font-weight-bolder m-2 btn-delete-claim"
                          type="submit">
                          <i class="icon-xl la la-trash"></i>
                      </button>
                  </form>
              @endif
          </div>
      </div>
      <div class="card-body">
          <div class="dataTables_wrapper dt-bootstrap4 no-footer">
              <div class="row">
                  <div class="col-sm-12">
                      <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                          <tbody>
                              <tr>
                                  <td style="width: 25%;">
                                      <span class="text-muted">Partner</span>
                                  </td>
                                  <td>
                                      <a href="
                                          @if ($claim->partner_type == App\Models\Supplier::class)
                                              {{ route('suppliers.show', $claim->partner_id) }}
                                          @else
                                              {{ route('customers.show', $claim->partner_id) }}
                                          @endif">
                                          {{ $claim->partner->name }}
                                      </a>
                                  </td>
                              </tr>

                              <tr>
                                  <td style="width: 25%;">
                                      <span class="text-muted">Partner Type</span>
                                  </td>
                                  <td>
                                      @if ($claim->partner_type == App\Models\Supplier::class)
                                          Supplier
                                      @else
                                          Customer
                                      @endif
                                  </td>
                              </tr>

                              <tr>
                                  <td style="width: 25%;">
                                      <span class="text-muted">Amount</span>
                                  </td>
                                  <td>
                                      {{ $claim->amount }}
                                  </td>
                              </tr>

                              <tr>
                                  <td style="width: 25%;">
                                      <span class="text-muted">Claim Type</span>
                                  </td>
                                  <td>
                                      <a href="{{ route('claimTypes.show', $claim->claimType->id) }}">
                                          {{ $claim->claimType->title }}
                                      </a>
                                  </td>
                              </tr>
                          </tbody>
                      </table>
                  </div>
              </div>
          </div>
      </div>
  </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function(e) {
            $('.btn-delete-claim').on('click', function(e) {
                var form =  $(this).closest("form");
                e.preventDefault();
                Swal.fire({
                    title: "Are you sure?",
                    text: "Delete Claim!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                    cancelButtonText: "Cancel",
                    reverseButtons: true
                }).then(function(result) {
                    if (result.value) {
                        form.submit();
                    }
                });
            });
        });
    </script>

<script>
    $(document).ready(function(e) {
        $('.btn-submit-claim').on('click', function(e) {
            e.preventDefault();
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to edit and delete this after it's submitted.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes",
                cancelButtonText: "Cancel",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    location.href = $('.btn-submit-claim').attr('href');
                }
            });
        });
    });
</script>
@endpush
