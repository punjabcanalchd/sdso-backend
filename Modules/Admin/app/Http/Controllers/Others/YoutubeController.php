<?php

namespace Modules\Admin\Http\Controllers\Others;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Admin\Services\Others\YoutubeService;

class YoutubeController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected YoutubeService $service
    ) {}

    /**
     * List existing video section records.
     */
    public function index(Request $request): JsonResponse
    {
        $defaultLimit = config('pagination.default_limit', 30);
        $maxLimit = config('pagination.max_limit', 100);

        $limit = (int) $request->get('per_page', $defaultLimit);
        $limit = max(1, min($limit, $maxLimit));

        $videos = $this->service->getPaginatedVideos(
            $limit,
            $request->get('search'),
            $request->get('sort_column'),
            $request->get('sort_direction')
        );

        $videos->getCollection()->transform(function ($video) {
            return $this->service->formatVideo($video);
        });

        return $this->paginatedResponse(
            $videos,
            'Videos fetched successfully.'
        );
    }

    /**
     * Show single video record for editing.
     */
    public function show(string $public_id): JsonResponse
    {
        $video = $this->service->getByPublicId($public_id);

        if (!$video) {
            return $this->errorResponse('Video record not found.', 404);
        }

        return $this->successResponse(
            $this->service->formatVideo($video),
            'Video details fetched successfully.'
        );
    }

    /**
     * Update existing video record (YouTube link or local video, descriptions, status, optional thumbnail).
     */
    public function update(Request $request, string $public_id): JsonResponse
    {
        $validated = $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'video_type'     => ['required', 'in:youtube,local'],
            'link'           => ['required_if:video_type,youtube', 'nullable', 'string', 'max:500'],
            'video_file'     => ['nullable', 'file', 'mimes:mp4,webm,ogg,mov', 'max:51200'],
            'status'         => ['nullable'],
            'description_en' => ['nullable', 'string', 'max:500'],
            'description_pb' => ['nullable', 'string', 'max:500'],
            'image'          => ['nullable', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
        ]);

        $existing = $this->service->getByPublicId($public_id);
        if (!$existing) {
            return $this->errorResponse('Video record not found.', 404);
        }

        if (
            $validated['video_type'] === 'local'
            && !$request->hasFile('video_file')
            && $this->service->detectVideoType($existing->link) !== 'local'
        ) {
            return $this->errorResponse('Please upload a local video file.', 422);
        }

        $video = $this->service->updateByPublicId(
            $public_id,
            $validated,
            $request->file('image'),
            $request->file('video_file')
        );

        return $this->successResponse(
            $this->service->formatVideo($video),
            'Video updated successfully.'
        );
    }

    /**
     * Toggle active status of an existing video record.
     */
    public function updateStatus(Request $request, string $public_id): JsonResponse
    {
        $request->validate([
            'status' => ['required', 'boolean'],
        ]);

        $video = $this->service->updateStatus($public_id, $request->boolean('status'));

        if (!$video) {
            return $this->errorResponse('Video record not found.', 404);
        }

        return $this->successResponse(
            $this->service->formatVideo($video),
            'Video status updated successfully.'
        );
    }
}
