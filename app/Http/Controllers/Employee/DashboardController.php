<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'total_clients' => $user->clients()->count(),
            'total_deals' => $user->deals()->count(),
            'deals_won' => $user->deals()->where('status', 'won')->count(),
            'deals_lost' => $user->deals()->where('status', 'lost')->count(),
            'total_interactions' => $user->interactions()->count(),
        ];

        $recentInteractions = $user->interactions()
            ->with(['client', 'deal'])
            ->latest('interaction_date')
            ->take(6)
            ->get();

        return view('employee.dashboard', compact('stats', 'recentInteractions'));
    }
}
