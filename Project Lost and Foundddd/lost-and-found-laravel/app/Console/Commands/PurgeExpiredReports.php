<?php

namespace App\Console\Commands;

use App\Models\Report;
use App\Models\ReportHistory;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class PurgeExpiredReports extends Command
{
    protected $signature = 'reports:purge-expired';
    protected $description = 'Delete expired Lost and Found reports and their photos';

    public function handle(): int
    {
        $expired = Report::where('expires_at', '<=', now())->get();

        foreach ($expired as $report) {
            ReportHistory::create([
                'report_id' => null,
                'report_code' => 'LF-' . str_pad((string) $report->id, 6, '0', STR_PAD_LEFT),
                'action' => 'AUTO_DELETED',
                'old_status' => $report->status,
                'description' => 'Laporan dihapus otomatis karena melewati masa penyimpanan.',
            ]);

            Storage::disk('public')->delete($report->photo_path);
            $report->delete();
        }

        $this->info("Deleted {$expired->count()} expired report(s).");
        return self::SUCCESS;
    }
}
