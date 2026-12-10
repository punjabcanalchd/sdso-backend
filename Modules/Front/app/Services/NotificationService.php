<?php

namespace Modules\Front\Services;

use App\Models\NoticeboardTemplate;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Modules\Front\Repositories\NotificationRepository;
use Modules\Front\Support\UrlIdCodec;

class NotificationService
{
    protected NotificationRepository $notificationRepository;

    public function __construct(NotificationRepository $notificationRepository)
    {
        $this->notificationRepository = $notificationRepository;
    }

    /**
     * Get active notifications / announcements, optionally filtered by category.
     */
    public function getNotifications(?int $limit = 10, ?int $categoryId = null)
    {
        $notices = $this->notificationRepository->getActiveNotices($limit, $categoryId);
   
        return $notices->map(function ($item) {
            return $this->formatNotice($item);
        });
    }

    /**
     * Get category tabs for the home noticeboard.
     */
    public function getNoticeBoardTabs()
    {
        $categories = $this->notificationRepository->getHomeCategories();

        return $categories->map(function ($cat) {
            $enDesc = $cat->descriptions->firstWhere('language_id', 1);
            $pbDesc = $cat->descriptions->firstWhere('language_id', 2);

            $nameEn = $this->extractCategoryName($enDesc?->message, $cat->name);
            $namePb = $this->extractCategoryName($pbDesc?->message, '');

            $notices = $this->notificationRepository
                ->getNoticesByCategory($cat->template_id, 5)
                ->map(function ($item) {
                    return $this->formatNotice($item);
                });

            $encryptedId = UrlIdCodec::encode($cat->template_id);

            return [
                'id' => $cat->template_id,
                'public_id' => $cat->public_id,
                'encrypted_id' => $encryptedId,
                'name' => $nameEn ?: $cat->name,
                'name_pb' => $namePb,
                'route' => '/noticeboard/' . $encryptedId,
                'notices' => $notices,
            ];
        });
    }

    /**
     * Get active items for the news ticker (cached for high performance).
     * Get active items for the news ticker.
     */
    public function getTickerItems(?int $limit = 10, ?int $categoryId = null)
    {
        $limit = ($limit && $limit > 0) ? min($limit, 10) : 10;
        $catKey = $categoryId ?: 'all';

        return Cache::remember("front_ticker_{$limit}_{$catKey}", 300, function () use ($limit, $categoryId) {
            $notices = $this->notificationRepository->getActiveNotices(30, $categoryId);
        $notices = $this->notificationRepository->getActiveNotices(30, $categoryId);

            // Filter notices explicitly marked as Latest News
            $latest = $notices->filter(function ($item) {
                $en = $item->descriptions->firstWhere('language_id', 1);
                if ($en && str_starts_with(trim($en->message), '{')) {
                    $decoded = json_decode($en->message, true);
                    return !empty($decoded['is_latest_news']);
                }
                return false;
            });
        // Filter notices explicitly marked as Latest News
        $latest = $notices->filter(function ($item) {
            $en = $item->descriptions->firstWhere('language_id', 1);
            if ($en && str_starts_with(trim($en->message), '{')) {
                $decoded = json_decode($en->message, true);
                return !empty($decoded['is_latest_news']);
            }
            return false;
        });

            // Use notices marked as latest news, or fallback to active notices if none specifically marked
            $chosen = $latest->isNotEmpty() ? $latest->take($limit) : $notices->take($limit);
        // Use notices marked as latest news, or fallback to active notices if none specifically marked
        $chosen = $latest->isNotEmpty() ? $latest->take($limit) : $notices->take($limit);

            return $chosen->map(function ($item) {
                return $this->formatNotice($item);
            })->values();
        });
        return $chosen->map(function ($item) {
            return $this->formatNotice($item);
        })->values();
    }

