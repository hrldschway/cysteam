<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AnnouncementResourceCollection;
use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return response()->json(new AnnouncementResourceCollection(Announcement::searchAnnouncements($request->searchAnnouncement)->orderByDesc('created_at')->take(5)->get()));
    }
}
