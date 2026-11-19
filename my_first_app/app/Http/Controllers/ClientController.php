<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Label;
use App\Models\Order;
use App\Models\Tag;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $clients = Client::query()
            ->when($request->filled('city'), fn ($query) => $query->city($request->string('city')->toString()))
            ->when($request->boolean('consented'), fn ($query) => $query->consented())
            ->when($request->filled('search'), fn ($query) => $query->search($request->string('search')->toString()))
            ->with(['orders', 'tags', 'comments', 'labels'])
            ->latest('id')
            ->get();

        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        $tags = Tag::orderBy('name')->get();

        return view('clients.create', compact('tags'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'city'      => ['required', 'string', 'max:255'],
            'consent'   => ['nullable', 'boolean'],
            'tag_ids'   => ['nullable', 'array'],
            'tag_ids.*' => ['integer', 'exists:tags,id'],
        ]);

        $validated['consent'] = $request->boolean('consent');

        $client = Client::create($validated);

        $client->tags()->sync($request->input('tag_ids', []));

        return redirect()->route('clients.index')->with('success', 'Клиент создан.');
    }

    public function show(Client $client)
    {
        $client->load(['orders.comments', 'orders.client', 'orders.labels', 'tags', 'comments', 'labels']);
        $labels = Label::orderBy('name')->get();

        return view('clients.show', compact('client', 'labels'));
    }

    public function edit(Client $client)
    {
        $tags = Tag::orderBy('name')->get();
        $client->load('tags');

        return view('clients.edit', compact('client', 'tags'));
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'city'      => ['required', 'string', 'max:255'],
            'consent'   => ['nullable', 'boolean'],
            'tag_ids'   => ['nullable', 'array'],
            'tag_ids.*' => ['integer', 'exists:tags,id'],
        ]);

        $validated['consent'] = $request->boolean('consent');

        $client->update($validated);

        $client->tags()->sync($request->input('tag_ids', []));

        return redirect()->route('clients.index')->with('success', 'Клиент обновлён.');
    }

    public function destroy(Client $client)
    {
        $client->delete();

        return redirect()->route('clients.index')->with('success', 'Клиент удалён.');
    }

    public function addOrder(Request $request, Client $client)
    {
        $validated = $request->validate([
            'number' => ['required', 'string', 'max:255'],
            'total'  => ['required', 'numeric', 'min:0'],
        ]);

        $client->orders()->create($validated);

        return redirect()->route('clients.show', $client);
    }

    public function addCommentToClient(Request $request, Client $client)
    {
        $validated = $request->validate([
            'body' => ['required', 'string'],
        ]);

        $client->comments()->create($validated);

        return back();
    }

    public function addCommentToOrder(Request $request, Order $order)
    {
        $validated = $request->validate([
            'body' => ['required', 'string'],
        ]);

        $order->comments()->create($validated);

        return back();
    }

    public function attachLabelToClient(Client $client, Label $label)
    {
        $client->labels()->syncWithoutDetaching([$label->id]);

        return back();
    }

    public function attachLabelToOrder(Order $order, Label $label)
    {
        $order->labels()->syncWithoutDetaching([$label->id]);

        return back();
    }
}
