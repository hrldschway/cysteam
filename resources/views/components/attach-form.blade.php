<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3>Attach {{ $modelName }}</h3>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route($routeName, $routeParameters) }}">
                    @csrf

                    {{-- Items --}}
                    <div class="form-group row">
                        <label for="{{ strtolower($modelName) }}" class="col-md-3 col-form-label text-md-right">{{ $modelName }}:</label>

                        <div class="col-md-8">
                            <select name="{{ strtolower($modelName) }}" class="form-control @error(strtolower($modelName)) is-invalid @enderror" id="{{ strtolower($modelName) }}">
                                @foreach ($items as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>

                            @error(strtolower($modelName))
                                <span class="invalid-feedback ml-2" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    {{-- Items --}}

                    <div class="form-group row mb-0">
                        <div class="col-md-8 offset-md-3 d-flex justify-content-end">
                            <a href="{{ route(Str::plural(strtolower(class_basename($parentModel))) . '.show', $parentModel->id) }}" class="btn btn-primary mr-3">Cancel</a>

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
