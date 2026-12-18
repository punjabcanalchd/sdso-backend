<?php

namespace Modules\Front\Repositories;

use App\Models\Menu;
use App\Models\Page;
use App\Models\CategoryTemplate;

class FrontRepository
{
    /**
     * Get active menus.
     */
    public function getMenus($parentId = null)
    {
        $query = Menu::where('status', 1)
            ->with('description')
            ->where('parent_id', $parentId);

        if ($parentId === null && defined('website_menus')) {
            $websiteMenus = unserialize(website_menus);

            if (!empty($websiteMenus)) {
                $query->whereIn('menu_id', $websiteMenus);
            }
        }

        return $query->orderBy('sort_order', 'asc')
            ->limit(8)
            ->get();
    }

    /**
     * Get menu page IDs.
     */
    public function getMenuPageIds()
    {
        return Menu::where('status', 1)
            ->whereNotNull('page_id')
            ->pluck('page_id');
    }

    /**
     * Get page slugs by page IDs.
     */
    public function getPageSlugs(array $pageIds)
    {
        return Page::whereIn('page_id', $pageIds)
            ->pluck('slug', 'page_id');
    }

    /**
     * Get page by page ID.
     */
    public function getPageById($pageId)
    {
        return Page::where('page_id', $pageId)->first();
    }

    /**
     * Get active pages with descriptions.
     */
    public function getPages()
    {
        return Page::with('descriptions')
            ->where('status', 1)
            ->get();
    }

    /**
     * Get active categories with descriptions.
     */

    public function getCategories(int $languageId)
    {
        return CategoryTemplate::query()
            ->where('status', 1)
            ->with(['CategoryDescription' => function ($query) use ($languageId) {
                $query->where('language_id', $languageId);
            }])
            ->get();
    }
}
