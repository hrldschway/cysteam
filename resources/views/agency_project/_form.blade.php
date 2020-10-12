{{-- Agency --}}
<div class="form-group row">
    <label for="agency_id" class="col-md-3 col-form-label text-md-right">Agency:</label>

    <div class="col-md-7">
        <select name="agency_id" class="form-control" id="agency_id">
            @foreach ($agencies as $agency)
            <option value="{{ $agency->id }}"
                {{ (isset($agencyProject) && $agencyProject->agency_id == $agency->id ? 'selected' : null) }}>
                {{ ucwords($agency->name) }}</option>
            @endforeach
        </select>
    </div>
    <a href="{{ route('agencies.create') }}" class="btn btn-light font-weight-bolder">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>
{{-- Agency --}}

{{-- Name --}}
<div class="form-group row">
    <label for="name" class="col-md-3 col-form-label text-md-right">Name:</label>

    <div class="col-md-7">
        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name"
            value="{{ old('name', $agencyProject->name ?? null) }}" placeholder="Name" required autofocus>
    </div>
</div>
{{-- Name --}}

{{-- Contact Person --}}
<div class="form-group row">
    <label for="contact_person" class="col-md-3 col-form-label text-md-right">Contact Person:</label>

    <div class="col-md-7">
        <input id="contact_person" type="text" class="form-control @error('contact_person') is-invalid @enderror"
            name="contact_person" value="{{ old('contact_person', $agencyProject->contact_person ?? null) }}"
            placeholder="Contact Person" required autofocus>
    </div>
</div>
{{-- Contact Person --}}

{{-- Contact Number --}}
<div class="form-group row">
    <label for="contact_number" class="col-md-3 col-form-label text-md-right">Contact Number:</label>

    <div class="col-md-7">
        <input id="contact_number" type="text" class="form-control @error('contact_number') is-invalid @enderror"
            name="contact_number" value="{{ old('contact_number', $agencyProject->contact_number ?? null) }}"
            placeholder="Contact Number" required autofocus>
    </div>
</div>
{{-- Contact Number --}}

{{-- Estimated Budget --}}
<div class="form-group row">
    <label for="estimated_budget" class="col-md-3 col-form-label text-md-right">Estimated Budget:</label>

    <div class="col-md-7">
        <input id="estimated_budget" type="text" class="form-control @error('estimated_budget') is-invalid @enderror"
            name="estimated_budget" value="{{ old('estimated_budget', $agencyProject->estimated_budget ?? null) }}"
            placeholder="Estimated Budget" required autofocus>
    </div>
</div>
{{-- Estimated Budget --}}

{{-- Mode Of Payment --}}
<div class="form-group row">
    <label for="mode_of_payment" class="col-md-3 col-form-label text-md-right">Mode Of Payment:</label>

    <div class="col-md-7">
        <select name="mode_of_payment" class="form-control" id="mode_of_payment">
            @foreach ($modeOfPayments as $mode)
            <option value="{{ $mode }}"
                {{ (isset($agencyProject) && $agencyProject->mode_of_payment == $mode ? 'selected' : null) }}>
                {{ ucwords($mode) }}</option>
            @endforeach
        </select>
    </div>
</div>
{{-- Mode Of Payment --}}

{{-- Project Activity --}}
<div class="form-group row">
    <label for="project_activity" class="col-md-3 col-form-label text-md-right">Project Activity:</label>

    <div class="col-md-7">
        <textarea id="project_activity" placeholder="Enter project activity." class="form-control @error('project_activity') is-invalid @enderror" rows="3" name="project_activity" required>{{ old('project_activity', $agencyProject->project_activity ?? null) }}</textarea>

        @error('project_activity')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Project Activity --}}

{{-- Project State --}}
<div class="form-group row">
    <label for="state" class="col-md-3 col-form-label text-md-right">Project State:</label>

    <div class="col-md-7">
        <select name="state" class="form-control" id="state">
            @foreach ($projectStates as $projectState)
            <option value="{{ $projectState }}"
                {{ isset($agencyProject) && $agencyProject->state == $projectState ? 'selected' : null }}>
                {{ ucwords($projectState) }}</option>
            @endforeach
        </select>
    </div>
</div>
{{-- Project State --}}

{{-- Due Date --}}
<div class="form-group row">
    <label for="due_date" class="col-md-3 col-form-label text-md-right">Due Date:</label>

    <div class="col-md-7">
        <input id="due_date" type="date" class="form-control @error('due_date') is-invalid @enderror" name="due_date"
            value="{{ old('due_date', $agencyProject->due_date ?? date('Y-m-d')) }}" placeholder="Due Date" required
            autofocus>
    </div>
</div>
{{-- Due Date --}}
