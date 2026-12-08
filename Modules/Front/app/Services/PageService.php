<?php

namespace Modules\Front\Services;

use Modules\Front\Repositories\PageRepository;
use Modules\Admin\Repositories\SettingRepository;
use Illuminate\Support\Facades\Crypt;

class PageService
{
    protected PageRepository $pageRepository;
    protected SettingRepository $settingRepository;

    public function __construct(
        PageRepository $pageRepository,
        SettingRepository $settingRepository
    ) {
        $this->pageRepository = $pageRepository;
        $this->settingRepository = $settingRepository;
    }

    /**
     * Get page details by page ID and language.
     */
    public function getPageByIdAndLanguage(
        int $pageId,
        string $language = 'en'
    ): ?array {

        // Convert language code into language ID
        $languageId = match ($language) {
            'en' => 1,
            'pb' => 2,
            default => 1,
        };

        // Get active page
        $page = $this->pageRepository->findActivePageById($pageId);

        if (!$page) {
            return null;
        }

        // Get language-specific description
        $description = $this->pageRepository->findPageDescription(
            $pageId,
            $languageId
        );

        // Fallback to English
        if (!$description && $languageId !== 1) {
            $description = $this->pageRepository->findPageDescription(
                $pageId,
                1
            );
        }

        if (!$description) {
            return null;
        }

        return [
            'page_id'          => $page->page_id,
            'encrypted_id'     => Crypt::encryptString((string) $page->page_id),
            'page_banner'      => $page->page_banner,
            'slug'             => $page->slug,
            'page_type'        => $page->page_type,
            'title'            => $description->title,
            'description'      => $description->description,
            'meta_title'       => $description->meta_title,
            'meta_description' => $description->meta_description,
            'meta_keyword'     => $description->meta_keyword,
        ];
    }

    /**
     * Get website index text page according to language.
     */
    public function getIndexTextPage(string $language = 'en'): ?array
    {
        $pageId = $this->settingRepository->getValue(
            'website_index_text_page_id'
        );

        if (empty($pageId) || !is_numeric($pageId)) {
            return null;
        }

        return $this->getPageByIdAndLanguage(
            (int) $pageId,
            $language
        );
    }
}
