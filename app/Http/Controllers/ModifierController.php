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

    public function show(Modifier $modifier)
    {
        return view('modifiers.show', compact('modifier'));
    }

    public function edit(Modifier $modifier)
    {
        return view('modifiers.edit', compact('modifier'));
    }

    public function destroy(Modifier $modifier)
    {
        $modifier->delete();

        return redirect()->route('modifiers.index')
            ->withStatus('The modifier was deleted.');
    }
}
