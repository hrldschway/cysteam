<?php

namespace App\Http\Controllers\Api;

use App\Enums\CostingMethod;
use App\Enums\ItemType;
use App\Models\Item;
use App\Http\Controllers\Controller;
use App\Http\Resources\BrandResource;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\GeneralInventoryCollection;
use App\Http\Resources\ItemBasicCollection;
use App\Http\Resources\ItemCollection;
use App\Http\Resources\ItemMediaResource;
use App\Http\Resources\ItemResource;
use App\Http\Resources\ItemVariantCollection;
use App\Http\Resources\ModifierCollection;
use App\Http\Resources\SectionResource;
use App\Models\GeneralInventory;
use App\Models\ItemCounterpart;
use App\Models\ItemMedia;
use App\Models\ItemVariant;
use App\Models\PopularItem;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * @group Items
 * 
 * API routes to manage items.
 */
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
            'uom_quantity' => ['nullable'],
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

    /**
     * Item List
     * 
     * Get the list of items from the database.
     * 
     * @queryParam search string Filter the items by name. No-example
     * @queryParam page int Go to specific page. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"results":{"data":[{"id":332,"brand":"CHOCOVRON GLOBAL CORP.","section":"",
     * "category":"Chocovron","name":"BITESIZE CLASSIC 60G 1 x 24 x 20","item_code":"","box_code":"1480650169127-2",
     * "package_code":"480650169127-5","price":44,"costing_method":"FIFO","reorder_point":0,"item_type":"Goods","description":""}],
     * "current_page":1,"total":1,"from":1,"to":15,"per_page":15,"last_page":1,"path":"http://127.0.0.1:8000/api/items",
     * "first_page_url":"http://127.0.0.1:8000/api/items?page=1","last_page_url":"http://127.0.0.1:8000/api/items?page=1",
     * "next_page_url":"http://127.0.0.1:8000/api/items?page=1","prev_page_url":null}}
     */
    public function index(Request $request)
    {
        try {
            $items = PopularItem::query();
            if ($request->search) {
                $items = $items->whereHas('item', function ($query) use ($request) {
                    $query->where('name', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('item_code', 'LIKE', '%' . $request->search . '%')
                        ->orWhereHas('brand', function ($query) use ($request) {
                            $query->where('name', 'LIKE', '%' . $request->search . '%');
                        });
                });
            }
            $items = $items->orderByDesc('last_day_sold_quantity')->paginate();

            return response()->json(['results' => new ItemCollection($items)]);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Item Basic List
     * 
     * Get the list of items with their id and name from the database.
     * 
     * @queryParam search string Filter the items by name. No-example
     * @queryParam item_type string Filter the item by type. Example: Goods
     * @queryParam page int Go to specific page. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"data":[{"id":24,"name":"Car Rental"},{"id":15,"name":"Crema de Fruta"},
     * {"id":14,"name":"Driver"},{"id":13,"name":"Dump Truck"},{"id":20,"name":"Glassy Room"},{"id":12,"name":"Lasagna"},
     * {"id":8,"name":"Latte"},{"id":31,"name":"M&M's Milk Chocolate Candies"},{"id":28,"name":"Name"},{"id":21,"name":
     * "Outdoor Hotel Bed"},{"id":11,"name":"Pizza"},{"id":30,"name":"qwer123"},{"id":17,"name":"Romantic Room"},{"id":22,
     * "name":"Spa"},{"id":32,"name":"Test 101"}],"current_page":1,"total":28,"from":1,"to":15,"per_page":15,"last_page":2,
     * "path":"http:\/\/127.0.0.1:8000\/api\/items-basic","first_page_url":"http:\/\/127.0.0.1:8000\/api\/items-basic?page=1",
     * "last_page_url":"http:\/\/127.0.0.1:8000\/api\/items-basic?page=2","next_page_url":"http:\/\/127.0.0.1:8000\/api\/items-basic?page=2","prev_page_url":null}
     */
    public function getItems(Request $request)
    {
        try {
            $items = Item::select('id', 'name');
            if (in_array($request->item_type, ItemType::getValues())) {
                $items = $items->where('item_type', $request->item_type);
            }
            if ($request->search) {
                $items = $items->where('name', 'LIKE', '%' . $request->search . '%')
                    ->orWhereHas('brand', function ($query) use ($request) {
                        $query->where('name', 'LIKE', '%' . $request->search . '%');
                    });
            }
            $items = $items->orderBy('name')->paginate();

            return response()->json(new ItemBasicCollection($items));
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Create Item
     * 
     * Attempt to validate and create an item based on the value from the request.
     * 
     * If the values are valid, the item will be created and returns a 200 OK response.
     * Otherwise, the request will fail and return a 422 Unprocessable Content response.
     * 
     * @bodyParam brand_id int optional The brand ID you want to set as the brand of the item. No-example
     * @bodyParam category_id int optional The category ID you want to set as the category of the item. No-example
     * @bodyParam section_id int optional The section ID you want to set as the section of the item. No-example
     * @bodyParam name string required Must be unique in the database. Example: M&M's Milk Chocolate Candies
     * @bodyParam item_code string optional The identifier of the item. (Used for bar codes.) No-example
     * @bodyParam box_code string optional The identifier of the container of the item. No-example
     * @bodyParam package_code string optional The identifier of package of the item. No-example
     * @bodyParam generic_name string optional Alternative name of the item. (Used for medicine items.) No-example
     * @bodyParam effects string optional The effect of the item. (Mostly used for medicine items.) No-example
     * @bodyParam price numeric required The price of the item. (Excluding tax) No-example
     * @bodyParam costing_method string The costing method of the item. (FIFO, LIFO) Example: FIFO
     * @bodyParam is_prescribed boolean If the item is prescribed or not. (Used for medicinal items.) Example: false
     * @bodyParam reorder_point int The inventory quantity left before notifying to order the item. Example: 0
     * @bodyParam unit_of_measurement string The unit of measurement of the item. Example: PC
     * @bodyParam duration_before_expiration string The duration of the item before expiration. No-example
     * @bodyParam description string The description of the item. No-example
     * @bodyParam is_available boolean The availability of the item. Example: true
     * @bodyParam item_type string required The type of the item. (Goods, Rental, Services) Example: Goods
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 422 scenario="Unprocessable Content" {"name":["Provide a name."], "price":["Provide a price.", "costing_method": "Provide a costing method."]}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"status": "The item was created."}
     */
    public function store(Request $request)
    {
        try {
            $validator = $this->itemValidator($request);

            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }

            $item = new Item($validator->validated());
            $item->save();

            return response()->json(['status' => 'The item has been created.']);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Update Item
     * 
     * Attempt to fetch an Item by ID.
     * If the item exists, it will validate and update an item based on the value from the request.
     * If the value are valid the item will be created and returns a 200 OK response.
     * Otherwise, the request will fail and return a 422 Unprocessable Content response.
     * 
     * @urlParam id int required Item ID No-example
     * 
     * @bodyParam brand_id int optional The brand ID you want to set as the brand of the item. No-example
     * @bodyParam category_id int optional The category ID you want to set as the category of the item. No-example
     * @bodyParam section_id int optional The section ID you want to set as the section of the item. No-example
     * @bodyParam name string required Must be unique in the database. Example: M&M's Milk Chocolate Candies
     * @bodyParam item_code string optional The identifier of the item. (Used for bar codes.) No-example
     * @bodyParam box_code string optional The identifier of the container of the item. No-example
     * @bodyParam package_code string optional The identifier of package of the item. No-example
     * @bodyParam generic_name string optional Alternative name of the item. (Used for medicine items.) No-example
     * @bodyParam effects string optional The effect of the item. (Mostly used for medicine items.) No-example
     * @bodyParam price numeric required The price of the item. (Excluding tax) No-example
     * @bodyParam costing_method string The costing method of the item. (FIFO, LIFO) Example: FIFO
     * @bodyParam is_prescribed boolean If the item is prescribed or not. (Used for medicinal items.) Example: false
     * @bodyParam reorder_point int The inventory quantity left before notifying to order the item. Example: 0
     * @bodyParam unit_of_measurement string The unit of measurement of the item. Example: PC
     * @bodyParam uom_quantity fdecimal The unit of measurement quantity of the item. Example: 1, 1.5, 20
     * @bodyParam duration_before_expiration string The duration of the item before expiration. No-example
     * @bodyParam description string The description of the item. No-example
     * @bodyParam is_available boolean The availability of the item. Example: true
     * @bodyParam item_type string required The type of the item. (Goods, Rental, Services) Example: Goods
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 404 scenario="Not Found" {"message": "The item doesn't exist."}
     * @response 422 scenario="Unprocessable Content" {"name":["Provide a name."], "price":["Provide a price.", "costing_method": "Provide a costing method."]}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"status": "The item was updated."}
     */
    public function update(Request $request)
    {
        try {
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
                return response()->json(['message' => 'The item doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Show Item
     * 
     * Attempt to fetch a Item by ID.
     * If the item exists, the response will return the fetched item with 200 OK response.
     * Otherwise will return a 404 Not Found response.
     * 
     * @urlParam id int required Item ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 404 scenario="Not Found" {"message":"The item doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"result":{"id":1,"brand":"Symply G Marketing","section":"","category":"",
     * "name":"Keratin Shampoo with Argan Oil x 22ml x 432's","item_code":"","box_code":"148 090157 5900 1",
     * "package_code":"4 809015 759004","price":6,"costing_method":"FIFO","reorder_point":0,"item_type":"Goods","description":""}}
     */
    public function show(Request $request)
    {
        try {
            $item = Item::find($request->item);
            if ($item) {
                return response()->json(['result' => new ItemResource($item)]);
            } else {
                return response()->json(['error' => 'The item doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Delete Item
     * 
     * Attempt to delete a item based on ID.
     * If the item exists, it will delete the item and return 200 OK response.
     * Otherwise will return a 404 Not Found response.
     * 
     * @urlParam id int required Item ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 404 scenario="Not Found" {"message":"The item doesn't exist."}
     * @response 422 scenario="Unprocessable Content" {"message": "Cannot delete item because it has inventories."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"message":"The item has been deleted."}
     */
    public function destroy(Request $request)
    {
        try {
            $item = Item::find($request->item);
            if ($item) {
                if ($item->inventories()->exists()) {
                    return response()->json(['message' => 'Cannot delete item because it has inventories.'], 422);
                }
                $item->delete();
                return response()->json(['message' => 'The item has been deleted.']);
            } else {
                return response()->json(['message' => 'The item doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Item Upload Media
     * 
     * @bodyParam data.document_id string required The document ID from firestore. No-example
     * @bodyParam data.media_thumbnail string required The thumbnail version of image in base64 format. No-example
     * @bodyParam data.isCover bool required Check if item media is used as a cover or not. No-example
     * 
     * @urlParam id int required Item ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" status {"status":"success","message":"Image was successfully uploaded."}
     */
    public function uploadMedia(Request $request, Item $item)
    {
        try {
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
                return response()->json($validator->errors(), 422);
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

            return response()->json(["status" => "error", "message" => "Image was not uploaded."], 500);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Attach Category
     * 
     * Attempt to attach a category to item.
     * 
     * @urlParam item int required Item ID No-example
     * @bodyParam category_id int required Category ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 404 scenario="Not Found" {"message": "The item doesn't exist."}
     * @response 422 scenario="Unprocessable Content" {"category_id": "The category doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"message": "The category was attached to item."}
     */
    public function attachCategory(Request $request)
    {
        $item = Item::find($request->item);

        try {
            if ($item) {
                $validator = Validator::make($request->all(), [
                    'category_id' => ['required', 'exists:categories,id'],
                ]);

                if ($validator->fails()) {
                    return response()->json($validator->errors(), 422);
                }

                $item = Item::find($request->item);
                $item->category_id = $request->category_id;
                $item->save();

                return response()->json([
                    'message' => 'The category was attached to item.',
                    'data' => new CategoryResource($item->category)
                ]);
            } else {
                return response()->json(['message' => 'The item doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Detach Category
     * 
     * Attempt to detach the category to item.
     * 
     * @urlParam item int required Item ID No-example
     * @urlParam category int required Category ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated."}
     * @response 404 scenario="Not Found" {"message": "The item doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"message": "The category has been detached."}
     */
    public function detachCategory(Request $request)
    {
        try {
            $item = Item::find($request->item);
            if ($item) {
                DB::transaction(function () use ($item) {
                    $item->category_id = null;
                    $item->save();
                });
                return response()->json(['message' => 'The category has been detached.']);
            } else {
                return response()->json(['The item doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json(['messsage' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Attach Variant
     * 
     * Attempt to attach a variant to item.
     * 
     * @urlParam item int required Item ID No-example
     * @bodyParam variant_id int required Variant ID No-example
     * @bodyParam price number Price of item variant. No-example
     * @bodyParam cost number Cost of item variant. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 404 scenario="Not Found" {"message": "The item doesn't exist."}
     * @response 422 scenario="Unprocessable Content" {"variant_id": "The variant doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"message": "The variant was attached to item."} 
     */
    public function attachVariant(Request $request)
    {
        try {
            $item = Item::find($request->item);

            if ($item) {
                $validator = Validator::make($request->all(), [
                    'variant_id' => ['bail', 'required', 'exists:variants,id', function ($attribute, $value, $fail) use ($item) {
                        if ($item->itemVariants()->where('variant_id', $value)->exists()) {
                            $fail('The variant is already attached to the item.');
                        }
                    }],
                    'price' => ['nullable', 'numeric', 'gt:0'],
                    'cost' => ['nullable', 'numeric', 'gt:0']
                ]);

                if ($validator->fails()) {
                    return response()->json($validator->errors(), 422);
                }

                DB::transaction(function () use ($item, $validator) {
                    $itemVariant = new ItemVariant($validator->validated());
                    $itemVariant->item_id = $item->id;
                    $itemVariant->save();
                });
                return response()->json(['message' => 'The variant was attached to the item.']);
            } else {
                return response()->json(['message' => 'The item doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Detach Variant
     * 
     * Attempt to detach variant to item.
     * 
     * @urlParam item int required Item ID No-example
     * @urlParam itemVariant int required Item Variant ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated."}
     * @response 404 scenario="Not Found" {"message": "The item doesn't exist."}
     * @response 404 scenario="Not Found" {"message": "The item variant doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"message": "The variant was detached."}
     */
    public function detachVariant(Request $request)
    {
        try {
            $item = Item::find($request->item);
            if (!$item) {
                return response()->json(['message' => 'The item doesn\'t exist.'], 404);
            } elseif (!$item->itemVariants()->where('id', $request->itemVariant)->exists()) {
                return response()->json(['message' => 'The item variant doesn\'t exist.'], 404);
            } else {
                DB::transaction(function () use ($request) {
                    $itemVariant = ItemVariant::find($request->itemVariant);
                    foreach ($itemVariant->itemIngredients as $itemIngredient) {
                        $itemIngredient->delete();
                    }
                    $itemVariant->delete();
                });
                return response()->json(['message' => 'The item variant was detached.']);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Item Variant List
     * 
     * @urlParam item int required Item ID No-example
     * @queryParam search string Filter the variant by name. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"data":[{"id":1,"variant":"Large","item":"Desktop Full Set","price":null,
     * "cost":null}],"current_page":1,"total":1,"from":1,"to":1,"per_page":15,"last_page":1,"path":
     * "http:\/\/127.0.0.1:8000\/api\/items\/359\/variants","first_page_url":"http:\/\/127.0.0.1:8000\/api\/items\/359\/variants?page=1",
     * "last_page_url":"http:\/\/127.0.0.1:8000\/api\/items\/359\/variants?page=1","next_page_url":null,"prev_page_url":null}
     */
    public function itemVariants(Request $request)
    {
        try {
            $item = Item::find($request->item);

            $itemVariants = $item->itemVariants();
            if ($request->search) {
                $itemVariants = $itemVariants->whereHas('variant', function ($query) use ($request) {
                    $query->where('name', 'LIKE', '%' . $request->search . '%');
                });
            }
            $itemVariants = $itemVariants->paginate();

            return response()->json(new ItemVariantCollection($itemVariants));
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Attach Section
     * 
     * Attempt to attach section to item.
     * 
     * @urlParam item id required Item ID No-example
     * @bodyParam section_id required Section ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 404 scenario="Not Found" {"message": "The item doesn't exist."}
     * @response 422 scenario="Unprocessable Content" {"section_id": "The section doensn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"message": "The section has been attached."}
     */
    public function attachSection(Request $request)
    {
        try {
            $item = Item::find($request->item);
            if ($item) {
                $validator = Validator::make($request->all(), [
                    'section_id' => ['required', 'exists:sections,id'],
                ]);

                if ($validator->fails()) {
                    return response()->json($validator->errors(), 422);
                }

                DB::transaction(function () use ($item, $request) {
                    $item->section_id = $request->section_id;
                    $item->save();
                });
                return response()->json([
                    'message' => 'The section has been attached.',
                    'data' => new SectionResource($item->section)
                ]);
            } else {
                return response()->json(['message' => 'The item doesnt\' exist.'], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Detach Section
     * 
     * @urlParam item int required Item ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated."}
     * @response 404 scenario="Not Found" {"message": "The item doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"message": "The section has been detached."}
     */
    public function detachSection(Request $request)
    {
        try {
            $item = Item::find($request->item);
            if ($item) {
                DB::transaction(function () use ($item) {
                    $item->section_id = null;
                    $item->save();
                });
                return response()->json(['message' => 'The section has been detached.']);
            } else {
                return response()->json(['message' => 'The item doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Attach Brand
     * 
     * Attempt to attach brand to item.
     * 
     * @urlParam item id required Item ID No-example
     * @bodyParam brand_id required Brand ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 404 scenario="Not Found" {"message": "The item doesn't exist."}
     * @response 422 scenario="Unprocessable Content" {"brand_id": "The brand doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"message": "The brand has been attached."}
     */
    public function attachBrand(Request $request)
    {
        try {
            $item = Item::find($request->item);

            if ($item) {
                $validator = Validator::make($request->all(), [
                    'brand_id' => ['required', 'exists:brands,id']
                ]);

                if ($validator->fails()) {
                    return response()->json($validator->errors(), 422);
                }

                DB::transaction(function () use ($item, $request) {
                    $item->brand_id = $request->brand_id;
                    $item->save();
                });
                return response()->json([
                    'message' => 'The brand has been attached.',
                    'data' => new BrandResource($item->brand)
                ]);
            } else {
                return response()->json(['message' => 'The item doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => print_r($th)
            ], 500);
        }
    }

    /**
     * Detach Brand
     * 
     * @urlParam item int required Item ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated."}
     * @response 404 scenario="Not Found" {"message": "The item doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"message": "The brand has been detached."}
     */
    public function detachBrand(Request $request)
    {
        try {
            $item = Item::find($request->item);

            if ($item) {
                DB::transaction(function () use ($item) {
                    $item->brand_id = null;
                    $item->save();
                });

                return response()->json(['message' => 'The brand has been detached.']);
            } else {
                return response()->json(['message' => 'The item doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Modifier List
     * 
     * @urlParam item int required Item ID No-example
     * @queryParam search string Filter the modifier/s by name. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated."}
     * @response 404 scenario="Not Found" {"message": "The item doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"data":[{"id":1,"name":"Burger Add ons"}],"current_page":1,"total":1,
     * "from":1,"to":1,"per_page":15,"last_page":1,"path":"http:\/\/127.0.0.1:8000\/api\/items\/24\/modifiers",
     * "first_page_url":"http:\/\/127.0.0.1:8000\/api\/items\/24\/modifiers?page=1","last_page_url":
     * "http:\/\/127.0.0.1:8000\/api\/items\/24\/modifiers?page=1","next_page_url":null,"prev_page_url":null}
     */
    public function modifiers(Request $request)
    {
        try {
            $item = Item::find($request->item);
            if ($item) {
                $modifiers = $item->modifiers();
                if ($request->search) {
                    $modifiers = $modifiers->where('name', 'LIKE', '%' . $request->search . '%');
                }
                $modifiers =  $modifiers->paginate();
                return response()->json(new ModifierCollection($modifiers));
            }
            return response()->json(['message' => 'The item doesn\'t exist.'], 404);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th
            ], 500);
        }
    }

    /**
     * Attach Modifier
     * 
     * Attempt to attach a modifier to item.
     * 
     * @urlParam item int required Item ID No-example
     * @bodyParam modifier_id int required Modifier ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 404 scenario="Not Found" {"message": "The item doesn't exist."}
     * @response 422 scenario="Unprocessable Content" {"modifier_id": "The modifier doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"message": "The modifier has been attached."}
     */
    public function attachModifier(Request $request)
    {
        try {
            $item = Item::find($request->item);

            if ($item) {
                $validator = Validator::make($request->all(), [
                    'modifier_id' => ['required', 'exists:modifiers,id', function ($attribute, $value, $fail) use ($item) {
                        if ($item->modifiers()->where('id', $value)->exists()) {
                            $fail('The modifier is already attached to item. Select another.');
                        }
                    }],
                ]);

                if ($validator->fails()) {
                    return response()->json($validator->errors(), 422);
                }

                DB::transaction(function () use ($item, $request) {
                    $item->modifiers()->attach($request->modifier_id);
                });

                return response()->json(['message' => 'The modifier has been attached.']);
            } else {
                return response()->json(['message' => 'The item doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Detach Modifier
     * 
     * @urlParam item int required Item ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated."}
     * @response 404 scenario="Not Found" {"message": "The item doesn't exist."}
     * @response 422 scenario="Unprocessable Content" {"message": "The modifier is not attached to item."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"message": "The brand has been detached."}
     */
    public function detachModifier(Request $request)
    {
        try {
            $item = Item::find($request->item);

            if ($item) {
                DB::transaction(function () use ($item, $request) {
                    $item->modifiers()->detach($request->modifier);
                });
                return response()->json(['message' => 'The modifier has been detached.']);
            } elseif ($item->modifiers()->where('id', $request->modifier)) {
                return response()->json(['message' => 'The modifier is not attached to item.'], 422);
            } else {
                return response()->json(['message' => 'The item doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Attach Counterpart
     * 
     * Attempt to attach a counterpart to item.
     * 
     * @urlParam item int required Item ID No-example
     * @bodyParam counterpart_id int required Counterpart ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 404 scenario="Not Found" {"message": "The item doesn't exist."}
     * @response 422 scenario="Unprocessable Content" {"counterpart_id": "The counterpart doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"message": "The counterpart was attached to item."} 
     */
    public function attachCounterpart(Request $request)
    {
        try {
            $item = Item::find($request->item);

            if ($item) {
                $validator = Validator::make($request->all(), [
                    'counterpart_id' => ['bail', 'required', 'exists:items,id', function ($attribute, $value, $fail) use ($item) {
                        if ($item->itemCounterparts()->where('counterpart_id', $value)->exists()) {
                            $fail('The item counterpart is already attached to the item.');
                        }
                    }]
                ]);

                if ($validator->fails()) {
                    return response()->json($validator->errors(), 422);
                }

                DB::transaction(function () use ($item, $validator) {
                    $itemCounterpart = new ItemCounterpart($validator->validated());
                    $itemCounterpart->item_id = $item->id;
                    $itemCounterpart->save();
                });
                return response()->json(['message' => 'The item counterpart was attached to the item.']);
            } else {
                return response()->json(['message' => 'The item doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Detach Counterpart
     * 
     * Attempt to detach counterpart to item.
     * 
     * @urlParam item int required Item ID No-example
     * @urlParam itemCounterpart int required Item Counterpart ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated."}
     * @response 404 scenario="Not Found" {"message": "The item doesn't exist."}
     * @response 404 scenario="Not Found" {"message": "The item counterpart doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"message": "The counterpart was detached."}
     */
    public function detachCounterpart(Request $request)
    {
        try {
            $item = Item::find($request->item);
            if (!$item) {
                return response()->json(['message' => 'The item doesn\'t exist.'], 404);
            } elseif (!$item->itemCounterparts()->where('id', $request->itemCounterpart)->exists()) {
                return response()->json(['message' => 'The item counterpart doesn\'t exist.'], 404);
            } else {
                DB::transaction(function () use ($request) {
                    $itemCounterpart = ItemCounterpart::find($request->itemCounterpart);
                    $itemCounterpart->delete();
                });
                return response()->json(['message' => 'The item counterpart was detached.']);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    public function getInventoryHistories(Request $request, Item $item)
    {
        try {
            $generalInventorySources =  [
                'Adjustment Request Item' => AdjustmentRequestItem::class,
                'Cart Item' => CartItem::class,
                'Inventory' => Inventory::class,
                'Inventory Count Discrepancy' => InventoryCountDiscrepancy::class,
                'Inventory Withdrawal Item' => InventoryWithdrawalItem::class,
                'Receipt Entry' => ReceiptEntry::class,
                'Refund' => Refund::class
            ];

            $generalInventories = GeneralInventory::where('item_id', $item->id)
                ->when(in_array($request->source, $generalInventorySources), function ($query) use ($request) {
                    $query->where('source_type', $request->source);
                })->latest()->paginate();

            return response()->json(new GeneralInventoryCollection($generalInventories));
        } catch (\Throwable $th) {
            return [
                'error' => $th,
                'message' => 'Something went wrong. Please try again.'
            ];
        }
    }

    public function getItemSizes(Request $request, Item $item)
    {
        $itemSizes = DB::table('sizes')
            ->select('sizes.id', 'sizes.name', 'sizes.unit_of_measurement')
            ->selectRaw('TRIM(sizes.quantity)+0 AS quantity')
            ->join('item_size', 'sizes.id', 'item_size.size_id')
            ->where('item_size.item_id', $item->id)
            ->whereNull('sizes.deleted_at')
            ->orderBy('sizes.name')
            ->get();
        return response()->json($itemSizes);
    }
}
