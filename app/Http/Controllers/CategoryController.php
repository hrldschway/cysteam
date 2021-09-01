<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Http\Requests\CategoryRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{

    public function index(Request $request)
    {
        $categories = Category::searchCategories($request->get('searchCategory'))->paginate(15);

        $categories->appends(['searchCategory' => $request->get('searchCategory')]);

        return $categories->isEmpty() ? view('category.empty') : view('category.index', compact('categories')); 
    }

    public function create()
    {
        return view('category.create');
    }

    public function store(CategoryRequest $request)
    {
        $category = new Category($request->validated());

        $category->save();

        if($request->from) {
            $appendedRequest = '';
            if($request->sectionId) {
                $appendedRequest .=  '&sectionId=' . $request->sectionId;
            }
            if($request->brandId) {
                $appendedRequest .='&brandId=' . $request->brandId;
            }
            return redirect($request->from . '?categoryId='. $category->id . $appendedRequest)
                ->with(['status' => 'Category was added!']);
        };

        return redirect()->route('categories.show', $category->id)->withStatus('Category was added!');
    }

    public function show(Category $category)
    {
        return view('category.show', compact('category'));
    }

    public function edit(Category $category)
    {
        return view('category.edit', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $category->fill($request->validated());
        $category->save();

        return redirect()->route('categories.show', compact('category'))->withStatus('The category was updated.');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('categories.index')->withStatus('The category was deleted.');
    }
}
