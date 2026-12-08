<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PdfStat;
use Illuminate\Support\Facades\DB;

class PdfStatController extends Controller
{
    public function increment(Request $request)
    {
        $request->validate([
            'url' => 'required|string',
        ]);

        $pdf = DB::table('pdf_stats')
            ->where('pdf_url', $request->url)
            ->first();

        if (!$pdf) {
            return response()->json([
                'success' => false,
                'message' => 'PDF URL not found',
                'url' => $request->url
            ], 404);
        }

        DB::table('pdf_stats')
            ->where('id', $pdf->id)
            ->increment('count');

        return response()->json([
            'success' => true,
            'count' => $pdf->count + 1
        ]);
    }
}
