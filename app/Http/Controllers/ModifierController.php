<?php

namespace App\Http\Controllers;

use App\Models\Modifier;
use Illuminate\Http\Request;

class ModifierController extends Controller
{
    public function index()
    {
        return view('modifiers.index');
    }

    public function create()
    {
        return view('modifiers.create');
    }

    public function edit(Modifier $modifier)
    {
        return view('modifiers.edit', compact('modifier'));
    }

    public function destroy(Modifier $modifier)
    {
        return redirect()->route('modifiers.index')
            ->withStatus('The modifier was deleted.');
    }
}
