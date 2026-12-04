<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReportRequest;
use App\Models\Reply;
use App\Models\Thread;
use Illuminate\Http\RedirectResponse;

class ReportController extends Controller
{
    public function __invoke(StoreReportRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $reportable = match ($validated['reportable_type']) {
            'thread' => Thread::query()->findOrFail($validated['reportable_id']),
            'reply' => Reply::query()->findOrFail($validated['reportable_id']),
        };

        $report = $reportable->reports()->firstOrCreate(
            ['reporter_id' => $request->user()->getKey()],
            [
                'reason' => $validated['reason'],
                'details' => $validated['details'] ?? null,
                'status' => 'pending',
            ],
        );

        if (! $report->wasRecentlyCreated) {
            return back()->withErrors([
                'report' => 'You have already reported this content.',
            ]);
        }

        return back()->with('status', 'Report submitted for review.');
    }
}
