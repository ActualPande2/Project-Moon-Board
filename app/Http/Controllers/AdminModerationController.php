<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateReportStatusRequest;
use App\Models\Category;
use App\Models\Reply;
use App\Models\Report;
use App\Models\Thread;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminModerationController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()->orderBy('name')->get();
        $queue = (string) $request->query('queue', 'reported');
        $selectedCategory = ctype_digit($queue) ? $categories->firstWhere('id', (int) $queue) : null;

        if (! in_array($queue, ['reported', 'resolved', 'discussions'], true) && ! $selectedCategory) {
            $queue = 'reported';
        }

        $reports = collect();
        $threads = collect();

        if ($queue === 'discussions') {
            $threads = Thread::query()
                ->with(['user', 'category'])
                ->latest()
                ->paginate(15, ['*'], 'threads');
        } else {
            $reportsQuery = Report::query()
                ->with([
                    'reporter',
                    'reportable' => function (MorphTo $morphTo): void {
                        $morphTo->morphWith([
                            Thread::class => ['user', 'category'],
                            Reply::class => ['user', 'thread.category'],
                        ]);
                    },
                ])
                ->latest();

            if ($queue === 'resolved') {
                $reportsQuery->where('status', '!=', 'pending');
            } else {
                $reportsQuery->where('status', 'pending');
            }

            if ($selectedCategory) {
                $reportsQuery->whereHasMorph(
                    'reportable',
                    [Thread::class, Reply::class],
                    function (Builder $query, string $type) use ($selectedCategory): void {
                        if ($type === Thread::class) {
                            $query->where('category_id', $selectedCategory->getKey());

                            return;
                        }

                        $query->whereHas('thread', function (Builder $threadQuery) use ($selectedCategory): void {
                            $threadQuery->where('category_id', $selectedCategory->getKey());
                        });
                    },
                );
            }

            $reports = $reportsQuery->paginate(15, ['*'], 'reports');
        }

        return view('admin.moderation', compact('categories', 'queue', 'selectedCategory', 'reports', 'threads'));
    }

    public function destroyThread(Thread $thread): RedirectResponse
    {
        $this->authorize('delete-thread', $thread);
        $thread->forceDelete();

        return redirect()->route('admin.moderation.index')->with('status', 'Discussion removed.');
    }

    public function destroyReply(Reply $reply): RedirectResponse
    {
        $this->authorize('delete-reply', $reply);
        $reply->delete();

        return redirect()->route('admin.moderation.index')->with('status', 'Reply removed.');
    }

    public function updateReportStatus(UpdateReportStatusRequest $request, Report $report): RedirectResponse
    {
        $report->status = $request->validated('status');
        $report->save();

        return back()->with('status', 'Report status updated.');
    }

    public function approveReport(Report $report): RedirectResponse
    {
        $this->authorize('manage-moderation');
        abort_unless($report->status === 'pending', 404);

        $report->load('reportable');
        $reportable = $report->reportable;

        if ($reportable instanceof Thread || $reportable instanceof Reply) {
            $this->authorize('delete-'.($reportable instanceof Thread ? 'thread' : 'reply'), $reportable);
            $reportable->reports()->where('status', 'pending')->update(['status' => 'approved']);
        } else {
            $report->status = 'approved';
            $report->save();
        }

        return back()->with('status', 'Content approved and the report resolved.');
    }

    public function removeReportedContent(Report $report): RedirectResponse
    {
        $this->authorize('manage-moderation');
        abort_unless($report->status === 'pending', 404);

        $report->load('reportable');
        $reportable = $report->reportable;

        if ($reportable instanceof Thread) {
            $this->authorize('delete-thread', $reportable);
            $replyIds = $reportable->replies()->withTrashed()->select('id');

            Report::query()
                ->where('status', 'pending')
                ->where(function (Builder $query) use ($reportable, $replyIds): void {
                    $query->where(function (Builder $threadReports) use ($reportable): void {
                        $threadReports->where('reportable_type', Thread::class)
                            ->where('reportable_id', $reportable->getKey());
                    })->orWhere(function (Builder $replyReports) use ($replyIds): void {
                        $replyReports->where('reportable_type', Reply::class)
                            ->whereIn('reportable_id', $replyIds);
                    });
                })
                ->update(['status' => 'removed']);

            $reportable->forceDelete();
        } elseif ($reportable instanceof Reply) {
            $this->authorize('delete-reply', $reportable);
            $reportable->reports()->where('status', 'pending')->update(['status' => 'removed']);
            $reportable->delete();
        } else {
            $report->status = 'removed';
            $report->save();
        }

        return back()->with('status', 'Reported content removed and the report resolved.');
    }
}
