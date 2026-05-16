<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Interaction;
use App\Models\User;
use Illuminate\Http\Request;

class InteractionController extends Controller
{
    public function index(Request $request)
    {
        $query = Interaction::with(['user', 'client', 'deal']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('client', function ($cq) use ($search) {
                    $cq->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('deal', function ($dq) use ($search) {
                    $dq->where('title', 'like', "%{$search}%");
                })
                ->orWhereHas('user', function ($uq) use ($search) {
                    $uq->where('name', 'like', "%{$search}%");
                });
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('employee_id')) {
            $query->where('user_id', $request->employee_id);
        }

        $interactions = $query->latest('interaction_date')->paginate(10);
        $employees = User::where('role', 'employee')->get();

        return view('admin.interactions.index', compact('interactions', 'employees'));
    }

    public function create()
    {
        $clients = \App\Models\Client::all();
        $deals = \App\Models\Deal::all();
        return view('admin.interactions.create', compact('clients', 'deals'));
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

        return redirect()->route('admin.interactions.index')
            ->with('success', 'Interaction logged successfully.');
    }

    public function edit(Interaction $interaction)
    {
        $clients = \App\Models\Client::all();
        $deals = \App\Models\Deal::all();
        return view('admin.interactions.edit', compact('interaction', 'clients', 'deals'));
    }

    public function update(Request $request, Interaction $interaction)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'deal_id' => 'nullable|exists:deals,id',
            'type' => 'required|in:call,email,meeting,other',
            'description' => 'required|string',
            'interaction_date' => 'required|date',
        ]);

        $interaction->update($validated);

        return redirect()->route('admin.interactions.index')
            ->with('success', 'Interaction updated successfully.');
    }

    public function destroy(Interaction $interaction)
    {
        $interaction->delete();
        return redirect()->route('admin.interactions.index')->with('success', 'Interaction deleted successfully.');
    }
}
