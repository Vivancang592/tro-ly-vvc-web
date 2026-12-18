<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Release;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;

class VersionController extends Controller
{
    /**
     * Thông tin bản phát hành mới nhất cho ứng dụng.
     */
    public function show(): JsonResponse
    {
        $release = Release::latestPublished();

        if (! $release) {
            return response()
                ->json(['message' => 'Chưa có phiên bản.'], 404)
                ->header('Cache-Control', 'public, max-age=300')
                ->header('Access-Control-Allow-Origin', '*');
        }

        return response()
            ->json([
                'version' => $release->version,
                'title' => $release->title,
                'notes' => $release->notes,
                'download_url' => url('/tai/'.$release->version).'?src=app',
                'size_bytes' => (int) $release->file_size,
                'sha256' => $release->sha256,
                'min_os' => $release->min_os,
                'min_version' => Setting::get('min_supported_version') ?: null,
                'published_at' => $release->published_at?->toIso8601String(),
            ])
            ->header('Cache-Control', 'public, max-age=300')
            ->header('Access-Control-Allow-Origin', '*');
    }

    /**
     * Thông tin gói GPU (PyTorch CUDA) mới nhất cho trang Tạo giọng đọc.
     */
    public function gpu(): JsonResponse
    {
        $release = Release::latestPublished(Release::TYPE_GPU);

        if (! $release) {
            return response()
                ->json(['message' => 'Chưa có gói GPU.'], 404)
                ->header('Cache-Control', 'public, max-age=300')
                ->header('Access-Control-Allow-Origin', '*');
        }

        return response()
            ->json([
                'version' => $release->version,
                'title' => $release->title,
                'notes' => $release->notes,
                'download_url' => url('/tai-goi-gpu/'.$release->version).'?src=app',
                'size_bytes' => (int) $release->file_size,
                'sha256' => $release->sha256,
                'published_at' => $release->published_at?->toIso8601String(),
            ])
            ->header('Cache-Control', 'public, max-age=300')
            ->header('Access-Control-Allow-Origin', '*');
    }

    /**
     * Thông tin phiên bản extension trình duyệt mới nhất.
     */
    public function extension(): JsonResponse
    {
        $release = Release::latestPublished(Release::TYPE_EXTENSION);

        if (! $release) {
            return response()
                ->json(['message' => 'Chưa có extension.'], 404)
                ->header('Cache-Control', 'public, max-age=300')
                ->header('Access-Control-Allow-Origin', '*');
        }

        return response()
            ->json([
                'version' => $release->version,
                'title' => $release->title,
                'notes' => $release->notes,
                'download_url' => url('/tai-extension/'.$release->version).'?src=app',
                'size_bytes' => (int) $release->file_size,
                'sha256' => $release->sha256,
                'min_browser' => $release->min_os ?: 'Chrome/Edge 116+',
                'published_at' => $release->published_at?->toIso8601String(),
            ])
            ->header('Cache-Control', 'public, max-age=300')
            ->header('Access-Control-Allow-Origin', '*');
    }
}
