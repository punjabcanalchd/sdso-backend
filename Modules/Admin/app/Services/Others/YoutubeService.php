<?php

namespace Modules\Admin\Services\Others;

use App\Models\ImageResizer;
use App\Models\Youtube;
use App\Traits\HasPublicId;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Modules\Admin\Repositories\Others\YoutubeRepository;

class YoutubeService
{
    use HasPublicId;

    public function __construct(
        protected YoutubeRepository $repository
    ) {}

    public function getPaginatedVideos(
        int $limit,
        ?string $search = null,
        ?string $sortColumn = null,
        ?string $sortDirection = null
    ) {
        return $this->repository->getAll(
            $limit,
            $search,
            $sortColumn,
            $sortDirection ?? 'desc'
        );
    }

    public function getByPublicId(string $publicId): ?Youtube
    {
        $id = $this->resolveId($publicId);
        if (!$id) {
            return null;
        }

        return $this->repository->findById($id);
    }

    public function updateByPublicId(
        string $publicId,
        array $data,
        ?UploadedFile $imageFile = null,
        ?UploadedFile $videoFile = null
    ): ?Youtube {
        $video = $this->getByPublicId($publicId);
        if (!$video) {
            return null;
        }

        $videoType = strtolower(trim((string) ($data['video_type'] ?? $this->detectVideoType($video->link))));
        $updateFields = [
            'name' => trim((string) ($data['name'] ?? $video->name)),
        ];

        if ($videoType === 'local') {
            if ($videoFile instanceof UploadedFile) {
                $videoDir = public_path('uploads/youtube/videos');
                File::ensureDirectoryExists($videoDir);

                $base = Str::slug(pathinfo($videoFile->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'video';
                $videoFileName = time() . '-' . $base . '.' . $videoFile->getClientOriginalExtension();
                $videoFile->move($videoDir, $videoFileName);

                $this->deleteOldPublicFile($this->detectVideoType($video->link) === 'local' ? $video->link : null);
                $updateFields['link'] = 'uploads/youtube/videos/' . $videoFileName;
            }
        } else {
            if ($this->detectVideoType($video->link) === 'local') {
                $this->deleteOldPublicFile($video->link);
            }
            $updateFields['link'] = trim((string) ($data['link'] ?? $video->link));
        }

        if (array_key_exists('status', $data) && $data['status'] !== null && $data['status'] !== '') {
            $updateFields['status'] = filter_var($data['status'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? (bool) $data['status'];
        }

        if ($imageFile instanceof UploadedFile) {
            $thumbDir = public_path('uploads/youtube');
            File::ensureDirectoryExists($thumbDir);

            $base = Str::slug(pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'thumb';
            $fileName = time() . '-' . $base . '.' . $imageFile->getClientOriginalExtension();

            ImageResizer::store($imageFile, 'uploads/youtube', $fileName);

            $oldPath = $video->image;
            $updateFields['image'] = 'uploads/youtube/' . $fileName;
            $this->deleteOldPublicFile($oldPath);
        }

        $descriptions = [
            1 => $data['description_en'] ?? null,
            2 => $data['description_pb'] ?? null,
        ];

        return $this->repository->update($video, $updateFields, $descriptions);
    }

    public function updateStatus(string $publicId, bool $status): ?Youtube
    {
        $video = $this->getByPublicId($publicId);
        if (!$video) {
            return null;
        }

        return $this->repository->updateStatus($video, $status);
    }

    public function detectVideoType(?string $link): string
    {
        $trimmed = trim((string) ($link ?? ''));
        if ($trimmed === '') {
            return 'youtube';
        }

        if (
            str_starts_with(ltrim($trimmed, '/'), 'uploads/youtube/videos/')
            || preg_match('/\.(mp4|webm|ogg|mov|m4v)(\?.*)?$/i', $trimmed)
        ) {
            return 'local';
        }

        return 'youtube';
    }

    public function formatVideo(Youtube $video): array
    {
        $videoType = $this->detectVideoType($video->link);
        $rawLink = (string) ($video->link ?? '');

        return [
            'youtube_id'     => $video->youtube_id,
            'public_id'      => $video->public_id,
            'name'           => $video->name ?? '',
            'video_type'     => $videoType,
            'link'           => $rawLink,
            'video_url'      => $videoType === 'local' ? $this->resolveAssetUrl($rawLink) : null,
            'image'          => $video->image,
            'image_url'      => $this->resolveAssetUrl($video->image),
            'status'         => (bool) $video->status,
            'description_en' => $video->englishDescription?->message ?? '',
            'description_pb' => $video->punjabiDescription?->message ?? '',
            'created_at'     => $video->created_at,
            'updated_at'     => $video->updated_at,
        ];
    }

    private function resolveId(string $identifier): ?int
    {
        if (is_numeric($identifier) && (int) $identifier > 0) {
            return (int) $identifier;
        }

        $decoded = $this->decode($identifier);

        return ($decoded && (int) $decoded > 0) ? (int) $decoded : null;
    }

    private function resolveAssetUrl(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $clean = ltrim($path, '/');

        if (str_starts_with($clean, 'uploads/') || is_file(public_path($clean))) {
            return asset($clean);
        }

        return asset('uploads/' . $clean);
    }

    private function deleteOldPublicFile(?string $path): void
    {
        if (empty($path)) {
            return;
        }

        $clean = ltrim($path, '/');
        foreach ([public_path($clean), public_path('uploads/' . $clean)] as $candidate) {
            if (is_file($candidate)) {
                @unlink($candidate);
            }
        }
    }
}
