<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

/**
 * Biểu tượng tuỳ chỉnh cho khu vực quản trị.
 *
 * Nút đóng/mở menu bên dùng biểu tượng "khung cửa sổ có mũi tên" cho dễ hiểu:
 * khung chữ nhật tượng trưng cho cửa sổ, vạch dọc là thanh menu, mũi tên chỉ
 * hướng menu mở ra hay thu vào.
 */
class AdminIcons
{
    /**
     * Cửa sổ có mũi tên chỉ sang phải (mở menu).
     */
    public static function sidebarExpand(): HtmlString
    {
        return static::window(chevron: 'M13 9.5 15.5 12 13 14.5');
    }

    /**
     * Cửa sổ có mũi tên chỉ sang trái (đóng menu).
     */
    public static function sidebarCollapse(): HtmlString
    {
        return static::window(chevron: 'M15.5 9.5 13 12l2.5 2.5');
    }

    /**
     * Dựng khung cửa sổ kèm mũi tên.
     */
    protected static function window(string $chevron): HtmlString
    {
        return new HtmlString(
            '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"'
            . ' stroke-width="1.5" stroke="currentColor" aria-hidden="true">'
            . '<path stroke-linecap="round" stroke-linejoin="round"'
            . ' d="M3.75 5.25A1.5 1.5 0 0 1 5.25 3.75h13.5a1.5 1.5 0 0 1 1.5 1.5v13.5a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5V5.25Z" />'
            . '<path stroke-linecap="round" stroke-linejoin="round" d="M8.75 3.75v16.5" />'
            . '<path stroke-linecap="round" stroke-linejoin="round" d="' . $chevron . '" />'
            . '</svg>'
        );
    }
}