    /**
     * Get noticeboard page data for controllers (replaces old noticeboard method logic).
     */
    public function getNoticeboardPageData(int $categoryId, int $languageId = 1)
    {
        $categoryData = $this->notificationRepository
            ->findActiveCategoryById($categoryId);

        if (!$categoryData) {
            return null;
        }

        // Get description for selected language
        $categoryDescription = $categoryData->descriptions
            ->firstWhere('language_id', $languageId);

        // Fallback to English
        if (!$categoryDescription) {
            $categoryDescription = $categoryData->descriptions
                ->firstWhere('language_id', 1);
        }

        $moduleMetaTitle = $this->extractCategoryName($categoryDescription?->message, $categoryData->name);

        $pagination = defined('website_pagination')
            ? website_pagination
            : 30;

        $noticeboardData = $this->notificationRepository
            ->getPaginatedNoticesByCategory($categoryId, $pagination);

        $notificationArray = [];

        foreach ($noticeboardData as $key => $value) {

            $description = $value->descriptions
                ->firstWhere('language_id', $languageId);
            $english = $value->descriptions
                ->firstWhere('language_id', 1);

            $parsedLang = $this->parseNoticeMessage($description?->message, $value->name ?? '');
            $parsedEn = $this->parseNoticeMessage($english?->message, $value->name ?? '');

            // Fallback chain for title
            $title = !empty($parsedLang['title'])
                ? $parsedLang['title']
                : (!empty($parsedEn['title']) ? $parsedEn['title'] : ($value->name ?? ''));

            // Fallback chain for description (HTML body)
            $htmlBody = !empty($parsedLang['description'])
                ? $parsedLang['description']
                : (!empty($parsedEn['description']) ? $parsedEn['description'] : '');

            $displayMessage = !empty($htmlBody) ? $htmlBody : $title;

            $notificationArray[$categoryId][$key] = [
                'id' => $value->template_id,
                'public_id' => $value->public_id,
                'title' => $title,
                'description' => $htmlBody,
                'message' => $displayMessage,
                'publish_date' => $value->publish_date,
                'upload_notice' => $value->upload_notice,
                'file_url' => $value->upload_notice ? asset('uploads/' . $value->upload_notice) : null,
            ];
        }

        if ($categoryData) {
            $categoryData->setAttribute('encrypted_id', UrlIdCodec::encode($categoryData->template_id));
        }

        $bannerUrl = $this->resolveDefaultBannerUrl();

        return [
            'noticeboard_data' => $noticeboardData,
            'notificationarray' => $notificationArray,
            'cid' => $categoryId,
            'category_data' => $categoryData,
            'module_meta_title' => $moduleMetaTitle,
            'banner_url' => $bannerUrl,
        ];
    }

