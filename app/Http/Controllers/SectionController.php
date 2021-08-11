<?php

namespace App\Http\Controllers;

use App\Http\Requests\SectionRequest;
use App\Models\Section;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $sections = Section::searchSections($request->get('searchSection'))->paginate(15);

        $sections->appends(['searchSection' => $request->get('searchSection')]);

        return $sections->isEmpty() ? view('section.empty') : view('section.index', compact('sections')); 
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('section.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(SectionRequest $request)
    {
        $section = new Section($request->validated());

        $section->save();

        if($request->from) {
            $appendedRequest = '';
            if($request->categoryId) {
                $appendedRequest .=  '&categoryId=' . $request->categoryId;
            }
            if($request->brandId) {
                $appendedRequest .='&brandId=' . $request->brandId;
            }
            return redirect($request->from . '?sectionId='. $section->id . $appendedRequest)
                ->with(['status' => 'Section was added!']);
        };

        return redirect()->route('sections.index')->withStatus('Section was created.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Section  $section
     * @return \Illuminate\Http\Response
     */
    public function show(Section $section)
    {
        return view('section.show', compact('section'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Section  $section
     * @return \Illuminate\Http\Response
     */
    public function edit(Section $section)
    {
        return view('section.edit', compact('section'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Section  $section
     * @return \Illuminate\Http\Response
     */
    public function update(SectionRequest $request, Section $section)
    {
        $section->fill($request->validated())->save();

        return redirect()->route('sections.show', compact('section'))->withStatus('Section was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Section  $section
     * @return \Illuminate\Http\Response
     */
    public function destroy(Section $section)
    {
        $section->delete();

        return redirect()->route('sections.index')->withStatus('Section was deleted!');
    }
}
