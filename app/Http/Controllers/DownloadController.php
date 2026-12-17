<?php

namespace App\Http\Controllers;

use App\Models\Release;
use App\Support\IpHash;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DownloadController extends Controller
{
    /**
     * Trang tải về.
     */
    public function index(): View
    {
        $latestRelease = Release::latestPublished();

        $previousReleases = Release::published()
            ->when($latestRelease, fn ($query) => $query->whereKeyNot($latestRelease->getKey()))
            ->orderByDesc('published_at')
            ->limit(5)
            ->get();

        return view('pages.download', [
            'latestRelease' => $latestRelease,
            'previousReleases' => $previousReleases,
        ]);
    }

    /**
     * Trả file cài đặt và ghi nhận lượt tải.
     */
    public function file(Request $request, Release $release): BinaryFileResponse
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

        $extension = pathinfo($release->file_path, PATHINFO_EXTENSION) ?: 'exe';

        return response()->download(
            $disk->path($release->file_path),
            "TroLyVvc-{$release->version}.{$extension}"
        );
    }
}
