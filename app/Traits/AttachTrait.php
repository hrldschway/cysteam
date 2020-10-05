<?php

namespace App\Traits;

use App\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

trait AttachTrait {

    /**
     * Attach the related model to the current model.
     *
     * @param Request $request
     * @param App\Models\{ModelName} $currentModel
     * @param string $relatedModelName
     * @return void
     */
    public function attach(Request $request, $currentModel, $relatedModelName = '', $attachNumber = 'single')
    {

        $validatedData = $request->validate([
            $relatedModelName => [
                'bail',
                'required',
                'exists:' . Str::plural($relatedModelName) .',id'
            ]
        ]);

        if($attachNumber == 'single') {
            $currentModel->{Str::plural($relatedModelName)}()->sync($validatedData["{$relatedModelName}"]);
        } elseif($attachNumber == 'multiple') {
            $currentModel->{Str::plural($relatedModelName)}()->attach($validatedData["{$relatedModelName}"]);
        }
    }
}
