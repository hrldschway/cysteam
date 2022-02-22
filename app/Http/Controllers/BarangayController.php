<?php

namespace App\Http\Controllers;

use App\Http\Requests\BarangayRequest;
use App\Models\Barangay;
use App\Models\Municipality;
use Illuminate\Http\Request;

class BarangayController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $barangays = Barangay::searchBarangays($request->get('searchBarangay'))->latest()->paginate(15);

        $barangays->appends(['searchBarangay' => $request->get('searchBarangay')]);

        return view('barangay.index', compact('barangays'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Barangay  $barangay
     * @return \Illuminate\Http\Response
     */
    public function show(Barangay $barangay)
    {
        $municipality = Municipality::all('id', 'name');

        return view('barangay.show', compact('barangay', 'municipality'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Barangay  $barangay
     * @return \Illuminate\Http\Response
     */
    public function destroy(Barangay $barangay)
    {
        $barangay->delete();

        return redirect()->route('barangays.index')->withStatus('The barangay was deleted!');
    }

    public function municipalities(Request $request)
    {
        $municipalities = Municipality::query();

        $municipalities->select('id')
            ->selectRaw('name as text');

        if ($request->search) {
            $municipalities->where('name', 'LIKE', '%' . $request->search . '%');
        }
        
        $municipalities = $municipalities->paginate(5);

        return response()->json([
            'results' => $municipalities->items(),
            'hasMorePages' => $municipalities->hasMorePages()
        ]);
    }
}
