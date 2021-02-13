<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3>Attach {{ preg_replace('/(?<!\ )[A-Z]/', ' $0', $modelName) }}</h3>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route($routeName, $routeParameters) }}">
                    @csrf

                    {{-- Items --}}
                    <div class="form-group row">
                        <label for="{{ strtolower(preg_replace('/(?<!\ )[A-Z]/', '_$0', lcfirst($modelName))) }}" class="col-md-2 col-form-label text-md-right">{{ preg_replace('/(?<!\ )[A-Z]/', ' $0', $modelName) }}:</label>

                        <div class="col-md-8">
                            <select id="items" name="{{ strtolower(preg_replace('/(?<!\ )[A-Z]/', '_$0', lcfirst($modelName))) }}" class="form-control @error(strtolower(preg_replace('/(?<!\ )[A-Z]/', '_$0', lcfirst($modelName)))) is-invalid @enderror" id="{{ strtolower(preg_replace('/(?<!\ )[A-Z]/', '_$0', lcfirst($modelName))) }}">
                                @foreach ($items as $item)
                                    <option value="{{ $item->id }}" @if(session()->get('active') == $item->id) {{ 'selected' }} @endif>{{ $item->name }}</option>
                                @endforeach
                            </select>

                            @error(strtolower(preg_replace('/(?<!\ )[A-Z]/', '_$0', lcfirst($modelName))))
                                <span class="invalid-feedback ml-2" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        @if(Route::has(Str::plural(Str::lower($modelName)) . '.create'))
                            <a href="{{ route(Str::plural(Str::lower($modelName)) . '.create', [Session::flash('from', request()->route()->getName()), Session::flash('parentModelId', $parentModel->id)]) }}" class="btn-sm btn-light font-weight-bolder">
                                <i class="icon-xl la la-plus"></i>
                            </a>
                        @endif
                    </div>
                    {{-- Items --}}

                    <div class="form-group row mb-0">
                        <div class="col-md-8 offset-md-2 d-flex justify-content-end">
                            <a href="{{ route(Str::plural(lcfirst(class_basename($parentModel))) . '.show', $parentModel->id) }}" class="btn btn-primary mr-3">Cancel</a>

                            @if($attachMode != 'single')
                                <button name="submit" type="submit" class="btn btn-primary mr-3" value="Add Another">Add Another</button>
                            @endif

                            <button name="submit" type="submit" class="btn btn-primary" value="Add">Add</button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#items').select2({
                placeholder: 'Select an item.',
                width: 'resolve',
                allowClear: true,
                dropdownAutoWidth: true,
            });
        });
    </script>
@endpush