<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ClientResource;
use App\Http\Resources\CommentResource;
use App\Http\Resources\OrderResource;
use App\Models\Client;
use App\Models\Label;
use App\Models\Order;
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

        return ClientResource::collection($clients);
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
        $client->load(['orders', 'tags', 'comments', 'labels']);

        return (new ClientResource($client))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Client $client)
    {
        $client->load(['orders.comments', 'orders.client', 'orders.labels', 'tags', 'comments', 'labels']);

        return new ClientResource($client);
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
        $client->load(['orders', 'tags', 'comments', 'labels']);

        return new ClientResource($client);
    }

    public function destroy(Client $client)
    {
        $client->delete();

        return response()->noContent();
    }

    public function addOrder(Request $request, Client $client)
    {
        $validated = $request->validate([
            'number' => ['required', 'string', 'max:255'],
            'total'  => ['required', 'numeric', 'min:0'],
        ]);

        $order = $client->orders()->create($validated);
        $order->load(['client', 'comments', 'labels']);

        return (new OrderResource($order))
            ->response()
            ->setStatusCode(201);
    }

    public function addComment(Request $request, Client $client)
    {
        $validated = $request->validate([
            'body' => ['required', 'string'],
        ]);

        $comment = $client->comments()->create($validated);

        return (new CommentResource($comment))
            ->response()
            ->setStatusCode(201);
    }

    public function attachLabel(Client $client, Label $label)
    {
        $client->labels()->syncWithoutDetaching([$label->id]);
        $client->load('labels');

        return new ClientResource($client);
    }
}
