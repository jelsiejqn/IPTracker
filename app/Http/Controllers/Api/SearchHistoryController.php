<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SearchHistory;

class SearchHistoryController extends Controller
{
    public function index(Request $request)
    {
        $histories = $request->user()
            ->searchHistories()
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($histories);
    }

    public function store(Request $request)
    {
        $request->validate([
            'ip_address' => 'required|string',
            'city' => 'nullable|string',
            'region' => 'nullable|string',
            'country' => 'nullable|string',
            'loc' => 'nullable|string',
        ]);

        $history = $request->user()->searchHistories()->create([
            'ip_address' => $request->ip_address,
            'city' => $request->city,
            'region' => $request->region,
            'country' => $request->country,
            'loc' => $request->loc,
        ]);

        return response()->json($history, 201);
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:search_histories,id'
        ]);

        $request->user()
            ->searchHistories()
            ->whereIn('id', $request->ids)
            ->delete();

        return response()->json([
            'message' => 'Histories deleted successfully'
        ]);
    }
}
