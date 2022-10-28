<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\Firestore\BookingFirestoreTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookingController extends Controller
{
    use BookingFirestoreTrait;

    public function create(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            ['booking' => ['required', 'json']],
        );

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $this->createBooking(json_decode($request->booking));

        return response()->json(['message' => 'The booking was created.']);
    }
}
