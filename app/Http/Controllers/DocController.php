<?php

namespace App\Http\Controllers;

use App\Models\Doc;
use Illuminate\Contracts\View\View;

class DocController extends Controller
{
    /**
     * Danh sách tài liệu.
     */
    public function index(): View
    {
        $docs = Doc::published()->ordered()->get();

        return view('docs.index', [
            'docsBySection' => $docs->groupBy('section'),
        ]);
    }

    /**
     * Chi tiết tài liệu.
     */
    public function show(Doc $doc): View
    {
        abort_unless($doc->is_published, 404);

        $docs = Doc::published()->ordered()->get();
        $index = $docs->search(fn (Doc $item) => $item->is($doc));

        return view('docs.show', [
            'doc' => $doc,
            'docsBySection' => $docs->groupBy('section'),
            'previousDoc' => $index === false ? null : $docs->get($index - 1),
            'nextDoc' => $index === false ? null : $docs->get($index + 1),
        ]);
    }
}
