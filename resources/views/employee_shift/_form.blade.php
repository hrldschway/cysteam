<div class="form-group row">
    <label for="title" class="col-md-4 col-form-label text-md-right">Title:</label>

    <div class="col-md-6">
        <input id="title" type="text" class="form-control @error('title') is-invalid @enderror" name="title" value="{{ old('title', $employeeShift->title ?? null) }}" placeholder="Title" required autofocus>

        @error('title')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="time_start" class="col-md-4 col-form-label text-md-right">Time Start:</label>

    <div class="col-md-6">
        <input id="time_start" class="form-control @error('time_start') is-invalid @enderror" name="time_start" value="{{ old('time_start', $employeeShift->time_start ?? null) }}" placeholder="time_start" required autofocus>

        @error('time_start')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div> 

<div class="form-group row">
    <label for="time_end" class="col-md-4 col-form-label text-md-right">Time End:</label>

    <div class="col-md-6">
        <input id="time_end" type="time" class="form-control @error('time_end') is-invalid @enderror" name="time_end" value="{{ old('time_end', $employeeShift->time_end ?? null) }}" placeholder="time_end" required autofocus>

        @error('time_end')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div> --}}

@push()
    <script>
        $("#kt_datepicker_8").flatpickr({
            enableTime: true,
            noCalendar: true,
            dateFormat: "H:i",
        });
    </script>
@endpush