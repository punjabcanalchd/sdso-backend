<?php

namespace Modules\Front\Services;

use App\Enums\LanguageEnum;
use Modules\Front\Repositories\FrontRepository;

class FrontService
{
    protected FrontRepository $repository;

    public function __construct(FrontRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get sitemap data.
     */
    public function sitemap(int $languageId): array
    {
        // Get menu hierarchy
        $menus = $this->buildMenuHierarchy(null, $languageId);

        // Get menu slugs
        $slugs = $this->getMenuSlugs();

        // Render sitemap HTML
        $items = $this->renderSitemap($menus);

        // Get active pages
        $pages = $this->repository->getPages();

        // Filter pages not available in menus
        $filterPages = [];

        foreach ($pages as $page) {
            if (
                !in_array($page->slug, $slugs, true) &&
                $page->pageDescription
            ) {
                $filterPages[$page->pageDescription->title] = $page->slug;
            }
        }

        // Get categories
        $categoryData = $this->repository->getCategories($languageId);

        return [
            'menus' => $menus,
            'filter_pages' => $filterPages,
            'title' => $this->getSitemapTitle($languageId),
            'login_text' => __('key_login'),
            'registration_text' => __('key_register'),
            'home_text' => __('key_home'),
            'category_data' => $categoryData,
        ];
    }

    /**
     * Build menu hierarchy.
     */
    private function buildMenuHierarchy($parentId = null, int $languageId = 1): array {
    $menus = [];

    $results = $this->repository->getMenus($parentId);

    foreach ($results as $result) {

        $description = $result->description->firstWhere('language_id', $languageId);

        $menuName = $description->message ?? '';

            $href = 'javascript:void(0);';
            $target = '';

            // Home menu
            if (in_array($menuName, ['Home', 'ਘਰ'], true)) {
                $href = config('app.front_url');
            }

            // Internal page
            if ($result->link_type == 0) {

                $page = $this->repository->getPageById(
                    $result->page_id
                );

                if ($page) {
                    $href = config('app.front_url');
                }

            // External link with locale
            } elseif (
                $result->link_type == 2 &&
                $result->external_link
            ) {

                $href = config('app.front_url') . '/'
                    . app()->getLocale() . '/'
                    . $result->external_link;

            // External link in new tab
            } elseif (
                $result->link_type == 1 &&
                $result->external_link
            ) {

                $href = $result->external_link;
                $target = "target='_blank'";
            }

            // Get child menus recursively
            $childMenus = $this->buildMenuHierarchy(
                $result->menu_id
            );

            // Parent menu with children
            if (!empty($childMenus)) {
                $href = 'javascript::void(0)';
                $target = '';
            }

            if ($menuName && $result->menu_id) {
                $menus[$result->menu_id] = [
                    'name' => $menuName,
                    'menu_id' => $result->menu_id,
                    'href' => $href,
                    'target' => $target,
                    'child' => $childMenus,
                ];
            }
        }

        return $menus;
    }

    /**
     * Get menu slugs.
     */
    private function getMenuSlugs(): array
    {
        $pageIds = $this->repository->getMenuPageIds();

        $pageSlugs = $this->repository->getPageSlugs(
            $pageIds->unique()->values()->all()
        );

        return $pageSlugs->values()->all();
    }

    /**
     * Render sitemap HTML.
     */
    private function renderSitemap(
        array $menus,
        int $isChild = 0,
        int $level = 0
    ): string {

        $html = '';

        foreach ($menus as $menu) {

            if (in_array($menu['name'], ['Home', 'ਘਰ'], true)) {
                continue;
            }

            $liClass = '';
            $ulClass = $level > 0
                ? 'sitemap_sub_group'
                : 'sitemap_group';

            if (!empty($menu['child'])) {
                $liClass = $level > 0
                    ? ''
                    : 'nav-item nav_item dropdown';
            }

            if (!$level && !empty($menu['child'])) {
                // Parent heading
            } else {
                $html .= '<li class="' . $liClass . '">';
            }

            $class = 'sitemap_link';

            if (!empty($menu['child']) && !$level) {
                $class = 'nav-link nav_link dropdown-toggle';
            }

            if ($isChild) {
                $class = 'sitemap_link';
            }

            $href = $menu['href'] ?: config('app.front_url');
            $target = $menu['target'] ?? '';

            if (!$level && !empty($menu['child'])) {

                $html .= '<div class="sitemap_heading">';
                $html .= '<h4>' . e($menu['name']) . '</h4>';
                $html .= '</div>';

            } else {

                $html .= '<a href="' . e($href) . '" '
                    . $target . ' class="' . $class . '">'
                    . e($menu['name']) . '</a>';
            }

            if (!empty($menu['child'])) {

                $html .= '<ul class="' . $ulClass . '">';

                $html .= $this->renderSitemap(
                    $menu['child'],
                    1,
                    $level + 1
                );

                $html .= '</ul>';
            }

            $html .= '</li>';
        }

        return $html;
    }

    /**
     * Get sitemap title based on language.
     */
    private function getSitemapTitle(int $languageId): string
    {
        return $languageId === LanguageEnum::DEFAULT->value ? 1 : 2;
    }
}
