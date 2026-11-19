<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CommentResource;
use App\Http\Resources\OrderResource;
use App\Models\Label;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::query()
            ->when($request->filled('client_id'), fn ($query) => $query->forClient((int) $request->client_id))
            ->when($request->filled('number'), fn ($query) => $query->numberLike($request->string('number')->toString()))
            ->when($request->filled('total_from') && $request->filled('total_to'), fn ($query) => $query->totalBetween((float) $request->total_from, (float) $request->total_to))
            ->when($request->filled('total_above') && !$request->filled('total_from'), fn ($query) => $query->totalAbove((float) $request->total_above))
            ->with(['client', 'comments', 'labels'])
            ->latest('id')
            ->get();

        return OrderResource::collection($orders);
    }

    public function show(Order $order)
    {
        $order->load(['client', 'comments', 'labels']);

        return new OrderResource($order);
    }

    public function addComment(Request $request, Order $order)
    {
        $validated = $request->validate([
            'body' => ['required', 'string'],
        ]);

        $comment = $order->comments()->create($validated);

        return (new CommentResource($comment))
            ->response()
            ->setStatusCode(201);
    }

    public function attachLabel(Order $order, Label $label)
    {
        $order->labels()->syncWithoutDetaching([$label->id]);
        $order->load('labels');

        return new OrderResource($order);
    }
}
