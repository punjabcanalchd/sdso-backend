<?php

namespace Modules\Front\Http\Controllers;



use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;
use Modules\Front\Services\PageService;

class PageController extends Controller
{
    public function __construct(
        private PageService $pageService
    ) {}

    /**
     * Get a single page by encrypted page ID and language.
     */
    public function show(string $language = 'en', string $pageId): JsonResponse {
        try {
            // Validate language
            if (!in_array($language, ['en', 'pb'], true)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid language.',
                    'data' => null,
                ], 400);
            }

            // Decrypt page ID
            $decryptedPageId = Crypt::decryptString($pageId);

            // Validate decrypted ID
            if (!ctype_digit($decryptedPageId) || (int) $decryptedPageId <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid page ID.',
                    'data' => null,
                ], 400);
            }

            // Fetch page using actual numeric ID
            $page = $this->pageService->getPageByIdAndLanguage(
                (int) $decryptedPageId,
                $language
            );

            if (!$page) {
                return response()->json([
                    'success' => false,
                    'message' => 'Page not found for the selected language.',
                    'data' => null,
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Page retrieved successfully.',
                'data' => $page,
            ], 200);

        } catch (DecryptException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid encrypted page ID.',
                'data' => null,
            ], 400);
        }
    }
}
