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
    public function uploadImage(Request $request, Item $item)
    {
        if (!$item) {
            return response()->json([
                "status" => "error",
                "message" => "Item does not exist.",
            ]);
        }
        
        if (!base64_decode($request->data['media'])) {
            return response()->json([
                "status" => "error",
            ]);
        }

        $validator = Validator::make($request->all(), [
            'data.media' => ['required', 'base64file'],
            'data.isCover' => ['required', 'boolean'],
        ]);

        if ($validator->fails()) {
            throw new HttpResponseException(response()->json($validator->errors(), 422));
        }
        
        $itemMedia = new ItemMedia();
        $itemMedia->item_id = $item->id;
        $itemMedia->media = $validator->validated()['data']['media'];
        $itemMedia->is_cover = $validator->validated()['data']['isCover'];
        $itemMedia->save();

        if ($itemMedia) {
            return response()->json([
                "status" => "success",
                "message" => "Image was successfully uploaded.",
                "itemMedia" => new ItemMediaResource($itemMedia),
            ]);
        }

        return response()->json([
            "status" => "error",
            "message" => "Image was not uploaded."
        ]);
    }
}
