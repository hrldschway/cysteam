<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Size;
use App\Enums\UnitOfMeasurement;
use App\Traits\AttachTrait;
use App\Http\Requests\SizeRequest;
use Illuminate\Http\Request;

class SizeController extends Controller
{
    use AttachTrait;

    public function index()
    {
        return view('size.index');
    }

    public function show(Size $size)
    {
        return view('size.show', compact('size'));
    }

    public function destroy(Size $size)
    {
        $size->delete();
        
        return redirect()->route('sizes.index')
            ->withStatus('The size was deleted.');
    }

    public function attachItemForm(Size $size)
    {
        $items = Item::all('id', 'name');

        return view('size.attach.item', compact('size', 'items'));
    }

    public function attachItemStore(Request $request, Size $size)
    {
        $this->attach($request, $size, 'item', 'multiple');

        return redirect()->route(($request->submit === 'Add' ? 'sizes.show' : 'sizes.attachItemForm'), compact('size'))
            ->withStatus('The item was attached to the size!');
    }

    public function detachItem(Size $size, Item $item)
    {
        $this->detach($size, $item);

        return redirect()->route('sizes.show', compact('size'))->withStatus('The item was detached to the size!');
    }
}
