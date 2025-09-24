<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ExportController extends Controller
{
  /**
   * Streams the exported file if the authenticated user owns it.
   */
  public function download(Request $request, string $fileName)
  {
    $fileType = $request->query('type', 'items');

    // Only allow files that match the expected naming pattern and belong to the user
    if (!preg_match('/^items_export_\d{4}_\d{2}_\d{2}_\d{2}_\d{2}_\d{2}_(\d+)\.xlsx$/', $fileName, $matches)) {
      abort(404);
    }

    $ownerId = (int) ($matches[1] ?? 0);
    if ((int) $request->user()->id !== $ownerId) {
      abort(403, 'You are not authorized to download this file.');
    }

    $path = "exports/{$fileType}/" . $fileName;
    if (!Storage::exists($path)) {
      abort(404);
    }

    return Storage::download($path, $fileName);
  }

}
