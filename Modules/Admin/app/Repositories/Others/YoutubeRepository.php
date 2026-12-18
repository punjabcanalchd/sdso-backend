<?php

namespace Modules\Admin\Repositories\Others;

use App\Models\Youtube;
use App\Models\YoutubeDescription;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class YoutubeRepository
{
    public function __construct(
        protected Youtube $model
    ) {}

    public function getAll(
        int $perPage = 30,
        ?string $search = null,
        ?string $sortColumn = null,
        string $sortDirection = 'desc'
    ): LengthAwarePaginator {
        $query = $this->model->with(['englishDescription', 'punjabiDescription']);

        if (!empty($search)) {
            $pattern = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], mb_strtolower(trim($search), 'UTF-8')) . '%';
            $query->where(function (Builder $q) use ($pattern) {
                $q->whereRaw("LOWER(COALESCE(name, '')) LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("LOWER(COALESCE(link, '')) LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereHas('descriptions', function (Builder $dq) use ($pattern) {
                        $dq->whereRaw("LOWER(COALESCE(message, '')) LIKE ? ESCAPE '!'", [$pattern]);
                    });
            });
        }

        $allowedSortColumns = [
            'youtube_id',
            'name',
            'status',
            'created_at',
            'updated_at',
        ];

        $direction = strtolower($sortDirection) === 'asc' ? 'asc' : 'desc';
        $column = (!empty($sortColumn) && in_array($sortColumn, $allowedSortColumns, true))
            ? $sortColumn
            : 'youtube_id';

        return $query->orderBy($column, $direction)->paginate($perPage);
    }

    public function findById(int $id): ?Youtube
    {
        return $this->model
            ->with(['descriptions', 'englishDescription', 'punjabiDescription'])
            ->find($id);
    }

    public function update(Youtube $model, array $data, ?array $descriptions = null): Youtube
    {
        return DB::transaction(function () use ($model, $data, $descriptions) {
            $model->update($data);

            if ($descriptions !== null) {
                foreach ($descriptions as $languageId => $message) {
                    if ($message === null) {
                        continue;
                    }

                    YoutubeDescription::updateOrCreate(
                        [
                            'youtube_id'  => $model->youtube_id,
                            'language_id' => (int) $languageId,
                        ],
                        [
                            'message' => (string) $message,
                        ]
                    );
                }
            }

            return $model->fresh(['descriptions', 'englishDescription', 'punjabiDescription']);
        });
    }

    public function updateStatus(Youtube $model, bool $status): Youtube
    {
        $model->status = $status;
        $model->save();

        return $model->fresh(['descriptions', 'englishDescription', 'punjabiDescription']);
    }
}
