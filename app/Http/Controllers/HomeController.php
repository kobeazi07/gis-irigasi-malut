<?php

namespace App\Http\Controllers;

use App\Services\ArcGIS\ArcGISAuthService;
use App\Services\Gis\IrrigationDashboardService;
use App\Services\ArcGIS\Survey123Service;
use App\Models\Maps;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index(
        IrrigationDashboardService $irrigationDashboard,
        Survey123Service $surveyService
    ): View {
        $dashboard = $irrigationDashboard->getDashboardData();


        // ==========================================
        // 2. DEFINISI KONDISI BANGUNAN
        // Hanya 4 kategori yang ditampilkan
        // ==========================================

        $conditionDefinitions = [
            'baik' => [
                'label' => 'Baik',
                'tone' => 'success',
            ],
            'rusak ringan' => [
                'label' => 'Rusak Ringan',
                'tone' => 'primary',
            ],
            'rusak sedang' => [
                'label' => 'Rusak Sedang',
                'tone' => 'warning',
            ],
            'rusak berat' => [
                'label' => 'Rusak Berat',
                'tone' => 'danger',
            ],
        ];

        $conditionCounts = array_fill_keys(
            array_keys($conditionDefinitions),
            0
        );

        // Total seluruh data survei
        $totalSurveyBuildings = 0;

        // Total bangunan yang memiliki kondisi valid
        $totalRatedBuildings = 0;

        // ==========================================
        // 3. AMBIL DATA SURVEI DENGAN CACHE
        // ==========================================

        $surveyError = null;

        try {
            $surveySummary = Cache::remember(
                'home.building_condition_summary',
                now()->addMinutes(10),
                function () use ($surveyService, $conditionDefinitions) {

                    $conditionCounts = array_fill_keys(
                        array_keys($conditionDefinitions),
                        0
                    );

                    $totalSurveyBuildings = 0;
                    $totalRatedBuildings = 0;

                    $pageSize = 1000;
                    $offset = 0;
                    $maxPages = 100;
                    $page = 0;

                    do {
                        $surveyData = $surveyService->getSurveys([
                            'where' => '1=1',
                            'outFields' => 'kondisi_bangunan',
                            'returnGeometry' => 'false',
                            'resultRecordCount' => $pageSize,
                            'resultOffset' => $offset,
                            'orderByFields' => 'objectid ASC',
                        ]);

                        $features = $surveyData['features'] ?? [];
                        $fetched = count($features);

                        if ($fetched === 0) {
                            break;
                        }

                        foreach ($features as $feature) {
                            $attributes = $feature['attributes'] ?? [];

                            $totalSurveyBuildings++;

                            $condition = strtolower(
                                trim((string) (
                                    $attributes['kondisi_bangunan'] ?? ''
                                ))
                            );

                            if (!array_key_exists($condition, $conditionDefinitions)) {
                                continue;
                            }

                            $conditionCounts[$condition]++;
                            $totalRatedBuildings++;
                        }

                        $offset += $fetched;

                        $hasMore = (bool) (
                            $surveyData['exceededTransferLimit'] ?? false
                        );

                        $page++;
                    } while (
                        $fetched > 0 &&
                        ($hasMore || $fetched === $pageSize) &&
                        $page < $maxPages
                    );

                    if (
                        $page >= $maxPages &&
                        ($hasMore || $fetched === $pageSize)
                    ) {
                        throw new \RuntimeException(
                            'Batas pengambilan halaman survei tercapai.'
                        );
                    }

                    return [
                        'conditionCounts' => $conditionCounts,
                        'totalSurveyBuildings' => $totalSurveyBuildings,
                        'totalRatedBuildings' => $totalRatedBuildings,
                    ];
                }
            );

            $conditionCounts = $surveySummary['conditionCounts'];
            $totalSurveyBuildings = $surveySummary['totalSurveyBuildings'];
            $totalRatedBuildings = $surveySummary['totalRatedBuildings'];
        } catch (\Throwable $e) {

            logger()->error('Gagal mengambil data kondisi bangunan', [
                'message' => $e->getMessage(),
            ]);

            $conditionCounts = array_fill_keys(
                array_keys($conditionDefinitions),
                0
            );

            $totalSurveyBuildings = 0;
            $totalRatedBuildings = 0;

            $surveyError = 'Data kondisi bangunan gagal dimuat.';
        }


        // ==========================================
        // 4. FORMAT DATA UNTUK BLADE
        // ==========================================

        $buildingConditionSummary = [];

        foreach ($conditionDefinitions as $key => $definition) {

            $count = $conditionCounts[$key];

            $percentage = $totalRatedBuildings > 0
                ? ($count / $totalRatedBuildings) * 100
                : 0;

            $buildingConditionSummary[] = [
                'key' => $key,
                'label' => $definition['label'],
                'count' => $count,
                'percentage' => round($percentage, 1),
                'tone' => $definition['tone'],
            ];
        }
        // dd([
        //     'dashboard' => $dashboard,
        //     'buildingConditionSummary' => $buildingConditionSummary,
        //     'totalSurveyBuildings' => $totalSurveyBuildings,
        //     'totalRatedBuildings' => $totalRatedBuildings,
        //     'surveyError' => $surveyError,
        // ]);
        // dd($dashboard['irrigation_summary']);
        // ==========================================
        // 5. KIRIM DATA KE VIEW
        // ==========================================

        return view('frontend.pages.home', compact(
            'dashboard',
            'buildingConditionSummary',
            'totalSurveyBuildings',
            'totalRatedBuildings',
            'surveyError'
        ));
    }

    public function login(): View
    {
        return view('frontend.pages.login');
    }

    public function peta(): View
    {
        return view('frontend.pages.peta');
    }
    public function peta360()
    {
        $maps = Maps::get();

        return view('frontend.pages.tigaenampuluh', compact('maps'));
    }
}
