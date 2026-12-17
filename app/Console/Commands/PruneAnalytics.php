<?php

namespace App\Console\Commands;

use App\Models\Click;
use App\Models\Download;
use Illuminate\Console\Command;

class PruneAnalytics extends Command
{
    protected $signature = 'analytics:prune {--days=180 : Số ngày dữ liệu được giữ lại}';

    protected $description = 'Xóa lượt tải và lượt bấm liên kết cũ hơn số ngày chỉ định';

    public function handle(): int
    {
        $days = max(1, (int) $this->option('days'));
        $cutoff = now()->subDays($days);

        $downloads = Download::query()->where('created_at', '<', $cutoff)->delete();
        $clicks = Click::query()->where('created_at', '<', $cutoff)->delete();

        $this->info("Đã xóa {$downloads} lượt tải và {$clicks} lượt bấm cũ hơn {$days} ngày.");

        return self::SUCCESS;
    }
}
