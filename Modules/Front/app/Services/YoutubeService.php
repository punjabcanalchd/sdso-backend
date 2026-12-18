<?php

namespace Modules\Front\Services;

use App\Models\Youtube;

class YoutubeService
{
    /**
     * Get the active video section item localized for the requested language.
     */
    public function getActiveVideo(int $languageId = 1): ?array
    {
        $video = Youtube::with(['descriptions'])
            ->where('status', true)
            ->orderBy('youtube_id', 'desc')
            ->first();

        if (!$video) {
            return null;
        }

        $primary = $video->descriptions->firstWhere('language_id', $languageId);
        $fallback = $video->descriptions->firstWhere('language_id', 1) ?? $video->descriptions->first();
        $rawLink = trim((string) ($video->link ?? ''));
        $isLocal = $this->isLocalVideo($rawLink);
        $resolvedLink = $isLocal ? ($this->resolveAssetUrl($rawLink) ?? '') : $this->normalizeLink($rawLink);

        return [
            'youtube_id'  => $video->youtube_id,
            'public_id'   => $video->public_id,
            'name'        => $video->name ?? '',
            'video_type'  => $isLocal ? 'local' : 'youtube',
            'link'        => $resolvedLink,
            'video_url'   => $isLocal ? $resolvedLink : null,
            'embed_url'   => $isLocal ? null : $this->toYoutubeEmbedUrl($resolvedLink),
            'image_url'   => $this->resolveAssetUrl($video->image),
            'description' => $primary?->message ?: ($fallback?->message ?? ''),
        ];
    }

    private function isLocalVideo(string $link): bool
    {
        if ($link === '') {
            return false;
        }

        return str_starts_with(ltrim($link, '/'), 'uploads/youtube/videos/')
            || (bool) preg_match('/\.(mp4|webm|ogg|mov|m4v)(\?.*)?$/i', $link);
    }

    private function normalizeLink(string $link): string
    {
        $trimmed = trim($link);
        if ($trimmed === '') {
            return '';
        }

        if (preg_match('/^https?:\/\//i', $trimmed)) {
            return $trimmed;
        }

        return 'https://' . ltrim($trimmed, '/');
    }

    private function toYoutubeEmbedUrl(string $url): ?string
    {
        if ($url === '') {
            return null;
        }

        if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/i', $url, $m)) {
            return 'https://www.youtube.com/embed/' . $m[1];
        }

        return null;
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
}
