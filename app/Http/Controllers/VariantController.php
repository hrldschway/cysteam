<?php

namespace App\Http\Controllers;

use App\Models\Variant;
use Illuminate\Http\Request;

class VariantController extends Controller
{
    public function index() {
        return view('variant.index');
    }

    public function create() {
        return view('variant.create');
    }

    public function edit(Variant $variant) {
        return view('variant.edit', compact('variant'));
    }

    public function show(Variant $variant) {
        return view('variant.show', compact('variant'));
    }

    public function destroy(Variant $variant) {
        $variant->itemVariants()->detach();
        $variant->delete();
        return redirect()->route('variants.index')
            ->withStatus('The variant was deleted.');
    }
}
