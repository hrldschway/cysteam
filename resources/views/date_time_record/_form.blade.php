<input type="hidden" name="payslip_id" value="{{ $payslip->id }}">
<div class="form-group row">
    <label for="start_at" class="col-md-4 col-form-label text-md-right">Datetime Start:</label>

    <div class="col-md-6">
        <div class="input-group date" id="datetimepicker" data-target-input="nearest">
            <input name="start_at" type="text" class="form-control datetimepicker-input @error('start_at') is-invalid @enderror" placeholder="Select date &amp; time" data-toggle="datetimepicker" data-target="#datetimepicker" 
            @isset($dateTimeRecord)
                @if ($dateTimeRecord->start_at)
                    value="{{ old('start_at', date('m/d/Y h:i A', strtotime($dateTimeRecord->start_at))) }}"
                @endif
            @endisset
            >
            <div class="input-group-append" data-target="#datetimepicker" data-toggle="datetimepicker">
                <span class="input-group-text">
                    <i class="ki ki-calendar"></i>
                </span>
            </div>

            @error('start_at')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>

<div class="form-group row">
    <label for="end_at" class="col-md-4 col-form-label text-md-right">Datetime End:</label>

    <div class="col-md-6">
        <div class="input-group date" id="datetimepicker_1" data-target-input="nearest">
            <input name="end_at" type="text" class="form-control datetimepicker-input @error('end_at') is-invalid @enderror" placeholder="Select date &amp; time" data-toggle="datetimepicker" data-target="#datetimepicker_1" 
            @isset($dateTimerecord)
                @if ($dateTimerecord->end_at)
                    value="{{ old('end_at', date('m/d/Y h:i A', strtotime($dateTimerecord->end_at))) }}"
                @endif
            @endisset
            >
            <div class="input-group-append" data-target="#datetimepicker_1" data-toggle="datetimepicker">
                <span class="input-group-text">
                    <i class="ki ki-calendar"></i>
                </span>
            </div>

            @error('end_at')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>

<div class="form-group row">
    <label for="remarks" class="col-md-4 col-form-label text-md-right">Remarks:</label>

    <div class="col-md-6">
        <textarea id="remarks" placeholder="Enter remarks." class="form-control @error('remarks') is-invalid @enderror" rows="3" name="remarks">{{ old('remarks', $dateTimeRecord->remarks ?? null) }}</textarea>

        @error('remarks')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>


@push('scripts')
    <script>
        $('#datetimepicker').datetimepicker();
        $('#datetimepicker_1').datetimepicker();
    </script>
@endpush