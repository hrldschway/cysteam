<div id="agencies">
    <div class="form-group row">
        <label class="col-md-3 col-form-label text-md-right">Agency:</label>

        <div class="col-md-7">
            <select name="agency_id" class="form-control" id="agency_id">
                @if(isset($agencies))
                    @forelse ($agencies as $agency)
                        <option value="{{ $agency->id }}" {{ (isset($agencyProject) && $agencyProject->agency_id == $agency->id ? 'selected' : null) }}>
                            {{ $agency->name }}
                        </option>
                    @empty
                        <option value="0" disabled selected>No agency found.</option>
                    @endforelse
                @else
                    <option value="0" disabled selected>No agency found.</option>
                @endif
            </select>
            
            @error('agency_id')
                <span class="invalid-feedback ml-4" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
        <a href="{{ route('agencies.create', ['from' => route('agencyProjects.create')]) }}" class="btn-sm btn-light font-weight-bolder">
            <i class="icon-xl la la-plus"></i>
        </a>
    </div>
</div>