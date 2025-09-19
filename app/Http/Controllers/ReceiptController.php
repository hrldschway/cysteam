<?php

namespace App\Http\Controllers;

class ReceiptController extends Controller
{
    public function index()
    {
        return view('receipt.index');
    }

    public function cancelledReceipts()
    {
        return view('receipt.cancelled-receipts');
    }

    public function unsync()
    {
        return view('receipt.unsync');
    }
    
    public function nfoListView()
    {
        return view('receipt.nfo_list_view');
    }
    
    public function nfoBoardView()
    {
        return view('receipt.nfo_board_view');
    }
}
