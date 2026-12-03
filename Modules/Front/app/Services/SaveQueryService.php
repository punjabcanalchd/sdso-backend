<?php

namespace Modules\Front\Services;

use Illuminate\Support\Facades\DB;
use App\Models\SaveQuery;
use Modules\Front\Repositories\SaveQueryRepository;

class SaveQueryService
{
    protected SaveQueryRepository $repository;

    public function __construct(SaveQueryRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Store user query.
     */
    public function create(array $data): SaveQuery
    {
        return DB::transaction(function () use ($data) {

            return $this->repository->create([
                'name'    => $data['name'],
                'email'   => $data['email'],
                'contact' => $data['mobile'],
                'subject' => $data['subject'] ?? null,
                'address' => $data['address'] ?? null,
                'details' => $data['details'] ?? null,
                'status'  => '1',
            ]);

        });
    }
}