<?php

namespace Modules\Front\Http\Controllers;



use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\JsonResponse;
use Modules\Front\Services\PageService;
use Modules\Front\Support\UrlIdCodec;

class PageController extends Controller
{
    public function __construct(
        private PageService $pageService
    ) {}

    /**
     * Get a single page by encrypted/public page ID and language.
     */
    public function show(string $language, string $pageId): JsonResponse
    {
        $language = strtolower(trim($language));

        if (!in_array($language, ['en', 'pb'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid language.',
                'data' => null,
            ], 400);
        }

        $resolvedPageId = UrlIdCodec::decodePositiveInt($pageId);

        if ($resolvedPageId === null) {
            if (is_numeric($pageId) && (int) $pageId > 0) {
                $resolvedPageId = (int) $pageId;
            } else {
                $model = Page::findByPublicId(trim($pageId));
                $resolvedPageId = $model ? (int) $model->page_id : null;
            }
        }

        if (!$resolvedPageId || $resolvedPageId <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid encrypted page ID.',
                'data' => null,
            ], 400);
        }

        $page = $this->pageService->getPageByIdAndLanguage(
            $resolvedPageId,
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
    }
}
