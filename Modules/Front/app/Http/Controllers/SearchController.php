<?php

namespace Modules\Front\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Front\Services\SearchService;

class SearchController extends Controller
{
    public function __construct(
        private SearchService $searchService
    ) {}

    /**
     * Search public CMS pages, noticeboard entries, categories, gallery items, and navigation links.
     */
    public function index(Request $request, ?string $language = null): JsonResponse
    {
        $resolvedLanguage = $language ?: (string) $request->get('lang', 'en');
        $query = (string) $request->get('q', '');
        $type = $request->filled('type') ? (string) $request->get('type') : null;

        $data = $this->searchService->search($query, $resolvedLanguage, $type);

        return response()->json([
            'success' => true,
            'message' => 'Search completed successfully.',
            'data'    => $data,
        ], 200);
    }
}
