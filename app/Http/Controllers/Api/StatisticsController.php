<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\StatisticsRequest;
use App\Services\StatisticsService;
use App\Support\ApiResponse;
class StatisticsController extends Controller
{
    public function __construct(private StatisticsService $statistics)
    {
    }
    public function index(StatisticsRequest $request)
    {
        return ApiResponse::success(
            $this->statistics->summary($request->input('from'), $request->input('to')),
            'Statistics'
        );
    }
}
