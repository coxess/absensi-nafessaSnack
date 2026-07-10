<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardService $dashboardService
    ) {
    }

    public function index(Request $request): View
    {
        if ($request->user()->role === 'admin') {
            return view('dashboard.admin', $this->dashboardService->getAdminDashboardData());
        }

        return view('dashboard.employee', $this->dashboardService->getEmployeeDashboardData($request->user()));
    }
}
