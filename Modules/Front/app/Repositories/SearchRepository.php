<?php

namespace Modules\Front\Repositories;

use App\Models\CategoryTemplate;
use App\Models\MediaCategoryTemplate;
use App\Models\MediaGalleryTemplate;
use App\Models\Menu;
use App\Models\NoticeboardTemplate;
use App\Models\Page;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class SearchRepository
{
    /**
     * Search active CMS pages and their localized descriptions.
     */
    public function searchPages(array $terms, int $limit = 25): Collection
    {
        $query = Page::query()
            ->with('descriptions')
            ->where('status', 1)
            ->where(function (Builder $q) {
                $q->whereNull('access_type')->orWhere('access_type', 1);
            });

        foreach ($terms as $term) {
            $pattern = $this->likePattern($term);
            $query->where(function (Builder $q) use ($pattern) {
                $this->whereLowerLike($q, 'slug', $pattern)
                    ->orWhereHas('descriptions', function (Builder $dq) use ($pattern) {
                        $this->whereLowerLike($dq, 'title', $pattern);
                        $this->orWhereLowerLike($dq, 'description', $pattern);
                        $this->orWhereLowerLike($dq, 'meta_title', $pattern);
                        $this->orWhereLowerLike($dq, 'meta_description', $pattern);
                        $this->orWhereLowerLike($dq, 'meta_keyword', $pattern);
                    });
            });
        }

        return $query
            ->orderBy('sort_order', 'asc')
            ->orderBy('page_id', 'asc')
            ->limit($limit)
            ->get();
    }

    /**
     * Search active noticeboard entries and their descriptions.
     */
    public function searchNotices(array $terms, int $limit = 25): Collection
    {
        $query = NoticeboardTemplate::query()
            ->with(['descriptions', 'category.descriptions'])
            ->where('status', true)
            ->where(function (Builder $q) {
                $q->whereNull('access_type')->orWhere('access_type', 1);
            });

        foreach ($terms as $term) {
            $pattern = $this->likePattern($term);
            $query->where(function (Builder $q) use ($pattern) {
                $this->whereLowerLike($q, 'name', $pattern)
                    ->orWhereHas('descriptions', function (Builder $dq) use ($pattern) {
                        $this->whereLowerLike($dq, 'message', $pattern);
                    })
                    ->orWhereHas('category', function (Builder $cq) use ($pattern) {
                        $this->whereLowerLike($cq, 'name', $pattern);
                    });
            });
        }

        return $query
            ->orderBy('publish_date', 'desc')
            ->orderBy('template_id', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Search active noticeboard / important-link categories.
     */
    public function searchCategories(array $terms, int $limit = 15): Collection
    {
        $query = CategoryTemplate::query()
            ->with('descriptions')
            ->where('status', true)
            ->where(function (Builder $q) {
                $q->whereNull('access_type')->orWhere('access_type', 1);
            });

        foreach ($terms as $term) {
            $pattern = $this->likePattern($term);
            $query->where(function (Builder $q) use ($pattern) {
                $this->whereLowerLike($q, 'name', $pattern)
                    ->orWhereHas('descriptions', function (Builder $dq) use ($pattern) {
                        $this->whereLowerLike($dq, 'message', $pattern);
                    });
            });
        }

        return $query
            ->orderBy('template_id', 'asc')
            ->limit($limit)
            ->get();
    }

    /**
     * Search active photo gallery categories / albums.
     */
    public function searchGalleryCategories(array $terms, int $limit = 15): Collection
    {
        $query = MediaCategoryTemplate::query()
            ->with('descriptions')
            ->where('status', true);

        foreach ($terms as $term) {
            $pattern = $this->likePattern($term);
            $query->where(function (Builder $q) use ($pattern) {
                $this->whereLowerLike($q, 'name', $pattern)
                    ->orWhereHas('descriptions', function (Builder $dq) use ($pattern) {
                        $this->whereLowerLike($dq, 'message', $pattern);
                    });
            });
        }

        return $query
            ->orderBy('mediacat_id', 'asc')
            ->limit($limit)
            ->get();
    }

    /**
     * Search active gallery items / photos.
     */
    public function searchGalleryItems(array $terms, int $limit = 15): Collection
    {
        $query = MediaGalleryTemplate::query()
            ->with('descriptions')
            ->where('status', true);

        foreach ($terms as $term) {
            $pattern = $this->likePattern($term);
            $query->where(function (Builder $q) use ($pattern) {
                $this->whereLowerLike($q, 'title_en', $pattern);
                $this->orWhereLowerLike($q, 'title_pb', $pattern);
                $q->orWhereHas('descriptions', function (Builder $dq) use ($pattern) {
                    $this->whereLowerLike($dq, 'message', $pattern);
                });
            });
        }

        return $query
            ->orderBy('mediagal_id', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Search active navigation menus with custom links or titles.
     */
    public function searchMenus(array $terms, int $limit = 15): Collection
    {
        $query = Menu::query()
            ->with(['englishDescription', 'punjabiDescription'])
            ->where('status', true)
            ->where(function (Builder $q) {
                $q->whereNull('access_type')->orWhere('access_type', 1);
            });

        foreach ($terms as $term) {
            $pattern = $this->likePattern($term);
            $query->where(function (Builder $q) use ($pattern) {
                $this->whereLowerLike($q, 'external_link', $pattern)
                    ->orWhereHas('descriptions', function (Builder $dq) use ($pattern) {
                        $this->whereLowerLike($dq, 'message', $pattern);
                    });
            });
        }

        return $query
            ->orderBy('sort_order', 'asc')
            ->orderBy('menu_id', 'asc')
            ->limit($limit)
            ->get();
    }

    private function likePattern(string $term): string
    {
        $escaped = str_replace(
            ['!', '%', '_'],
            ['!!', '!%', '!_'],
            mb_strtolower(trim($term), 'UTF-8')
        );

        return '%' . $escaped . '%';
    }

    private function whereLowerLike(Builder $query, string $column, string $pattern): Builder
    {
        return $query->whereRaw("LOWER(COALESCE({$column}, '')) LIKE ? ESCAPE '!'", [$pattern]);
    }

    private function orWhereLowerLike(Builder $query, string $column, string $pattern): Builder
    {
        return $query->orWhereRaw("LOWER(COALESCE({$column}, '')) LIKE ? ESCAPE '!'", [$pattern]);
    }
}
