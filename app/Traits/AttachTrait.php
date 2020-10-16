<?php

namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Validator;

trait AttachTrait
{

    /**
     * Attach the related model to the current model.
     *
     * @param Request $request
     * @param App\Models\{ModelName} $currentModel
     * @param string $relatedModelName
     * @return void
     */
    public function attach(Request $request, $currentModel, $relatedModelName = '', $attachMode = 'single')
    {
        $relationship = lcfirst(Str::plural($relatedModelName));

        $relatedModelName = strtolower(preg_replace('/(?<!\ )[A-Z]/', '_$0', lcfirst($relatedModelName)));

        $validatedData = Validator::make($request->all(), [
            $relatedModelName => [
                'bail',
                'required',
                'exists:' . strtolower(Str::plural(preg_replace('/(?<!\ )[A-Z]/', '_$0', $relationship))) . ',id',
                ($request->isMethod('post')) ? function ($attribute, $value, $fail) use ($currentModel, $relationship) {
                    if ($currentModel->$relationship->contains($value)) {
                        $fail(ucfirst(str_replace('_', ' ', $attribute)) . ' is already attached. Select another.');
                    }
                } : null,
            ],
        ])->validate();

        if ($attachMode == 'single') {
            $currentModel->$relationship()->sync($validatedData["{$relatedModelName}"]);
        } elseif ($attachMode == 'multiple') {
            $currentModel->$relationship()->attach($validatedData["{$relatedModelName}"]);
        }
    }

    public function detach($currentModel, $relatedModel)
    {
        $relationship = lcfirst(Str::plural(class_basename($relatedModel)));

        $currentModel->$relationship()->detach($relatedModel);
    }
}
