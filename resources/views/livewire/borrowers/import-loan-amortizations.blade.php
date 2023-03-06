<div class="row">
    <div class="col-12">
        <div class="card card-custom mb-10">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Upload File
                    </h3>
                </div>
            </div>

            <div class="card-body">

                <div class="d-flex justify-content-center">
                    @if ($isImporting && !$isImportFinished)
                        <div wire:poll.1000="updateImportProgress">
                            <span class="label label-primary label-inline font-weight-bold text-center mb-4">
                                Importing... please wait.
                            </span>
                        </div>
                    @endif

                    @if ($isImportFinished)
                        <span class="label label-success label-inline font-weight-bold text-center mb-4">
                            Finished importing.
                        </span>
                    @endif

                    @foreach ($errors->all() as $error)
                        <div class="text-center">
                            <div class="alert alert-danger" role="alert">
                                {{ $error }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="form-group row">
                    <label for="file" class="col-md-4 col-form-label text-md-right">
                        Upload File:
                    </label>

                    <div class="col-md-6">
                        <input wire:model="importFile" type="file"
                            class="form-control-file @error('file') is-invalid @enderror" name="file"
                            placeholder="Import file." required>

                        @error('importFile')
                            <span class="text-danger mr-2" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <div class="form-group row mb-0">
                    <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                        <button wire:click="submitLoanAmortizationFile"
                            @if ($isImporting) disabled @endif type="submit"
                            class="btn btn-primary btn-app-create">
                            Import
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
