<?php

namespace Modules\Front\Services;

use Modules\Front\Repositories\MenuRepository;
use Illuminate\Support\Facades\Crypt;

class MenuService
{
    public function __construct(
        protected MenuRepository $menuRepository
    ) {}

    public function getActiveMenus($language)
    {
        $allActiveMenus = $this->menuRepository->getActiveMenus($language);

        $tree = [];
        $mapped = [];

        // First pass: Generate encrypted IDs
        foreach ($allActiveMenus as $menu) {

            $menu->encrypted_id = $this->getEncryptedId($menu);

            $mapped[$menu->menu_id] = $menu;

            $mapped[$menu->menu_id]->setRelation(
                'children',
                collect()
            );
        }

        // Second pass: Build parent-child hierarchy
        foreach ($allActiveMenus as $menu) {

            if ($menu->parent_id && isset($mapped[$menu->parent_id])) {

                $mapped[$menu->parent_id]->children->push($menu);

            } elseif (!$menu->parent_id) {

                $tree[] = $menu;
            }
        }

        return collect($tree);
    }

    /**
     * Generate encrypted IDs for pages, noticeboard and media.
     */
    private function getEncryptedId($menu): ?string
    {
        $id = null;

        // Page menu
        if ((int) $menu->link_type === 0) {

            $id = $menu->page_id;
        }

        // Noticeboard and Media IDs are stored in external_link
        elseif (!empty($menu->external_link)) {

            $link = trim($menu->external_link);

            if (preg_match(
                '#^(noticeboard|media)/(\d+)/?$#i',
                $link,
                $matches
            )) {
                $id = $matches[2];
            }
        }

        if (empty($id)) {
            return null;
        }

        return Crypt::encryptString((string) $id);
    }
}