<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected DashboardService $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    
    public function getTotalCustomers() : JsonResponse
    {
        $data = $this->dashboardService->getTotalCustomers();
        return response()->json(compact('data'));
    }
}
