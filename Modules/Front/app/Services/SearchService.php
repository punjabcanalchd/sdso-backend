<?php

namespace Modules\Front\Services;

use App\Models\NoticeboardTemplate;
use Carbon\Carbon;
use Modules\Front\Repositories\SearchRepository;
use Modules\Front\Support\UrlIdCodec;

class SearchService
{
    public function __construct(
        private SearchRepository $searchRepository
    ) {}

    /**
     * Perform a unified public search across pages, notices, links, gallery, and portal sections.
     */
    public function search(string $rawQuery, string $language = 'en', ?string $type = null): array
    {
        $lang = strtolower(trim($language)) === 'pb' ? 'pb' : 'en';
        $languageId = $lang === 'pb' ? 2 : 1;
        $query = trim(preg_replace('/\s+/u', ' ', $rawQuery) ?? '');
        $normalizedType = $this->normalizeTypeFilter($type);

        if ($query === '') {
            return $this->emptyPayload($query, $lang, $normalizedType);
        }

        $terms = $this->extractTerms($query);
        if (empty($terms)) {
            return $this->emptyPayload($query, $lang, $normalizedType);
        }

        $allResults = array_merge(
            $this->collectPageResults($query, $terms, $lang, $languageId),
            $this->collectNoticeResults($query, $terms, $lang, $languageId),
            $this->collectCategoryResults($query, $terms, $lang, $languageId),
            $this->collectGalleryResults($query, $terms, $lang, $languageId),
            $this->collectNavigationResults($query, $terms, $lang, $languageId)
        );

        $deduped = $this->deduplicateAndSort($allResults);
        $counts = $this->buildTypeCounts($deduped);

        $filtered = $normalizedType === 'all'
            ? $deduped
            : array_values(array_filter($deduped, fn (array $item) => $item['type'] === $normalizedType));

        $results = array_map(function (array $item): array {
            unset($item['score']);
            return $item;
        }, array_slice($filtered, 0, 50));

        return [
            'query'       => $query,
            'language'    => $lang,
            'active_type' => $normalizedType,
            'total'       => count($deduped),
            'counts'      => $counts,
            'results'     => $results,
        ];
    }

    private function emptyPayload(string $query, string $lang, string $type): array
    {
        return [
            'query'       => $query,
            'language'    => $lang,
            'active_type' => $type,
            'total'       => 0,
            'counts'      => [
                'all'      => 0,
                'page'     => 0,
                'notice'   => 0,
                'category' => 0,
                'gallery'  => 0,
                'link'     => 0,
            ],
            'results'     => [],
        ];
    }

    private function normalizeTypeFilter(?string $type): string
    {
        $clean = strtolower(trim((string) ($type ?? 'all')));

        return in_array($clean, ['all', 'page', 'notice', 'category', 'gallery', 'link'], true)
            ? $clean
            : 'all';
    }

