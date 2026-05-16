<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Deal;
use App\Models\Interaction;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_employees' => User::where('role', 'employee')->count(),
            'total_clients' => Client::count(),
            'total_deals' => Deal::count(),
            'deals_won' => Deal::where('status', 'won')->count(),
            'deals_lost' => Deal::where('status', 'lost')->count(),
            'total_interactions' => Interaction::count(),
        ];

        $recent_interactions = Interaction::with(['user', 'client'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_interactions'));
    }
}
