<?php

namespace Modules\Front\Repositories;

use App\Models\SaveQuery;

class SaveQueryRepository
{
    protected SaveQuery $model;

    public function __construct(SaveQuery $model)
    {
        $this->model = $model;
    }

    /**
     * Create new save query.
     */
    public function create(array $data): SaveQuery
    {
        return $this->model->create($data);
    }
}