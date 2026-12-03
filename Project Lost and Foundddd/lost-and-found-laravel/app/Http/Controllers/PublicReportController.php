<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ReportHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PublicReportController extends Controller
{
    public function index()
    {
        $reports = Report::where('status', Report::STATUS_OPENED)
            ->latest()->take(6)->get();

        $stats = [
            'opened' => Report::where('status', Report::STATUS_OPENED)->count(),
            'resolved' => Report::where('status', Report::STATUS_RESOLVED)->count(),
        ];

        return view('public.home', compact('reports', 'stats'));
    }

    public function create()
    {
        return view('public.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:LOST,FOUND'],
            'reporter_name' => ['required', 'string', 'max:120'],
            'npm' => ['required', 'string', 'max:40'],
            'whatsapp' => ['required', 'string', 'max:25'],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'description' => ['required', 'string', 'max:3000'],
            'location' => ['required', 'string', 'max:180'],
            'occurred_at' => ['nullable', 'date', 'before_or_equal:today'],
        ]);

        $photoPath = $request->file('photo')->store('reports', 'public');

        $report = Report::create([
            ...collect($validated)->except('photo')->all(),
            'photo_path' => $photoPath,
            'status' => Report::STATUS_OPENED,
            'expires_at' => now()->addDays(3),
        ]);

        ReportHistory::create([
            'report_id' => $report->id,
            'report_code' => 'LF-' . str_pad((string) $report->id, 6, '0', STR_PAD_LEFT),
            'action' => 'CREATED',
            'new_status' => Report::STATUS_OPENED,
            'description' => 'Laporan baru dibuat oleh mahasiswa.',
        ]);

        return redirect()->route('reports.show', $report)
            ->with('success', 'Laporan berhasil dikirim. Simpan halaman ini untuk memantau status laporan.');
    }

    public function listing(Request $request)
    {
        $query = Report::query()->latest();

        if ($request->filled('type') && in_array($request->type, ['LOST', 'FOUND'])) {
            $query->where('type', $request->type);
        }
        if ($request->filled('q')) {
            $term = $request->q;
            $query->where(fn ($q) => $q->where('description', 'like', "%{$term}%")
                ->orWhere('location', 'like', "%{$term}%"));
        }

        $reports = $query->paginate(9)->withQueryString();
        return view('public.listing', compact('reports'));
    }

    public function show(Report $report)
    {
        // Deliberately do not expose reporter name, NPM, or WhatsApp publicly.
        return view('public.show', compact('report'));
    }
}
