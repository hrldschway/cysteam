<?php

namespace App\Http\Controllers;

use App\Models\BorrowerGroup;
use Illuminate\Http\Request;

class BorrowerGroupController extends Controller
{
    public function index()
    {
        return view('borrower.borrower_group.index');
    }

    public function show(BorrowerGroup $borrowerGroup)
    {
        return view('borrower.borrower_group.show', compact('borrowerGroup'));
    }
}
