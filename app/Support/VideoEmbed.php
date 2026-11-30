<?php

declare(strict_types=1);

namespace App\Support;

class VideoEmbed
{
    public static function extractGoogleDriveFileId(?string $url): ?string
    {
        if (blank($url)) {
            return null;
        }

        $parts = parse_url(trim($url));

        if (! is_array($parts) || strtolower($parts['scheme'] ?? '') !== 'https') {
            return null;
        }

        $host = strtolower($parts['host'] ?? '');

        if (! in_array($host, ['drive.google.com', 'www.drive.google.com'], true)) {
            return null;
        }

        $fileId = null;
        $path = $parts['path'] ?? '';

        if (preg_match('#^/file/d/([^/]+)(?:/|$)#', $path, $matches) === 1) {
            $fileId = $matches[1];
        } elseif (in_array(rtrim($path, '/'), ['/open', '/uc'], true)) {
            parse_str($parts['query'] ?? '', $query);
            $fileId = is_string($query['id'] ?? null) ? $query['id'] : null;
        }

        if (! is_string($fileId) || preg_match('/\A[A-Za-z0-9_-]+\z/D', $fileId) !== 1) {
            return null;
        }

        return $fileId;
    }

    public static function extractYouTubeVideoId(?string $url): ?string
    {
        if (blank($url)) {
            return null;
        }

        $parts = parse_url(trim($url));

        if (! is_array($parts) || strtolower($parts['scheme'] ?? '') !== 'https') {
            return null;
        }

        $host = strtolower($parts['host'] ?? '');
        $path = $parts['path'] ?? '';
        $videoId = null;

        if (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com'], true)) {
            if (rtrim($path, '/') === '/watch') {
                parse_str($parts['query'] ?? '', $query);
                $videoId = is_string($query['v'] ?? null) ? $query['v'] : null;
            } elseif (preg_match('#^/(?:shorts|embed)/([^/]+)(?:/|$)#', $path, $matches) === 1) {
                $videoId = $matches[1];
            }
        } elseif (in_array($host, ['youtu.be', 'www.youtu.be'], true)
            && preg_match('#^/([^/]+)(?:/|$)#', $path, $matches) === 1) {
            $videoId = $matches[1];
        }

        if (! is_string($videoId) || preg_match('/\A[A-Za-z0-9_-]{11}\z/D', $videoId) !== 1) {
            return null;
        }

        return $videoId;
    }

    public static function youtubeEmbedUrl(?string $url): ?string
    {
        $videoId = self::extractYouTubeVideoId($url);

        return $videoId === null
            ? null
            : 'https://www.youtube.com/embed/'.$videoId.'?autoplay=1&mute=1&controls=0&loop=1&playlist='.$videoId.'&playsinline=1';
    }

    public static function gdriveEmbedUrl(?string $url): ?string
    {
        $fileId = self::extractGoogleDriveFileId($url);

        return $fileId === null
            ? null
            : 'https://drive.google.com/file/d/'.rawurlencode($fileId).'/preview';
    }
}
