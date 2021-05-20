{{-- Requested At --}}
<div class="form-group row">
    <label class="col-md-4 col-form-label text-md-right">Requested Date:</label>
    <div class="col-md-6">
        <div class="input-group date">
            <input type="text" class="form-control datepicker-requested-at" name="requested_at" value="{{ old('requested_at', isset($endingInventory) ? date('m/d/Y', strtotime($endingInventory->requested_at)) : date('m/d/Y')) }}" readonly placeholder="Select date"/>
            <div class="input-group-append">
                <span class="input-group-text">
                    <i class="la la-calendar-check-o"></i>
                </span>
            </div>
            
            @error('requested_at')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
        <small class="form-text text-muted d-block font-italic">The date range of ending inventory to be generate from the last ending inventory date to the requested date..</small>
    </div>
</div>
{{-- Requested At --}}

{{-- Description --}}
<div class="form-group row">
    <label for="description" class="col-md-4 col-form-label text-md-right">Description:</label>

    <div class="col-md-6">
        <textarea id="description" placeholder="Enter description." class="form-control @error('description') is-invalid @enderror" rows="3" name="description">{{ old('description', $endingInventory->description ?? null) }}</textarea>

        @error('description')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Description --}}

@push('scripts')
    <script>
         var arrows;
         arrows = {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        }
        $(function(){
            $('.datepicker-requested-at').datepicker({
                todayHighlight: true,
                orientation: "bottom left",
                templates: arrows
            });
        })
    </script>
@endpush