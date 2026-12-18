<?php

namespace App\Http\Controllers;

use App\Models\Doc;
use Illuminate\Contracts\View\View;

class DocController extends Controller
{
    /**
     * Thứ tự nhóm tài liệu hiển thị: Bắt đầu → Sử dụng → Hỗ trợ (nhóm khác ở cuối).
     *
     * @var array<string, int>
     */
    private const SECTION_ORDER = [
        'Bắt đầu' => 1,
        'Sử dụng' => 2,
        'Hỗ trợ' => 3,
    ];

    /**
     * Danh sách tài liệu đã sắp xếp theo nhóm mong muốn rồi theo sort_order.
     *
     * @return \Illuminate\Support\Collection<int, Doc>
     */
    private function orderedDocs()
    {
        return Doc::published()
            ->ordered()
            ->get()
            ->sortBy(function (Doc $doc): string {
                $sectionOrder = self::SECTION_ORDER[$doc->section] ?? 99;

                return sprintf('%03d-%05d-%010d', $sectionOrder, $doc->sort_order, $doc->id);
            })
            ->values();
    }

    /**
     * Danh sách tài liệu.
     */
    public function index(): View
    {
        $docs = $this->orderedDocs();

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

        $docs = $this->orderedDocs();
        $index = $docs->search(fn (Doc $item) => $item->is($doc));

        return view('docs.show', [
            'doc' => $doc,
            'docsBySection' => $docs->groupBy('section'),
            'previousDoc' => $index === false ? null : $docs->get($index - 1),
            'nextDoc' => $index === false ? null : $docs->get($index + 1),
        ]);
    }
}
