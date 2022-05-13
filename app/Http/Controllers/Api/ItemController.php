<?php

namespace App\Http\Controllers\Api;

use App\Enums\CostingMethod;
use App\Enums\ItemType;
use App\Models\Item;
use App\Http\Controllers\Controller;
use App\Http\Resources\ItemCollection;
use App\Http\Resources\ItemMediaCollection;
use App\Http\Resources\ItemMediaResource;
use App\Http\Resources\ItemResource;
use App\Http\Resources\ItemResourceCollection;
use App\Models\ItemMedia;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ItemController extends Controller
{
    protected function itemValidator(Request $request)
    {
        $item = Item::find($request->item);
        return Validator::make($request->all(), [
            'brand_id' => ['nullable', 'exists:brands,id'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'section_id' => ['nullable', 'exists:sections,id'],
            'name' => ['required', 'unique:items,name,' . object_get($item, 'id', null)],
            'item_code' => ['nullable'],
            'box_code' => ['nullable'],
            'package_code' => ['nullable'],
            'generic_name' => ['nullable'],
            'effects' => ['nullable'],
            'price' => ['bail', 'required', 'numeric', 'gt:0'],
            'costing_method' => ['required', new EnumValue(CostingMethod::class)],
            'is_prescribed' => ['nullable'],
            'reorder_point' => ['nullable'],
            'unit_of_measurement' => ['nullable'],
            'duration_before_expiration' => ['nullable'],
            'description' => ['nullable'],
            'is_available' => ['nullable'],
            'item_type' => ['nullable', new EnumValue(ItemType::class)]
        ], [
            'name.required' => 'Provide a name.',
            'name.unique' => 'The name is already in use. Provide another.',
            'price.required' => 'Provide a price.',
            'price.gt' => 'Provide a valid price amount.',
            'costing_method.required' => 'Provide a costing method.',
        ]);
    }

    public function index(Request $request)
    {
        $items = Item::query();
        if ($request->search) {
            $items = $items->where('name', 'LIKE', '%' . $request->search . '%')
                ->orWhereHas('brand', function ($query) use ($request) {
                    $query->where('name', 'LIKE', '%' . $request->search . '%');
                });
        }
        $items = $items->orderBy('name')->paginate();

        return response()->json([
            'results' => new ItemCollection($items)
        ]);
    }

    public function store(Request $request)
    {
        $validator = $this->itemValidator($request);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $item = new Item($validator->validated());
        $item->save();

        return response()->json(['status' => 'The item has been created.']);
    }

    public function update(Request $request)
    {
        $item = Item::find($request->item);
        if ($item) {
            $validator = $this->itemValidator($request);

            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }

            $item->fill($validator->validated());
            $item->save();

            return response()->json(['status' => 'The item has been updated.']);
        } else {
            return response()->json(['error' => 'The item doesn\'t exist or has already been deleted.']);
        }
    }

    public function show(Request $request)
    {
        $item = Item::find($request->item);
        if ($item) {
            return response()->json(['result' => new ItemResource($item)]);
        } else {
            return response()->json(['error' => 'The item doesn\'t exist.']);
        }
    }

    public function destroy(Request $request)
    {
        $item = Item::find($request->item);
        if ($item) {
            if ($item->inventories()->exists()) {
                return response()->json(['error' => 'Cannot delete item because it has inventories.']);
            }
            $item->delete();
            return response()->json(['status' => 'The item has been deleted.']);
        } else {
            return response()->json(['error' => 'The item doesn\'t exist.']);
        }
    }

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
