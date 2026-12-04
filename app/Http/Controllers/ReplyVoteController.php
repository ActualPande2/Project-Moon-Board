<?php

namespace App\Http\Controllers;

use App\Http\Requests\CastVoteRequest;
use App\Models\Reply;
use App\Models\Thread;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class ReplyVoteController extends Controller
{
    public function store(CastVoteRequest $request, Thread $thread, Reply $reply): JsonResponse|RedirectResponse
    {
        abort_unless((int) $reply->thread_id === (int) $thread->getKey(), 404);

        $voteType = (int) $request->validated('vote_type');
        $existingVote = $request->user()->replyVotes()
            ->where('reply_id', $reply->getKey())
            ->first();

        if ($existingVote && (int) $existingVote->vote_type === $voteType) {
            $existingVote->delete();
            $userVote = null;
        } else {
            $request->user()->replyVotes()->updateOrCreate(
                ['reply_id' => $reply->getKey()],
                ['vote_type' => $voteType],
            );
            $userVote = $voteType;
        }

        $score = max(0, (int) $reply->votes()->sum('vote_type'));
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
