<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = Client::where('user_id', auth()->id());

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%");
            });
        }

        $clients = $query->latest()->paginate(10);

        return view('employee.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('employee.clients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|regex:/^[a-zA-Z\s]+$/',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20|regex:/^[0-9]+$/',
            'company' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
        ], [
            'name.regex' => 'The name must only contain letters and spaces.',
            'phone.regex' => 'The phone number must only contain numbers.',
        ]);

        $validated['user_id'] = auth()->id();

        Client::create($validated);

        return redirect()->route('employee.clients.index')
            ->with('success', 'Client created successfully.');
    }

    public function show(Client $client)
    {
        // Ensure employee can only see their own clients
        if ($client->user_id !== auth()->id()) {
            abort(403);
        }

        $client->load(['deals', 'interactions' => function ($query) {
            $query->latest('interaction_date')->take(5);
        }]);

        return view('employee.clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        if ($client->user_id !== auth()->id()) {
            abort(403);
        }

        return view('employee.clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        if ($client->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255|regex:/^[a-zA-Z\s]+$/',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20|regex:/^[0-9]+$/',
            'company' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
        ], [
            'name.regex' => 'The name must only contain letters and spaces.',
            'phone.regex' => 'The phone number must only contain numbers.',
        ]);

        $client->update($validated);

        return redirect()->route('employee.clients.index')
            ->with('success', 'Client updated successfully.');
    }

    public function destroy(Client $client)
    {
        if ($client->user_id !== auth()->id()) {
            abort(403);
        }

        $client->delete();

        return redirect()->route('employee.clients.index')
            ->with('success', 'Client deleted successfully.');
    }
}
