<?php

namespace App\Http\Controllers;

use App\Http\Requests\CastVoteRequest;
use App\Models\Thread;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class ThreadVoteController extends Controller
{
    public function store(CastVoteRequest $request, Thread $thread): JsonResponse|RedirectResponse
    {
        $voteType = (int) $request->validated('vote_type');
        $existingVote = $request->user()->threadVotes()
            ->where('thread_id', $thread->getKey())
            ->first();

        if ($existingVote && (int) $existingVote->vote_type === $voteType) {
            $existingVote->delete();
            $userVote = null;
        } else {
            $request->user()->threadVotes()->updateOrCreate(
                ['thread_id' => $thread->getKey()],
                ['vote_type' => $voteType],
            );
            $userVote = $voteType;
        }

        $score = max(0, (int) $thread->votes()->sum('vote_type'));
        $message = $userVote === null ? 'Vote removed.' : 'Vote saved.';

        if ($request->expectsJson()) {
            return response()->json([
                'score' => $score,
                'user_vote' => $userVote,
                'message' => $message,
            ]);
        }

        return back()->with('status', $message);
    }
}
