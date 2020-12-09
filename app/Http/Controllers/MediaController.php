<?php

namespace App\Http\Controllers;

use App\Models\Media;
use Illuminate\Http\Request;
use Optix\Media\MediaUploader;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;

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
        $end = Str::of($route)->substr(-3);

        if ($end == 'ves') {
            $modelName = Str::replaceLast('ves', 've', $route);
        } else {
            $modelName = Str::singular(ucwords($route));
        }

        $model = ("App\Models\\{$modelName}")::find($id);

        return view('document.show', compact('route', 'id', 'model'));
    }

    /**
     * Show the form for attaching media to a model.
     *
     * @param  string $route
     * @param  integer $id
     * @return \Illuminate\Http\Response
     */
    public function attachDocumentForm($route, $id)
    {
        return view('document.attach', compact('route', 'id'));
    }

    /**
     * Store the attached media to the database.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  string $route
     * @param  integer $id
     * @return \Illuminate\Http\Response
     */
    public function attachDocumentStore(Request $request, $route, $id)
    {
        $file = $request->file('image');

        $media = MediaUploader::fromFile($file)->upload();

        $end = Str::of($route)->substr(-3);

        if ($end == 'ves') {
            $modelName = Str::replaceLast('ves', 've', $route);
        } else {
            $modelName = Str::singular(ucwords($route));
        }

        $model = ("App\Models\\{$modelName}")::find($id);

        $model->attachMedia($media, 'images');

        $model->attachMedia($media, 'thumbnails');

        return redirect()->route('medias.show', compact('route', 'id'))->withStatus("Document was attached to {$modelName}!");
    }

    /**
     * Undocumented function
     *
     * @param  string $route
     * @param  integer $id
     * @param  string $document
     * @return \Illuminate\Http\Response
     */
    public function detachDocument($route, $id, $document)
    {
        $end = Str::of($route)->substr(-3);

        if ($end == 'ves') {
            $modelName = Str::replaceLast('ves', 've', $route);
        } else {
            $modelName = Str::singular(ucwords($route));
        }

        $model = ("App\Models\\{$modelName}")::find($id);

        $model->detachMedia($document);

        return redirect()->route('medias.show', compact('route', 'id'))->withStatus("Document was detached to {$modelName}!");
    }
}
