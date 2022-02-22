<?php

namespace App\Http\Controllers;

use App\Models\Variant;
use Illuminate\Http\Request;

class VariantController extends Controller
{
    public function index() {
        return view('variant.index');
    }

    public function show(Variant $variant) {
        return view('variant.show', compact('variant'));
    }

    public function destroy(Variant $variant) {
        foreach($variant->itemVariants as $itemVariant) {
            $itemVariant->itemIngredients()->delete();
        }
        $variant->itemVariants()->delete();
        $variant->delete();
        return redirect()->route('variants.index')
            ->withStatus('The variant was deleted.');
    }
}