    /**
     * @return string[]
     */
    private function extractTerms(string $query): array
    {
        $parts = preg_split('/\s+/u', mb_strtolower($query, 'UTF-8'), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return array_slice(array_values(array_unique($parts)), 0, 6);
    }

    private function collectPageResults(string $query, array $terms, string $lang, int $languageId): array
    {
        $pages = $this->searchRepository->searchPages($terms);
        $typeLabel = $lang === 'pb' ? 'ਪੰਨਾ' : 'Page';
        $items = [];

        foreach ($pages as $page) {
            $primary = $page->descriptions->firstWhere('language_id', $languageId);
            $fallback = $page->descriptions->firstWhere('language_id', 1) ?? $page->descriptions->first();

            $title = $this->cleanText($primary?->title ?: $fallback?->title ?: $page->slug ?: '');
            if ($title === '') {
                continue;
            }

            $body = $this->cleanText($primary?->description ?: $fallback?->description ?: '');
            $meta = $this->cleanText(implode(' ', array_filter([
                $primary?->meta_title ?: $fallback?->meta_title,
                $primary?->meta_description ?: $fallback?->meta_description,
                $primary?->meta_keyword ?: $fallback?->meta_keyword,
                $page->slug,
            ])));

            $searchablePool = $this->cleanText(implode(' ', array_filter([
                $title,
                $body,
                $meta,
                $fallback?->title,
                $fallback?->description,
            ])));

            if (!$this->matchesAllTerms($searchablePool, $terms)) {
                continue;
            }

            $snippetSource = $body !== '' ? $body : $meta;
            $items[] = [
                'id'            => 'page-' . $page->page_id,
                'type'          => 'page',
                'type_label'    => $typeLabel,
                'title'         => $title,
                'snippet'       => $this->buildSnippet($snippetSource, $terms),
                'url'           => "/pages/{$lang}/" . UrlIdCodec::encode($page->page_id),
                'external'      => false,
                'category_name' => null,
                'category_url'  => null,
                'date'          => null,
                'score'         => $this->scoreMatch($query, $terms, $title, $searchablePool),
            ];
        }

        return $items;
    }

    private function collectNoticeResults(string $query, array $terms, string $lang, int $languageId): array
    {
        $notices = $this->searchRepository->searchNotices($terms);
        $typeLabel = $lang === 'pb' ? 'ਨੋਟਿਸ ਬੋਰਡ' : 'Noticeboard';
        $items = [];

        foreach ($notices as $notice) {
            if ($notice->category) {
                $catAccess = $notice->category->access_type ?? 1;
                if (!$notice->category->status || !in_array($catAccess, [null, 1, '1', 'public'], true)) {
                    continue;
                }
            }

            $enDesc = $notice->descriptions->firstWhere('language_id', 1);
            $pbDesc = $notice->descriptions->firstWhere('language_id', 2);

            $enParsed = $this->parseNoticeMessage($enDesc?->message, $notice->name ?? '');
            $pbParsed = $this->parseNoticeMessage($pbDesc?->message, '');

            $titleEn = $this->cleanText($enParsed['title'] ?: ($notice->name ?? ''));
            $titlePb = $this->cleanText($pbParsed['title']);
            $bodyEn = $this->cleanText($enParsed['description']);
            $bodyPb = $this->cleanText($pbParsed['description']);

            $title = $languageId === 2 ? ($titlePb ?: $titleEn) : ($titleEn ?: $titlePb);
            $body = $languageId === 2 ? ($bodyPb ?: $bodyEn) : ($bodyEn ?: $bodyPb);

            if ($title === '') {
                continue;
            }

            $catTitle = $this->resolveCategoryDisplayName($notice, $languageId);
            $searchablePool = $this->cleanText(implode(' ', array_filter([
                $titleEn,
                $titlePb,
                $bodyEn,
                $bodyPb,
                $notice->name,
                $catTitle,
            ])));

            if (!$this->matchesAllTerms($searchablePool, $terms)) {
                continue;
            }

            $fileUrl = $notice->upload_notice ? asset('uploads/' . ltrim($notice->upload_notice, '/')) : null;
            $categoryUrl = !empty($notice->category_name)
                ? "/noticeboard/{$lang}/" . UrlIdCodec::encode($notice->category_name)
                : null;

            $items[] = [
                'id'            => 'notice-' . $notice->template_id,
                'type'          => 'notice',
                'type_label'    => $typeLabel,
                'title'         => $title,
                'snippet'       => $this->buildSnippet($body !== '' ? $body : $catTitle, $terms),
                'url'           => $fileUrl ?: ($categoryUrl ?: $this->prefixRoute($lang, '/notice')),
                'external'      => (bool) $fileUrl,
                'category_name' => $catTitle !== '' ? $catTitle : null,
                'category_url'  => $categoryUrl,
                'date'          => $this->formatNoticeDate($notice),
                'score'         => $this->scoreMatch($query, $terms, $title, $searchablePool),
            ];
        }

        return $items;
    }

    private function collectCategoryResults(string $query, array $terms, string $lang, int $languageId): array
    {
        $categories = $this->searchRepository->searchCategories($terms);
        $typeLabel = $lang === 'pb' ? 'ਮਹੱਤਵਪੂਰਨ ਲਿੰਕ' : 'Important Link';
        $items = [];

        foreach ($categories as $cat) {
            $enDesc = $cat->descriptions->firstWhere('language_id', 1);
            $pbDesc = $cat->descriptions->firstWhere('language_id', 2);

            $enPayload = $this->decodeCategoryPayload($enDesc?->message, $cat->name ?? '');
            $pbPayload = $this->decodeCategoryPayload($pbDesc?->message, '');

            $rawAccess = $cat->access_type ?? $enPayload['access_type'] ?? 1;
            if (!in_array($rawAccess, [null, 1, '1', 'public'], true)) {
                continue;
            }

            $nameEn = $this->cleanText($enPayload['name'] ?: ($cat->name ?? ''));
            $namePb = $this->cleanText($pbPayload['name']);
            $title = $languageId === 2 ? ($namePb ?: $nameEn) : ($nameEn ?: $namePb);

            if ($title === '') {
                continue;
            }

            $searchablePool = $this->cleanText(implode(' ', array_filter([$nameEn, $namePb, $cat->name])));
            if (!$this->matchesAllTerms($searchablePool, $terms)) {
                continue;
            }

            $externalUrl = trim((string) ($enPayload['external_url'] ?: $pbPayload['external_url'] ?: ''));
            $url = "/noticeboard/{$lang}/" . UrlIdCodec::encode($cat->template_id);
            $isExternal = false;

            if ($externalUrl !== '') {
                $resolved = UrlIdCodec::resolveLink($externalUrl, $lang);
                $url = $resolved['url'];
                $isExternal = $resolved['external'];
            }

            $items[] = [
                'id'            => 'category-' . $cat->template_id,
                'type'          => 'category',
                'type_label'    => $typeLabel,
                'title'         => $title,
                'snippet'       => $lang === 'pb' ? 'ਨੋਟਿਸ ਬੋਰਡ ਸ਼੍ਰੇਣੀ ਅਤੇ ਦਸਤਾਵੇਜ਼' : 'Noticeboard category and documents',
                'url'           => $url,
                'external'      => $isExternal,
                'category_name' => null,
                'category_url'  => null,
                'date'          => null,
                'score'         => $this->scoreMatch($query, $terms, $title, $searchablePool),
            ];
        }

        return $items;
    }

    private function collectGalleryResults(string $query, array $terms, string $lang, int $languageId): array
    {
        $typeLabel = $lang === 'pb' ? 'ਫੋਟੋ ਗੈਲਰੀ' : 'Photo Gallery';
        $items = [];

        $albums = $this->searchRepository->searchGalleryCategories($terms);
        foreach ($albums as $album) {
            $enDesc = $album->descriptions->firstWhere('language_id', 1);
            $pbDesc = $album->descriptions->firstWhere('language_id', 2);

            $enPayload = $this->decodeGalleryCategoryPayload($enDesc?->message, $album->name ?? '');
            $pbPayload = $this->decodeGalleryCategoryPayload($pbDesc?->message, '');

            $titleEn = $this->cleanText($enPayload['title'] ?: ($album->name ?? ''));
            $titlePb = $this->cleanText($pbPayload['title']);
            $descEn = $this->cleanText($enPayload['description']);
            $descPb = $this->cleanText($pbPayload['description']);

            $title = $languageId === 2 ? ($titlePb ?: $titleEn) : ($titleEn ?: $titlePb);
            $desc = $languageId === 2 ? ($descPb ?: $descEn) : ($descEn ?: $descPb);

            if ($title === '') {
                continue;
            }

            $searchablePool = $this->cleanText(implode(' ', array_filter([$titleEn, $titlePb, $descEn, $descPb, $album->name])));
            if (!$this->matchesAllTerms($searchablePool, $terms)) {
                continue;
            }

            $routeId = $album->public_id ?: (string) $album->mediacat_id;
            $items[] = [
                'id'            => 'gallery-cat-' . $album->mediacat_id,
                'type'          => 'gallery',
                'type_label'    => $typeLabel,
                'title'         => $title,
                'snippet'       => $this->buildSnippet($desc !== '' ? $desc : $title, $terms),
                'url'           => "/media/{$lang}/{$routeId}",
                'external'      => false,
                'category_name' => $lang === 'pb' ? 'ਐਲਬਮ' : 'Album',
                'category_url'  => null,
                'date'          => null,
                'score'         => $this->scoreMatch($query, $terms, $title, $searchablePool),
            ];
        }

        $photos = $this->searchRepository->searchGalleryItems($terms);
        foreach ($photos as $photo) {
            $enDesc = $photo->descriptions->firstWhere('language_id', 1);
            $pbDesc = $photo->descriptions->firstWhere('language_id', 2);

            $titleEn = $this->cleanText($photo->title_en ?? '');
            $titlePb = $this->cleanText($photo->title_pb ?? '');
            $captionEn = $this->cleanText($this->extractGalleryCaption($enDesc?->message));
            $captionPb = $this->cleanText($this->extractGalleryCaption($pbDesc?->message));

            $title = $languageId === 2 ? ($titlePb ?: $titleEn) : ($titleEn ?: $titlePb);
            $caption = $languageId === 2 ? ($captionPb ?: $captionEn) : ($captionEn ?: $captionPb);

            if ($title === '' && $caption === '') {
                continue;
            }

            $displayTitle = $title !== '' ? $title : ($lang === 'pb' ? 'ਗੈਲਰੀ ਫੋਟੋ' : 'Gallery Photo');
            $searchablePool = $this->cleanText(implode(' ', array_filter([$titleEn, $titlePb, $captionEn, $captionPb])));
            if (!$this->matchesAllTerms($searchablePool, $terms)) {
                continue;
            }

            $galleryRoute = $this->prefixRoute($lang, '/gallery');
            $items[] = [
                'id'            => 'gallery-item-' . $photo->mediagal_id,
                'type'          => 'gallery',
                'type_label'    => $typeLabel,
                'title'         => $displayTitle,
                'snippet'       => $this->buildSnippet($caption !== '' ? $caption : $displayTitle, $terms),
                'url'           => $galleryRoute,
                'external'      => false,
                'category_name' => $lang === 'pb' ? 'ਫੋਟੋ' : 'Photo',
                'category_url'  => null,
                'date'          => null,
                'score'         => $this->scoreMatch($query, $terms, $displayTitle, $searchablePool),
            ];
        }

        return $items;
    }

    private function collectNavigationResults(string $query, array $terms, string $lang, int $languageId): array
    {
        $typeLabel = $lang === 'pb' ? 'ਸੈਕਸ਼ਨ / ਮੀਨੂ' : 'Portal Section';
        $items = [];

        $menus = $this->searchRepository->searchMenus($terms);
        foreach ($menus as $menu) {
            // Skip page links already handled directly in Pages search unless no page_id
            if ((int) $menu->link_type === 0 && !empty($menu->page_id)) {
                continue;
            }

            $titleEn = $this->cleanText($menu->englishDescription?->message ?? '');
            $titlePb = $this->cleanText($menu->punjabiDescription?->message ?? '');
            $title = $languageId === 2 ? ($titlePb ?: $titleEn) : ($titleEn ?: $titlePb);

            if ($title === '') {
                continue;
            }

            $searchablePool = $this->cleanText(implode(' ', array_filter([$titleEn, $titlePb, $menu->external_link])));
            if (!$this->matchesAllTerms($searchablePool, $terms)) {
                continue;
            }

            $resolved = UrlIdCodec::resolveLink($menu->external_link, $lang);
            $url = $resolved['external']
                ? $resolved['url']
                : $this->prefixRoute($lang, $resolved['url']);

            $items[] = [
                'id'            => 'menu-' . $menu->menu_id,
                'type'          => 'link',
                'type_label'    => $typeLabel,
                'title'         => $title,
                'snippet'       => $lang === 'pb' ? 'ਪੋਰਟਲ ਨੈਵੀਗੇਸ਼ਨ ਲਿੰਕ' : 'Portal navigation link',
                'url'           => $url,
                'external'      => $resolved['external'],
                'category_name' => null,
                'category_url'  => null,
                'date'          => null,
                'score'         => $this->scoreMatch($query, $terms, $title, $searchablePool),
            ];
        }

        foreach ($this->portalSectionsCatalog($lang) as $section) {
            $searchablePool = $this->cleanText($section['keywords']);
            if (!$this->matchesAllTerms($searchablePool, $terms)) {
                continue;
            }

            $items[] = [
                'id'            => 'section-' . $section['key'],
                'type'          => 'link',
                'type_label'    => $typeLabel,
                'title'         => $section['title'],
                'snippet'       => $section['description'],
                'url'           => $this->prefixRoute($lang, $section['route']),
                'external'      => false,
                'category_name' => null,
                'category_url'  => null,
                'date'          => null,
                'score'         => $this->scoreMatch($query, $terms, $section['title'], $searchablePool) - 5,
            ];
        }

        return $items;
    }

    /**
     * Catalog of built-in frontend portal pages so static sections are also discoverable via search.
     */
    private function portalSectionsCatalog(string $lang): array
    {
        $isPb = $lang === 'pb';

        return [
            [
                'key'         => 'about',
                'route'       => '/about',
                'title'       => $isPb ? 'ਸਾਡੇ ਬਾਰੇ (SDSO)' : 'About Us (SDSO)',
                'description' => $isPb ? 'ਸਟੇਟ ਡੈਮ ਸੇਫਟੀ ਆਰਗੇਨਾਈਜ਼ੇਸ਼ਨ ਪੰਜਾਬ ਬਾਰੇ ਜਾਣਕਾਰੀ' : 'Information about State Dam Safety Organization (SDSO), Punjab',
                'keywords'    => 'about us state dam safety organization sdso punjab overview ਸਾਡੇ ਬਾਰੇ',
            ],
            [
                'key'         => 'gallery',
                'route'       => '/gallery',
                'title'       => $isPb ? 'ਫੋਟੋ ਗੈਲਰੀ' : 'Photo Gallery',
                'description' => $isPb ? 'ਪ੍ਰੋਜੈਕਟਾਂ, ਸਮਾਗਮਾਂ ਅਤੇ ਗਤੀਵਿਧੀਆਂ ਦੀਆਂ ਤਸਵੀਰਾਂ' : 'Albums and photographs of SDSO projects and events',
                'keywords'    => 'photo gallery media images albums pictures ਫੋਟੋ ਗੈਲਰੀ',
            ],
            [
                'key'         => 'query',
                'route'       => '/query',
                'title'       => $isPb ? 'ਸਵਾਲ ਪੁੱਛੋ / ਸ਼ਿਕਾਇਤ ਦਰਜ ਕਰੋ' : 'Raise a Query',
                'description' => $isPb ? 'ਆਨਲਾਈਨ ਸਵਾਲ ਜਾਂ ਸੁਝਾਅ ਭੇਜੋ' : 'Submit an online query or feedback to SDSO',
                'keywords'    => 'raise query feedback complaint ask question submit ਸਵਾਲ ਪੁੱਛੋ',
            ],
            [
                'key'         => 'faq',
                'route'       => '/faq',
                'title'       => $isPb ? 'ਅਕਸਰ ਪੁੱਛੇ ਜਾਣ ਵਾਲੇ ਸਵਾਲ (FAQ)' : 'Frequently Asked Questions (FAQ)',
                'description' => $isPb ? 'ਆਮ ਸਵਾਲ ਅਤੇ ਜਵਾਬ' : 'Common questions and answers regarding guidelines and portal services',
                'keywords'    => 'faq frequently asked questions answers groundwater directions',
            ],
            [
                'key'         => 'act-rules',
                'route'       => '/act-rules',
                'title'       => $isPb ? 'ਐਕਟ ਅਤੇ ਨਿਯਮ' : 'Acts & Rules',
                'description' => $isPb ? 'ਡੈਮ ਸੁਰੱਖਿਆ ਐਕਟ, ਨਿਯਮ ਅਤੇ ਨਿਰਦੇਸ਼' : 'Dam safety acts, rules, notifications, and statutory directions',
                'keywords'    => 'act rules regulations dam safety act 2021 punjab water resources',
            ],
            [
                'key'         => 'rti',
                'route'       => '/rti',
                'title'       => $isPb ? 'ਸੂਚਨਾ ਦਾ ਅਧਿਕਾਰ (RTI)' : 'Right to Information (RTI)',
                'description' => $isPb ? 'RTI ਅਧਿਕਾਰੀ, ਖੁਲਾਸੇ ਅਤੇ ਜਾਣਕਾਰੀ' : 'RTI disclosures, public information officers, and statutory details',
                'keywords'    => 'rti right to information pio public information officer',
            ],
            [
                'key'         => 'contact',
                'route'       => '/contact',
                'title'       => $isPb ? 'ਸਾਡੇ ਨਾਲ ਸੰਪਰਕ ਕਰੋ' : 'Contact Us',
                'description' => $isPb ? 'ਦਫ਼ਤਰ ਦਾ ਪਤਾ, ਈਮੇਲ ਅਤੇ ਸੰਪਰਕ ਵੇਰਵੇ' : 'Office address, phone, email, and contact information',
                'keywords'    => 'contact us address email phone helpline office ਸੰਪਰਕ',
            ],
            [
                'key'         => 'office-directory',
                'route'       => '/office-directory',
                'title'       => $isPb ? 'ਦਫ਼ਤਰ ਡਾਇਰੈਕਟਰੀ' : 'Office Directory',
                'description' => $isPb ? 'ਅਧਿਕਾਰੀਆਂ ਅਤੇ ਦਫ਼ਤਰਾਂ ਦੀ ਸੰਪਰਕ ਸੂਚੀ' : 'Directory of SDSO officials, designations, and office contacts',
                'keywords'    => 'office directory officials chairperson secretary engineer contacts',
            ],
            [
                'key'         => 'org-chart',
                'route'       => '/org-chart',
                'title'       => $isPb ? 'ਸੰਗਠਨ ਢਾਂਚਾ' : 'Organization Structure',
                'description' => $isPb ? 'ਵਿਭਾਗੀ ਸੰਗਠਨ ਚਾਰਟ ਅਤੇ ਪਦ-ਕ੍ਰਮ' : 'Organizational hierarchy chart of SDSO',
                'keywords'    => 'organization structure org chart hierarchy',
            ],
            [
                'key'         => 'duties',
                'route'       => '/duties',
                'title'       => $isPb ? 'ਸਟਾਫ ਦੇ ਫਰਜ਼' : 'Staff Duties',
                'description' => $isPb ? 'ਅਧਿਕਾਰੀਆਂ ਅਤੇ ਸਟਾਫ ਦੀਆਂ ਜ਼ਿੰਮੇਵਾਰੀਆਂ' : 'Roles and responsibilities of SDSO staff and officers',
                'keywords'    => 'staff duties roles responsibilities functions',
            ],
            [
                'key'         => 'notice',
                'route'       => '/notice',
                'title'       => $isPb ? 'ਨੋਟਿਸ ਬੋਰਡ' : 'Noticeboard',
                'description' => $isPb ? 'ਸਾਰੇ ਤਾਜ਼ਾ ਨੋਟਿਸ, ਸਰਕੂਲਰ ਅਤੇ ਹੁਕਮ' : 'Latest notices, circulars, office orders, and announcements',
                'keywords'    => 'notice noticeboard announcements circulars office orders',
            ],
            [
                'key'         => 'events',
                'route'       => '/events',
                'title'       => $isPb ? 'ਸਮਾਗਮ ਅਤੇ ਮੀਟਿੰਗਾਂ' : 'Authority Events',
                'description' => $isPb ? 'ਅਥਾਰਟੀ ਦੀਆਂ ਮੀਟਿੰਗਾਂ ਅਤੇ ਸਮਾਗਮ' : 'Authority events, meetings, and official activities',
                'keywords'    => 'events authority meetings workshops conferences',
            ],
            [
                'key'         => 'water-meter-spec',
                'route'       => '/water-meter-spec',
                'title'       => $isPb ? 'ਵਾਟਰ ਮੀਟਰ ਨਿਰਧਾਰਨ' : 'Water Meter Specifications',
                'description' => $isPb ? 'ਤਕਨੀਕੀ ਮਾਪਦੰਡ ਅਤੇ ਵਾਟਰ ਮੀਟਰ ਵੇਰਵੇ' : 'Technical specifications and standards for water meters',
                'keywords'    => 'water meter specifications telemetry flow meter standards',
            ],
            [
                'key'         => 'div-wise-alloc',
                'route'       => '/div-wise-alloc',
                'title'       => $isPb ? 'ਡਿਵੀਜ਼ਨ ਅਨੁਸਾਰ ਵੰਡ' : 'Division Wise Allocation',
                'description' => $isPb ? 'ਡਿਵੀਜ਼ਨ ਅਨੁਸਾਰ ਵੇਰਵੇ ਅਤੇ ਵੰਡ' : 'Division-wise water and operational allocation details',
                'keywords'    => 'division wise allocation blocks districts details',
            ],
        ];
    }

    private function prefixRoute(string $lang, string $route): string
    {
        $clean = '/' . ltrim($route, '/');
        if ($lang !== 'pb') {
            return $clean;
        }

        if (
            $clean === '/pb'
            || str_starts_with($clean, '/pb/')
            || preg_match('#^/(pages|noticeboard|media)/(en|pb)(/|$)#i', $clean)
        ) {
            return $clean;
        }

        return '/pb' . ($clean === '/' ? '' : $clean);
    }

    private function deduplicateAndSort(array $items): array
    {
        $byUrl = [];

        foreach ($items as $item) {
            $dedupKey = strtolower($item['url']) . '|' . strtolower($item['title']);
            if (!isset($byUrl[$dedupKey]) || $item['score'] > $byUrl[$dedupKey]['score']) {
                $byUrl[$dedupKey] = $item;
            }
        }

        $unique = array_values($byUrl);

        usort($unique, function (array $a, array $b): int {
            if ($a['score'] !== $b['score']) {
                return $b['score'] <=> $a['score'];
            }

            return strcmp($a['title'], $b['title']);
        });

        return $unique;
    }

    private function buildTypeCounts(array $items): array
    {
        $counts = [
            'all'      => count($items),
            'page'     => 0,
            'notice'   => 0,
            'category' => 0,
            'gallery'  => 0,
            'link'     => 0,
        ];

        foreach ($items as $item) {
            $type = $item['type'] ?? '';
            if (isset($counts[$type])) {
                $counts[$type]++;
            }
        }

        return $counts;
    }

    private function matchesAllTerms(string $haystack, array $terms): bool
    {
        $lower = mb_strtolower($haystack, 'UTF-8');

        foreach ($terms as $term) {
            if ($term !== '' && !str_contains($lower, $term)) {
                return false;
            }
        }

        return true;
    }

    private function scoreMatch(string $query, array $terms, string $title, string $fullText): int
    {
        $lowerQuery = mb_strtolower($query, 'UTF-8');
        $lowerTitle = mb_strtolower($title, 'UTF-8');
        $lowerBody = mb_strtolower($fullText, 'UTF-8');
        $score = 10;

        if ($lowerTitle === $lowerQuery) {
            $score += 120;
        } elseif (str_starts_with($lowerTitle, $lowerQuery)) {
            $score += 80;
        } elseif (str_contains($lowerTitle, $lowerQuery)) {
            $score += 60;
        }

        $titleTermsMatched = 0;
        foreach ($terms as $term) {
            if (str_contains($lowerTitle, $term)) {
                $titleTermsMatched++;
            }
        }
        $score += $titleTermsMatched * 15;

        if (str_contains($lowerBody, $lowerQuery)) {
            $score += 20;
        }

        return $score;
    }

    private function cleanText(?string $text): string
    {
        if (empty($text)) {
            return '';
        }

        $normalized = str_replace('{split_para}', ' ', $text);
        $stripped = strip_tags($normalized);
        $decoded = html_entity_decode($stripped, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/u', ' ', $decoded) ?? '');
    }

    private function buildSnippet(string $text, array $terms, int $maxLength = 180): string
    {
        $clean = trim($text);
        if ($clean === '') {
            return '';
        }

        $totalLen = mb_strlen($clean, 'UTF-8');
        if ($totalLen <= $maxLength) {
            return $clean;
        }

        $lower = mb_strtolower($clean, 'UTF-8');
        $firstPos = null;

        foreach ($terms as $term) {
            $pos = mb_strpos($lower, $term, 0, 'UTF-8');
            if ($pos !== false && ($firstPos === null || $pos < $firstPos)) {
                $firstPos = $pos;
            }
        }

        $start = ($firstPos !== null && $firstPos > 50) ? max(0, $firstPos - 50) : 0;
        $excerpt = mb_substr($clean, $start, $maxLength, 'UTF-8');

        if ($start > 0) {
            $excerpt = '...' . ltrim($excerpt);
        }
        if (($start + $maxLength) < $totalLen) {
            $excerpt = rtrim($excerpt) . '...';
        }

        return $excerpt;
    }

    private function parseNoticeMessage(?string $message, string $defaultTitle = ''): array
    {
        if (empty($message)) {
            return ['title' => $defaultTitle, 'description' => ''];
        }

        $trimmed = trim($message);
        if (str_starts_with($trimmed, '{')) {
            $data = json_decode($trimmed, true);
            if (is_array($data)) {
                return [
                    'title'       => !empty($data['title']) ? $data['title'] : $defaultTitle,
                    'description' => $data['description'] ?? '',
                ];
            }
        }

        return ['title' => $message, 'description' => $message];
    }

    private function decodeCategoryPayload(?string $message, string $defaultName = ''): array
    {
        if (empty($message)) {
            return ['name' => $defaultName, 'external_url' => '', 'access_type' => null];
        }

        $trimmed = trim($message);
        if (str_starts_with($trimmed, '{')) {
            $data = json_decode($trimmed, true);
            if (is_array($data)) {
                return [
                    'name'         => !empty($data['n']) ? $data['n'] : (!empty($data['name']) ? $data['name'] : $defaultName),
                    'external_url' => $data['u'] ?? $data['external_url'] ?? '',
                    'access_type'  => $data['a'] ?? $data['access_type'] ?? null,
                ];
            }
        }

        return ['name' => $message ?: $defaultName, 'external_url' => '', 'access_type' => null];
    }

    private function decodeGalleryCategoryPayload(?string $message, string $defaultTitle = ''): array
    {
        if (empty($message)) {
            return ['title' => $defaultTitle, 'description' => ''];
        }

        $trimmed = trim($message);
        if (str_starts_with($trimmed, '{')) {
            $data = json_decode($trimmed, true);
            if (is_array($data)) {
                return [
                    'title'       => $data['t'] ?? $data['title'] ?? $data['name'] ?? $defaultTitle,
                    'description' => $data['d'] ?? $data['description'] ?? '',
                ];
            }
        }

        return ['title' => $message ?: $defaultTitle, 'description' => ''];
    }

    private function extractGalleryCaption(?string $message): string
    {
        if (empty($message)) {
            return '';
        }

        $trimmed = trim($message);
        if (str_starts_with($trimmed, '{')) {
            $data = json_decode($trimmed, true);
            if (is_array($data)) {
                return (string) ($data['d'] ?? $data['description'] ?? $data['caption'] ?? '');
            }
        }

        return $message;
    }

    private function resolveCategoryDisplayName(NoticeboardTemplate $notice, int $languageId): string
    {
        $category = $notice->category;
        if (!$category) {
            return '';
        }

        $desc = $category->descriptions->firstWhere('language_id', $languageId)
            ?? $category->descriptions->firstWhere('language_id', 1);

        $decoded = $this->decodeCategoryPayload($desc?->message, $category->name ?? '');

        return $this->cleanText($decoded['name']);
    }

    private function formatNoticeDate(NoticeboardTemplate $notice): ?string
    {
        $raw = $notice->publish_date ?: $notice->created_at;
        if (empty($raw)) {
            return null;
        }

        try {
            return Carbon::parse($raw)->format('d M Y');
        } catch (\Throwable) {
            return null;
        }
    }
}
