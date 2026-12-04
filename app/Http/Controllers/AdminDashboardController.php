<?php

namespace App\Http\Controllers;

use App\Models\Reply;
use App\Models\Report;
use App\Models\Thread;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        $statistics = [
            'users' => User::query()->count(),
            'threads' => Thread::query()->count(),
            'replies' => Reply::query()->count(),
            'reports' => Report::query()->count(),
        ];
        $recentThreads = Thread::query()->with(['user', 'category'])->latest()->limit(5)->get();
        $recentReplies = Reply::query()->with(['user', 'thread.category'])->latest()->limit(5)->get();

        return view('admin.dashboard', compact('statistics', 'recentThreads', 'recentReplies'));
    }
}
