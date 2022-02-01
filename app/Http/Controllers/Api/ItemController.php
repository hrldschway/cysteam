<?php

namespace App\Http\Controllers\Api;

use App\Models\Item;
use App\Http\Controllers\Controller;
use App\Http\Resources\ItemMediaCollection;
use App\Http\Resources\ItemMediaResource;
use App\Http\Resources\ItemResource;
use App\Models\ItemMedia;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ItemController extends Controller
{
    /**
     * Display a listing of the items.
     *
     * @param  Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // return response()->json(new ItemResourceCollection(Item::searchItems($request->searchItem)->orderByDesc('created_at')->get()));
    }

    public function show(Item $item)
    {
        return new ItemResource($item);
    }

    /**
     * Upload item image.
     *
     * @param Request $request
     * @param Item $item
     * @return void
     */
    public function uploadMedia(Request $request, Item $item)
    {
        $mediaData = json_decode($request->data, true);

        $request->merge(['data' => [
            'document_id' => Arr::get($mediaData, '0.document_id', Arr::get($mediaData, 'document_id', null)),
            'media' => Arr::get($mediaData, '0.media', Arr::get($mediaData, 'media', null)),
            'media_thumbnail' => Arr::get($mediaData, '0.media_thumbnail', Arr::get($mediaData, 'media_thumbnail', null)),
            'isCover' => Arr::get($mediaData, '0.isCover', Arr::get($mediaData, 'isCover', null)),
        ]]);

        $validator = Validator::make($request->all(), [
            'data.media' => ['required', 'image64:jpeg,jpg,png'],
            'data.media_thumbnail' => ['required', 'image64:jpeg,jpg,png'],
            'data.isCover' => ['required', 'boolean'],
        ]);

        if ($validator->fails()) {
            throw new HttpResponseException(response()->json($validator->errors(), 422));
        }

        $itemMedia = new ItemMedia($request->data);
        $itemMedia->item_id = $item->id;
        $itemMedia->is_cover = Arr::get($mediaData, '0.isCover', Arr::get($mediaData, 'isCover', null));
        $itemMedia->save();

        if ($itemMedia) {
            return response()->json([
                "status" => "success",
                "message" => "Image was successfully uploaded.",
                "media" => new ItemMediaResource($itemMedia),
            ]);
        }

        return response()->json(["status" => "error", "message" => "Image was not uploaded."]);
    }
}
