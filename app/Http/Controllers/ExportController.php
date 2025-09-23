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

  /**
   * Return the most recent export file for the authenticated user (JSON).
   * Useful as a polling fallback when websockets notifications fail.
   */
  public function latest(Request $request)
  {
    $userId = (int) $request->user()->id;
    $type = $request->query('type', 'items');
    $files = collect(Storage::files("exports/{$type}/"))
      ->filter(function ($path) use ($userId) {
        // match items_export_YYYY_MM_DD_HH_MM_SS_{userId}.xlsx
        $filename = basename($path);
        if (preg_match('/^items_export_\d{4}_\d{2}_\d{2}_\d{2}_\d{2}_\d{2}_(\d+)\.xlsx$/', $filename, $m)) {
          return (int) ($m[1] ?? 0) === $userId;
        }
        return false;
      })
      ->sortByDesc(function ($path) {
        return Storage::lastModified($path);
      })
      ->values();

    if ($files->isEmpty()) {
      return response()->json(['status' => 'pending']);
    }

    $latestPath = $files->first();
    $fileName = basename($latestPath);
    return response()->json([
      'status' => 'ready',
      'fileName' => $fileName,
      'downloadUrl' => route('exports.download', ['type' => $type, 'fileName' => $fileName]),
      'title' => 'Items Export',
      'message' => 'Your export is ready.'
    ]);
  }
}
