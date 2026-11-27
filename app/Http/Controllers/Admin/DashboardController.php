<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DashboardMetrics;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request, DashboardMetrics $metrics)
    {
        $period = (int) $request->query('period', 30);
        $data = $metrics->for($period);

        return view('admin.dashboard', [
            'm' => $data,
            'periods' => DashboardMetrics::PERIODS,
        ]);
    }
}
