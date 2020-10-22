<?php

namespace App\Http\Controllers;

use App\Models\Media;
use Illuminate\Http\Request;
use Optix\Media\MediaUploader;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Media  $media
     * @return \Illuminate\Http\Response
     */
    public function show($route, $id)
    {
        $modelName = Str::singular($route);
        $model = ("App\Models\\{$modelName}")::find($id);
        $images = $model->medias()->get();

        return view('document.show', compact('route', 'id', 'images', 'model'));
    }

    public function attachDocumentForm($route, $id)
    {
        // dd($id);
        return view('document.attach', compact('route', 'id'));
    }

    public function attachDocumentStore(Request $request, $route, $id)
    {
        $file = $request->file('image');
        
        // Default usage
        $media = MediaUploader::fromFile($file)->upload();

        $modelName = Str::singular(ucwords($route));
        $model = ("App\Models\\{$modelName}")::find($id);
        // To the default group
        $model->attachMedia($media);

        return redirect()->route('medias.show', compact('route', 'id'))->withStatus("Document was attached to {$modelName}!");
    }

    public function detachDocument($route, $id, $document)
    {
        $modelName = Str::singular(ucwords($route));
        $model = ("App\Models\\{$modelName}")::find($id);

        $model->detachMedia($document);
        
        return redirect()->route('medias.show', compact('route', 'id'))->withStatus("Document was detached to {$modelName}!");
    }
}
