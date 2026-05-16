<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Deal;
use App\Models\User;
use Illuminate\Http\Request;

class DealController extends Controller
{
    public function index(Request $request)
    {
        $query = Deal::with(['user', 'client']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhereHas('client', function($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('user', function($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('employee_id')) {
            $query->where('user_id', $request->employee_id);
        }

        $deals = $query->latest()->paginate(10);
        $employees = User::where('role', 'employee')->get();

        return view('admin.deals.index', compact('deals', 'employees'));
    }

    public function create()
    {
        $clients = \App\Models\Client::orderBy('name')->get();
        $employees = User::where('role', 'employee')->orderBy('name')->get();
        return view('admin.deals.create', compact('clients', 'employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'status' => 'required|in:new,in_progress,won,lost',
            'client_id' => 'required|exists:clients,id',
            'user_id' => 'required|exists:users,id',
            'expected_close_date' => 'nullable|date',
        ]);

        Deal::create($validated);

        return redirect()->route('admin.deals.index')->with('success', 'Deal created successfully.');
    }

    public function show(Deal $deal)
    {
        $deal->load(['user', 'client', 'interactions' => function ($query) {
            $query->latest('interaction_date');
        }]);
        return view('admin.deals.show', compact('deal'));
    }

    public function edit(Deal $deal)
    {
        $clients = \App\Models\Client::orderBy('name')->get();
        $employees = User::where('role', 'employee')->orderBy('name')->get();
        return view('admin.deals.edit', compact('deal', 'clients', 'employees'));
    }

    public function update(Request $request, Deal $deal)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'status' => 'required|in:new,in_progress,won,lost',
            'client_id' => 'required|exists:clients,id',
            'user_id' => 'required|exists:users,id',
            'expected_close_date' => 'nullable|date',
        ]);

        $deal->update($validated);

        return redirect()->route('admin.deals.index')->with('success', 'Deal updated successfully.');
    }

    public function destroy(Deal $deal)
    {
        $deal->delete();
        return redirect()->route('admin.deals.index')->with('success', 'Deal deleted successfully.');
    }
}
