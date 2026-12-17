<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Tự dọn lượt tải / lượt bấm quá 180 ngày mỗi ngày một lần (khớp chính sách riêng tư).
Schedule::command('analytics:prune')->daily();
