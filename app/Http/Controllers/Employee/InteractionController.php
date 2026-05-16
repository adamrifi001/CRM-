<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Interaction;
use App\Models\Client;
use App\Models\Deal;
use Illuminate\Http\Request;

class InteractionController extends Controller
{
    public function index(Request $request)
    {
        $query = Interaction::where('user_id', auth()->id())->with(['client', 'deal']);

        // Search in description or client name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('client', function ($cq) use ($search) {
                    $cq->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('deal', function ($dq) use ($search) {
                    $dq->where('title', 'like', "%{$search}%");
                });
            });
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $interactions = $query->latest('interaction_date')->paginate(15);

        return view('employee.interactions.index', compact('interactions'));
    }

    public function create()
    {
        $clients = Client::where('user_id', auth()->id())->orderBy('name')->get();
        $deals = Deal::where('user_id', auth()->id())->latest()->get();
        return view('employee.interactions.create', compact('clients', 'deals'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'deal_id' => 'nullable|exists:deals,id',
            'type' => 'required|in:call,email,meeting,other',
            'description' => 'required|string',
            'interaction_date' => 'required|date',
        ]);

        $validated['user_id'] = auth()->id();

        Interaction::create($validated);

        return redirect()->route('employee.interactions.index')
            ->with('success', 'Interaction logged successfully.');
    }

    public function show(Interaction $interaction)
    {
        if ($interaction->user_id !== auth()->id()) {
            abort(403);
        }

        return view('employee.interactions.show', compact('interaction'));
    }

    public function edit(Interaction $interaction)
    {
        if ($interaction->user_id !== auth()->id()) {
            abort(403);
        }

        $clients = Client::where('user_id', auth()->id())->orderBy('name')->get();
        $deals = Deal::where('user_id', auth()->id())->latest()->get();
        return view('employee.interactions.edit', compact('interaction', 'clients', 'deals'));
    }

    public function update(Request $request, Interaction $interaction)
    {
        if ($interaction->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'deal_id' => 'nullable|exists:deals,id',
            'type' => 'required|in:call,email,meeting,other',
            'description' => 'required|string',
            'interaction_date' => 'required|date',
        ]);

        $interaction->update($validated);

        return redirect()->route('employee.interactions.index')
            ->with('success', 'Interaction updated successfully.');
    }

    public function destroy(Interaction $interaction)
    {
        if ($interaction->user_id !== auth()->id()) {
            abort(403);
        }

        $interaction->delete();

        return redirect()->route('employee.interactions.index')
            ->with('success', 'Interaction deleted successfully.');
    }
}
