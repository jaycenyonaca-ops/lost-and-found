<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\ReportHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Report::latest();

        if ($request->filled('status') && in_array($request->status, ['OPENED', 'RESOLVED'])) {
            $query->where('status', $request->status);
        }
        if ($request->filled('type') && in_array($request->type, ['LOST', 'FOUND'])) {
            $query->where('type', $request->type);
        }

        $reports = $query->paginate(15)->withQueryString();
        return view('admin.reports.index', compact('reports'));
    }

    public function show(Report $report)
    {
        return view('admin.reports.show', compact('report'));
    }

    public function updateStatus(Request $request, Report $report)
    {
        $data = $request->validate(['status' => ['required', 'in:OPENED,RESOLVED']]);

        if ($report->status === $data['status']) {
            return back()->with('success', 'Status laporan tidak berubah.');
        }

        $oldStatus = $report->status;
        $report->status = $data['status'];

        if ($data['status'] === Report::STATUS_RESOLVED) {
            $report->resolved_at = now();
            $report->expires_at = now()->addDays(2);
        } else {
            $report->resolved_at = null;
            $report->expires_at = now()->addDays(3);
        }

        $report->save();

        ReportHistory::create([
            'report_id' => $report->id,
            'report_code' => 'LF-' . str_pad((string) $report->id, 6, '0', STR_PAD_LEFT),
            'action' => 'STATUS_CHANGED',
            'old_status' => $oldStatus,
            'new_status' => $report->status,
            'admin_email' => session('admin_email'),
            'description' => 'Status laporan diperbarui oleh admin.',
        ]);

        return back()->with('success', 'Status laporan berhasil diperbarui.');
    }

    public function destroy(Report $report)
    {
        ReportHistory::create([
            'report_id' => null,
            'report_code' => 'LF-' . str_pad((string) $report->id, 6, '0', STR_PAD_LEFT),
            'action' => 'MANUALLY_DELETED',
            'old_status' => $report->status,
            'admin_email' => session('admin_email'),
            'description' => 'Laporan dihapus manual oleh admin.',
        ]);

        Storage::disk('public')->delete($report->photo_path);
        $report->delete();

        return redirect()->route('admin.reports.index')->with('success', 'Laporan berhasil dihapus.');
    }
}
