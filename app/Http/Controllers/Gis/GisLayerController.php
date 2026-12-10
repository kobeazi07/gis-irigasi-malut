<?php

namespace App\Http\Controllers\Gis;

use App\Http\Controllers\Controller;
use App\Models\GisLayer;

class GisLayerController extends Controller
{
    /**
     * Mengambil seluruh data layer GIS.
     */
    public function index()
    {
        $layers = GisLayer::with([
            'activeUpload',
            'tables',
        ])
            ->orderBy('irrigation_area')
            ->orderBy('category')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $layers,
        ]);
    }

    /**
     * Mengambil layer yang sudah aktif dan dipublikasikan.
     */
    public function active()
    {
        $layers = GisLayer::with([
            'activeUpload',
            'tables',
        ])
            ->where('status', 'active')
            ->whereNotNull('feature_service_url')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $layers,
        ]);
    }
}
