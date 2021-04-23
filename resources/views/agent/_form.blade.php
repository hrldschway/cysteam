<div class="form-group row">
    <label for="trucking_id" class="col-md-4 col-form-label text-md-right">Trucking:</label>
    <label for="trucking_id" class="col-md-6 col-form-label pr-7">{{ $trucking->name }}</label>
    <input type="hidden" name="trucking_id" value="{{ $trucking->id }}">
</div>

<div class="form-group row">
    <label for="user_id" class="col-md-4 col-form-label text-md-right">Agent:</label>
    <div class="col-md-6">
        <select name="user_id" class="form-control searchable-select @error('user_id') is-invalid @enderror" data-placeholder="Select a customer.">
            @foreach($users as $user)
                <option value="{{ $user->id }}" 
                    @if((request('userId') && request('userId') == $user->id))
                        selected="selected"
                    @endif>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>

        @error('user_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="job_description" class="col-md-4 col-form-label text-md-right">Job Description:</label>
    <div class="col-md-6">
        <select name="job_description" class="form-control searchable-select @error('job_description') is-invalid @enderror" data-placeholder="Select a job description.">
            @foreach($jobDescriptions as $jobDescription)
                <option value="{{ $jobDescription }}">
                    {{ $jobDescription }}
                </option>
            @endforeach
        </select>

        @error('job_description')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>