<?php

namespace App\Http\Controllers;

use App\Models\Release;
use App\Support\IpHash;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class DownloadController extends Controller
{
    /**
     * Trang tải về (ứng dụng Windows và extension trình duyệt).
     */
    public function index(): View
    {
        $latestRelease = Release::latestPublished(Release::TYPE_APP);
        $latestExtension = Release::latestPublished(Release::TYPE_EXTENSION);

        $previousReleases = Release::published()
            ->ofType(Release::TYPE_APP)
            ->when($latestRelease, fn ($query) => $query->whereKeyNot($latestRelease->getKey()))
            ->orderByDesc('published_at')
            ->limit(5)
            ->get();

        return view('pages.download', [
            'latestRelease' => $latestRelease,
            'latestExtension' => $latestExtension,
            'previousReleases' => $previousReleases,
        ]);
    }

    /**
     * Trả file cài đặt ứng dụng Windows và ghi nhận lượt tải.
     */
    public function file(Request $request, string $version): Response
    {
        $release = Release::query()
            ->ofType(Release::TYPE_APP)
            ->where('version', $version)
            ->firstOrFail();

        return $this->deliver($request, $release, 'exe');
    }

    /**
     * Trả file zip extension trình duyệt và ghi nhận lượt tải.
     */
    public function extensionFile(Request $request, string $version): Response
    {
        $release = Release::query()
            ->ofType(Release::TYPE_EXTENSION)
            ->where('version', $version)
            ->firstOrFail();

        return $this->deliver($request, $release, 'zip');
    }

    /**
     * Trả file zip gói GPU (PyTorch CUDA) và ghi nhận lượt tải.
     */
    public function gpuFile(Request $request, string $version): Response
    {
        $release = Release::query()
            ->ofType(Release::TYPE_GPU)
            ->where('version', $version)
            ->firstOrFail();

        return $this->deliver($request, $release, 'zip');
    }

    private function deliver(Request $request, Release $release, string $fallbackExtension): Response
    {
        abort_unless($release->is_published && $release->published_at && $release->published_at->isPast(), 404);

        $disk = Storage::disk('local');

        abort_if(! $release->file_path || ! $disk->exists($release->file_path), 404);

        $ipHash = IpHash::make((string) $request->ip());

        $recentlyCounted = $release->downloads()
            ->where('ip_hash', $ipHash)
            ->where('created_at', '>=', now()->subMinutes(10))
            ->exists();

        if (! $recentlyCounted) {
            $release->downloads()->create([
                'source' => $request->query('src') === 'app' ? 'app' : 'web',
                'ip_hash' => $ipHash,
                'user_agent' => mb_substr((string) $request->userAgent(), 0, 255),
            ]);
        }

        // Trang tĩnh: Apache/webserver tự trả file văn bản tĩnh kèm Content-Length,
        // Range và không bị timeout PHP khi người dùng tải lâu.
        $staticName = basename((string) $release->file_path);
        $staticFile = public_path('downloads'.DIRECTORY_SEPARATOR.$staticName);
        if ($staticName !== '' && is_file($staticFile)) {
            $versionTag = substr((string) ($release->sha256 ?: ''), 0, 12);
            $staticUrl = url('/downloads/'.rawurlencode($staticName));
            if ($versionTag !== '') {
                $staticUrl .= '?v='.$versionTag;
            }

            return redirect()->away($staticUrl);
        }

        $extension = pathinfo($release->file_path, PATHINFO_EXTENSION) ?: $fallbackExtension;
        $filename = match ($release->type) {
            Release::TYPE_EXTENSION => "TroLyVvc-extension-{$release->version}.{$extension}",
            Release::TYPE_GPU => "TroLyVvc-gpu-cuda128-{$release->version}.{$extension}",
            default => "TroLyVvc-{$release->version}.{$extension}",
        };

        return response()->download($disk->path($release->file_path), $filename);
    }
}
