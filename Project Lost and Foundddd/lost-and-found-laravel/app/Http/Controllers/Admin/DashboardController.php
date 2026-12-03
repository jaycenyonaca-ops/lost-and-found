<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'all' => Report::count(),
            'opened' => Report::where('status', Report::STATUS_OPENED)->count(),
            'resolved' => Report::where('status', Report::STATUS_RESOLVED)->count(),
            'lost' => Report::where('type', Report::TYPE_LOST)->count(),
            'found' => Report::where('type', Report::TYPE_FOUND)->count(),
        ];

        $latestReports = Report::latest()->take(8)->get();

        return view('admin.dashboard', compact('stats', 'latestReports'));
    }
}
