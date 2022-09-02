<?php

namespace App\Http\Controllers;

use App\Enums\DocumentHistoryTypeEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DocumentHistoryController extends Controller
{
    public function index(Request $request, string $documentType)
    {
        if (!in_array($documentType = Str::title(Str::replace('-', ' ', $documentType)), DocumentHistoryTypeEnum::getValues())) {
            return redirect()->back()->withError('Select a valid document type.');
        }

        $documentHistoryTypeRoute = null;
        switch ($documentType) {
            case DocumentHistoryTypeEnum::PURCHASE_REQUEST_SUMMARY:
                $documentHistoryTypeRoute = route('purchaseRequests.index');
                break;
        }

        return view('document-histories.index', compact('documentType', 'documentHistoryTypeRoute'));
    }
}
