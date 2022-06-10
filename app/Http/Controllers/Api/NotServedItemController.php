<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\NotServedItemCollection;
use App\Models\NotServedItem;
use Illuminate\Http\Request;

class NotServedItemController extends Controller
{
    public function index(Request $request)
    {
        try {
            $notServedItems = NotServedItem::query();
            if ($request->search) {
                $notServedItems = $notServedItems->whereHas('item', function ($query) use ($request) {
                    $query->where('name', 'LIKE', '%' . $request->search . '%');
                });
            }
            $notServedItems = $notServedItems->paginate();

            return response()->json(['results' => new NotServedItemCollection($notServedItems)]);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }
}
