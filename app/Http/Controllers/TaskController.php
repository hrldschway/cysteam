<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('task.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Task  $task
     * @return \Illuminate\Http\Response
     */
    public function show(Task $task)
    {
        return view('task.show', compact('task'));
    }

    public function users(Request $request)
    {
        $users = User::where('is_suspended', false);

        $users->select('id')
            ->selectRaw("name as text");

        if ($request->search) {
            $users->where('name', 'LIKE', '%' . $request->search . '%');
        }

        $users = $users->paginate(5);

        return response()->json([
            'results' => $users->items(),
            'hasMorePages' => $users->hasMorePages()
        ]);
    }
}
