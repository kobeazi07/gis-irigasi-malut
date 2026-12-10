<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportPetaController extends Controller
{
    public function export(Request $request)
    {
        // Validasi seluruh data yang dikirim JavaScript
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'orientation' => 'required|in:portrait,landscape',
            'paper_size'  => 'required|in:a1,a2,a3,a4,a5',
            'map_image'   => 'required|string',
            'layers'      => 'required|array',
            'action'      => 'required|in:preview,download',
        ]);

        // Validasi format gambar base64
        if (!preg_match(
            '/^data:image\/png;base64,([A-Za-z0-9+\/=\r\n]+)$/',
            $validated['map_image'],
            $matches
        )) {
            return response()->json([
                'message' => 'Format gambar peta tidak valid.'
            ], 422);
        }

        // Decode base64
        $imageData = base64_decode($matches[1], true);

        if ($imageData === false) {
            return response()->json([
                'message' => 'Gambar peta gagal dibaca.'
            ], 422);
        }

        // Pastikan file benar-benar PNG
        if (substr($imageData, 0, 8) !== "\x89PNG\r\n\x1a\n") {
            return response()->json([
                'message' => 'Data yang dikirim bukan gambar PNG.'
            ], 422);
        }

        // Konversi kembali menjadi data URI
        $mapImage = 'data:image/png;base64,' .
            base64_encode($imageData);

        // Ukuran kertas
        $paperSizes = [
            'a1' => 'a1',
            'a2' => 'a2',
            'a3' => 'a3',
            'a4' => 'a4',
            'a5' => 'a5',
        ];

        // Generate PDF
        $pdf = Pdf::loadView('frontend.pdf.layout-peta', [
            'title'     => $validated['title'],
            'mapImage'  => $mapImage,
            'layers'    => $validated['layers'],
            'printedAt' => now()->format('d-m-Y H:i'),
        ])->setPaper(
            $paperSizes[$validated['paper_size']],
            $validated['orientation']
        );

        $filename = 'peta-irigasi-' .
            now()->format('Ymd-His') . '.pdf';

        // Preview atau download
        if ($validated['action'] === 'preview') {
            return $pdf->stream($filename);
        }

        return $pdf->download($filename);
    }
}
