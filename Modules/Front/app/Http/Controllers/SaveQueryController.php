<?php

namespace Modules\Front\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Modules\Front\Services\SaveQueryService;

class SaveQueryController extends Controller
{
    protected SaveQueryService $service;

    public function __construct(SaveQueryService $service)
    {
        $this->service = $service;
    }

    /**
     * Submit user query.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'mobile' => 'required|string|max:15',
            'subject' => 'nullable|string|max:255',
             'address' => 'nullable|string',
            'details' => 'nullable|string',
        ]);

        $query = $this->service->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Your query has been submitted successfully.',
            'data' => $query,
        ], 201);
    }
}