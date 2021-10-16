<div class="row col-xl-12">
  <div class="card">
    <div class="p-5">
      <h4>Create Announcement</h4>
    </div>

    <div class="px-10 pb-5">
      <form class="form-app-create" method="POST" action="{{ route('announcements.store') }}">
        @csrf
        @include('announcement._form')

        <div class="form-group row mb-0">
          <div class="col-md-12 d-flex justify-content-end">
            <button type="submit" class="btn btn-primary btn-app-create">
              Create
            </button>
          </div>
        </div>

      </form>
    </div>
  </div>
</div>
