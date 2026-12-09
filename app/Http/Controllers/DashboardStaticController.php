<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class DashboardStaticController extends Controller
{
    /**
     * @var array<int, array{type: string, kind: string, function: string, condition: string, tone: string, date: string, date_label: string, latitude: string, longitude: string}>
     */
    private const SURVEYS = [
        104 => [
            'type' => 'Pintu air',
            'kind' => 'Bangunan Irigasi',
            'function' => 'Berfungsi',
            'condition' => 'Baik',
            'tone' => 'success',
            'date' => '2026-11-26',
            'date_label' => '26 Nov 2026',
            'latitude' => '0.8041',
            'longitude' => '127.3942',
        ],
        103 => [
            'type' => 'Bendung',
            'kind' => 'Bangunan Utama',
            'function' => 'Berfungsi',
            'condition' => 'Rusak Ringan',
            'tone' => 'warning',
            'date' => '2026-11-24',
            'date_label' => '24 Nov 2026',
            'latitude' => '0.7293',
            'longitude' => '127.4781',
        ],
        101 => [
            'type' => 'Bangunan bagi',
            'kind' => 'Bangunan Irigasi',
            'function' => 'Tidak Berfungsi',
            'condition' => 'Rusak Berat',
            'tone' => 'danger',
            'date' => '2026-11-19',
            'date_label' => '19 Nov 2026',
            'latitude' => '0.6134',
            'longitude' => '127.5582',
        ],
    ];

    public function index(): View
    {
        return view('dashboard-static.index');
    }

    public function dasherKit(): View
    {
        return view('dasher-kit.index');
    }

    public function surveyIndex(): View
    {
        return view('dashboard-static.survey.index', ['surveys' => self::SURVEYS]);
    }

    public function surveyCreate(): View
    {
        return view('dashboard-static.survey.create');
    }

    public function surveyShow(string $objectId): View
    {
        $survey = self::SURVEYS[$objectId] ?? null;

        abort_if($survey === null, 404);

        return view('dashboard-static.survey.show', ['objectId' => $objectId, 'survey' => $survey]);
    }
}