    /**
     * Resolve default banner image URL from site settings when configured.
     */
    private function resolveDefaultBannerUrl(): ?string
    {
        $raw = Setting::whereIn('config_key', ['website_default_banner', 'default_page_banner'])
            ->pluck('config_value', 'config_key');

        $path = $raw->get('website_default_banner') ?: $raw->get('default_page_banner');
        if (empty($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $clean = ltrim($path, '/');

        return str_starts_with($clean, 'uploads/') ? asset($clean) : asset('uploads/' . $clean);
    }

    /**
     * Find specific notice by ID and Language using repository.
     */
    public function getNoticeByIdAndLanguage($id, $languageId)
    {
        return $this->notificationRepository->findByIdAndLanguage($id, $languageId);
    }

    /**
     * Format a NoticeboardTemplate model into a normalized array payload.
     */
    public function formatNotice(NoticeboardTemplate $item): array
    {
        $english = $item->descriptions->firstWhere('language_id', 1);
        $punjabi = $item->descriptions->firstWhere('language_id', 2);

        $englishData = $this->parseNoticeMessage($english?->message, $item->name ?? '');
        $punjabiData = $this->parseNoticeMessage($punjabi?->message, '');

        $titleEn = !empty($englishData['title']) ? $englishData['title'] : ($item->name ?: '');
        $titlePb = !empty($punjabiData['title']) ? $punjabiData['title'] : '';

        $descriptionEn = !empty($englishData['description']) ? $englishData['description'] : '';
        $descriptionPb = !empty($punjabiData['description']) ? $punjabiData['description'] : '';

        $isNew = false;
        if (!empty($item->publish_date)) {
            $publishDate = Carbon::parse($item->publish_date);
            $isNew = $publishDate->gte(Carbon::now()->subDays(30));
        }

        $fileUrl = $item->upload_notice ? asset('uploads/' . $item->upload_notice) : null;

        return [
            'id' => $item->template_id,
            'title' => $titleEn ?: $item->name,
            'title_pb' => $titlePb,
            'description' => $descriptionEn,
            'description_pb' => $descriptionPb,
            'date' => $item->publish_date ? Carbon::parse($item->publish_date)->format('d M Y') : ($item->created_at ? $item->created_at->format('d M Y') : ''),
            'raw_date' => $item->publish_date,
            'isNew' => $isNew,
            'file_url' => $fileUrl,
            'url' => $fileUrl ?: '/notice',
            'external' => (bool)$fileUrl,
            'category_id' => $item->category_name,
            'category_name' => $item->category?->name ?? '',
        ];
    }

    /**
     * Parse notice description JSON or plain string.
     */
    private function parseNoticeMessage(?string $message, string $defaultTitle = ''): array
    {
        if (empty($message)) {
            return [
                'title' => $defaultTitle,
                'description' => '',
            ];
        }

        $trimmed = trim($message);
        if (str_starts_with($trimmed, '{')) {
            $data = json_decode($trimmed, true);
            if (is_array($data)) {
                $title = !empty($data['title']) ? $data['title'] : $defaultTitle;
                $desc = $data['description'] ?? '';
                return [
                    'title' => $title,
                    'description' => $desc,
                ];
            }
        }

        return [
            'title' => $message,
            'description' => $message,
        ];
    }

    /**
     * Extract localized category name from stored JSON payload or plain string.
     */
    private function extractCategoryName(?string $message, string $default): string
    {
        if (empty($message)) {
            return $default;
        }

        if (str_starts_with(trim($message), '{')) {
            $data = json_decode($message, true);
            if (is_array($data) && !empty($data['n'])) {
                return $data['n'];
            }
        }

        return $message;
    }

    /**
     * Decode stored category description payload (JSON or plain string).
     */
    private function decodeCategoryPayload(?string $message, string $defaultName = ''): array
    {
        if (empty($message)) {
            return [
                'name'         => $defaultName,
                'external_url' => '',
                'sort_order'   => null,
                'access_type'  => null,
            ];
        }

        $trimmed = trim($message);
        if (str_starts_with($trimmed, '{')) {
            $data = json_decode($trimmed, true);
            if (is_array($data)) {
                return [
                    'name'         => !empty($data['n']) ? $data['n'] : (!empty($data['name']) ? $data['name'] : $defaultName),
                    'external_url' => $data['u'] ?? $data['external_url'] ?? '',
                    'sort_order'   => isset($data['s']) ? (int) $data['s'] : (isset($data['sort_order']) ? (int) $data['sort_order'] : null),
                    'access_type'  => $data['a'] ?? $data['access_type'] ?? null,
                ];
            }
        }

        return [
            'name'         => $message ?: $defaultName,
            'external_url' => '',
            'sort_order'   => null,
            'access_type'  => null,
        ];
    }

    /**
     * Get formatted, localized Important Links for the home page sidebar.
     */
    public function getImportantLinkOnHomePage(int $languageId = 1)
    {
        $isPb = ($languageId === 2);
        $langCode = $isPb ? 'pb' : 'en';
        $categories = $this->notificationRepository->getSideBarCatdata($languageId);

        return $categories->map(function ($cat) use ($isPb, $langCode) {
            $enDesc = $cat->descriptions->firstWhere('language_id', 1);
            $pbDesc = $cat->descriptions->firstWhere('language_id', 2);

            $enPayload = $this->decodeCategoryPayload($enDesc?->message, $cat->name ?? '');
            $pbPayload = $this->decodeCategoryPayload($pbDesc?->message, '');

            $nameEn = $enPayload['name'] ?: ($cat->name ?? '');
            $namePb = $pbPayload['name'] ?: '';
            $displayName = $isPb ? ($namePb ?: $nameEn) : ($nameEn ?: $namePb);

            $externalUrl = trim((string) ($enPayload['external_url'] ?: $pbPayload['external_url'] ?: ''));
            $sortOrder = $enPayload['sort_order'] ?? $cat->template_id;
            $rawAccess = $cat->access_type ?? $enPayload['access_type'] ?? 1;
            $isPublic = in_array($rawAccess, [null, 1, '1', 'public'], true);

            $encryptedId = UrlIdCodec::encode($cat->template_id);
            $isExternal = false;
            $url = "/noticeboard/{$langCode}/{$encryptedId}";
            if ($externalUrl !== '') {
                $resolved = UrlIdCodec::resolveLink($externalUrl, $langCode);
                $isExternal = $resolved['external'];
                $url = $resolved['url'];
            }

            return [
                'template_id'          => $cat->template_id,
                'public_id'            => $cat->public_id,
                'encrypted_id'         => $encryptedId,
                'name'                 => $displayName,
                'name_en'              => $nameEn,
                'name_pb'              => $namePb,
                'url'                  => $url,
                'external_url'         => $externalUrl ?: null,
                'external'             => $isExternal,
                'sort_order'           => (int) $sortOrder,
                'access_type'          => $isPublic ? 1 : 2,
                'status'               => (bool) $cat->status,
                'display_on_home_page' => (bool) $cat->display_on_home_page,
            ];
        })
        ->filter(fn ($item) => $item['access_type'] === 1)
        ->sortBy([
            ['sort_order', 'asc'],
            ['template_id', 'asc'],
        ])
        ->values();
    }
}