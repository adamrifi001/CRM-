<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Deal;
use App\Models\Client;
use Illuminate\Http\Request;

class DealController extends Controller
{
    public function index(Request $request)
    {
        $query = Deal::where('user_id', auth()->id())->with('client');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhereHas('client', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $deals = $query->latest()->paginate(10);

        return view('employee.deals.index', compact('deals'));
    }

    public function create()
    {
        $clients = Client::where('user_id', auth()->id())->orderBy('name')->get();
        return view('employee.deals.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'status' => 'required|in:new,in_progress,won,lost',
            'expected_close_date' => 'nullable|date',
        ]);

        $validated['user_id'] = auth()->id();

        Deal::create($validated);

        return redirect()->route('employee.deals.index')
            ->with('success', 'Deal created successfully.');
    }

    public function show(Deal $deal)
    {
        if ($deal->user_id !== auth()->id()) {
            abort(403);
        }

        $deal->load(['client', 'interactions' => function ($query) {
            $query->latest('interaction_date');
        }]);

        return view('employee.deals.show', compact('deal'));
    }

    public function edit(Deal $deal)
    {
        if ($deal->user_id !== auth()->id()) {
            abort(403);
        }

        $clients = Client::where('user_id', auth()->id())->orderBy('name')->get();
        return view('employee.deals.edit', compact('deal', 'clients'));
    }

    public function update(Request $request, Deal $deal)
    {
        if ($deal->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'status' => 'required|in:new,in_progress,won,lost',
            'expected_close_date' => 'nullable|date',
        ]);

        $deal->update($validated);

        return redirect()->route('employee.deals.index')
            ->with('success', 'Deal updated successfully.');
    }

    public function destroy(Deal $deal)
    {
        if ($deal->user_id !== auth()->id()) {
            abort(403);
        }

        $deal->delete();

        return redirect()->route('employee.deals.index')
            ->with('success', 'Deal deleted successfully.');
    }
}
