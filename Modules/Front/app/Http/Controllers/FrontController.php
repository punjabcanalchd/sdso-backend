<?php

namespace Modules\Front\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Front\Services\FrontService;
use App\Enums\LanguageEnum;

class FrontController extends Controller
{
    public function __construct(
        private FrontService $frontService
    ) {}

    /**
     * Get dynamic front configuration.
     */

    public function sitemap(Request $request): JsonResponse
    {
        $languageId = (int) $request->input('language_id', LanguageEnum::DEFAULT->value);
        $data = $this->frontService->sitemap($languageId);

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }
}
