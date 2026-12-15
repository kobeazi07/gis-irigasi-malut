<?php

namespace App\Http\Controllers\Gis;

use App\Http\Controllers\Controller;
use App\Models\GisLayer;
use App\Models\GisUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;
use App\Jobs\ProcessGisUpload;

class GisUploadController extends Controller
{

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file_geojson' => [
                'required',
                'file',
                'max:90000',
            ],
            'category' => [
                'required',
                'in:fungsional,potensial,saluran',
            ],
            'irrigation_area' => [
                'required',
                'string',
                'max:150',
            ],
            'jenis_data' => [
                'required',
                'string',
                'max:150',
            ],
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        $file = $request->file('file_geojson');

        // Validasi ekstensi
        $extension = strtolower($file->getClientOriginalExtension());

        if (!in_array($extension, ['geojson', 'json'])) {
            return back()
                ->withErrors([
                    'file_geojson' => 'File harus berformat GeoJSON (.geojson atau .json).'
                ])
                ->withInput();
        }

        // Validasi isi GeoJSON
        try {
            $content = file_get_contents($file->getRealPath());

            $geojson = json_decode(
                $content,
                true,
                512,
                JSON_THROW_ON_ERROR
            );

            if (
                !is_array($geojson) ||
                ($geojson['type'] ?? null) !== 'FeatureCollection' ||
                !isset($geojson['features']) ||
                !is_array($geojson['features']) ||
                count($geojson['features']) === 0
            ) {
                throw new \Exception(
                    'GeoJSON harus berupa FeatureCollection dan memiliki minimal satu feature.'
                );
            }
        } catch (\Throwable $e) {
            return back()
                ->withErrors([
                    'file_geojson' => 'GeoJSON tidak valid: ' . $e->getMessage()
                ])
                ->withInput();
        }
        $areaName = ucwords(
            str_replace(['-', '_'], ' ', $request->irrigation_area)
        );

        $layerName = ucfirst($request->category)
            . ' - ' . $areaName
            . ' - ' . $request->jenis_data;


        // Cari atau buat layer
        $layer = GisLayer::firstOrCreate(
            [
                'category' => $request->category,
                'irrigation_area' => $request->irrigation_area,
                'jenis_data' => $request->jenis_data,
            ],
            [
                'name' => $layerName,
                'status' => 'inactive',
                'created_by' => Auth::id(),
            ]
        );
        // Simpan file
        $fileNamePrefix = Str::slug(
            $request->category . '-' .
                $request->irrigation_area . '-' .
                $request->jenis_data
        );

        $filename = $fileNamePrefix . '-' . Str::uuid() . '.geojson';

        $path = $file->storeAs(
            'gis/uploads',
            $filename,
            'local'
        );

        if (!$path) {
            return back()->with(
                'error',
                'File GeoJSON gagal disimpan.'
            );
        }

        // Buat data upload
        try {
            $upload = GisUpload::create([
                'gis_layer_id' => $layer->id,
                'original_filename' => $file->getClientOriginalName(),
                'source_format' => 'geojson',
                'storage_path' => $path,
                'total_features' => count($geojson['features']),
                'status' => 'queued',
                'uploaded_by' => Auth::id(),
            ]);
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($path);
            throw $e;
        }

        // Jalankan Job secara synchronous
        try {
            ProcessGisUpload::dispatchSync($upload->id);

            $upload->refresh();

            if ($upload->status === 'published') {
                return back()->with(
                    'success',
                    'GeoJSON berhasil dipublikasikan menjadi Feature Layer di ArcGIS Online.'
                );
            }

            return back()->with(
                'error',
                'Proses publikasi belum berhasil. Status: ' . $upload->status
            );
        } catch (\Throwable $e) {
            $upload->refresh();

            Log::error('GisUpload synchronous execution failed', [
                'upload_id' => $upload->id,
                'status' => $upload->status,
                'error' => $e->getMessage(),
            ]);

            return back()->with(
                'error',
                'Gagal mempublikasikan GeoJSON: ' . $e->getMessage()
            );
        }
    }

    public function status(GisUpload $upload)
    {
        $upload->load('logs');

        return response()->json($upload);
    }
}
