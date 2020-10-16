<?php

namespace App\Traits;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

trait Documentable
{
    public function upload(Request $request, $route, $id)
    {
        $modelName = Str::singular(ucwords($route));

        // Instantiate the selected model with the validated data.
        $model = ("App\Models\\" . $modelName)::find($id);

        // Check if image is not empty and convert the input image file to base64 data url.
        if ($request->hasFile('image')) {
            $image = $request->file('image');

            $imageName = "{$modelName}-" . $model->id . '-image-' . ($model->documents->count() + 1) . '.' . $image->guessExtension();

            $savedImage = $image->storeAs("images/{$route}", $imageName);

            $file = new Document([
                'user_id' => $request->user()->id,
                'name' => $imageName,
                'type' => $image->getClientMimeType(),
                'location' => $savedImage,
            ]);

            $model->documents()->save($file);
        }
    }
}