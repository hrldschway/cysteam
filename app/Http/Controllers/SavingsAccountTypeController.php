<?php

namespace App\Http\Controllers;

use App\Models\SavingsAccountType;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SavingsAccountTypeController extends Controller
{
    /**
     * Display a listing of the savings account types.
     */
    public function index(): View
    {
        return view('savings-account-types.index');
    }
}
