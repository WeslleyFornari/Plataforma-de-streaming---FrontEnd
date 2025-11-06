<?php

namespace App\Http\Controllers;

use App\Models\VideoProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VideoProgressController extends Controller
{
    public function getProgress($episodeId)
    {
        $progress = VideoProgress::where('episode_id', $episodeId)
            ->where('user_id', Auth::id())
            ->first();

        return response()->json([
            'progress' => $progress ? $progress->progress : 0
        ]);
    }

    public function saveProgress(Request $request)
    {
        $request->validate([
            'episode_id' => 'required|exists:episodes,id',
            'progress' => 'required|integer',
        ]);

        $currentProgress = VideoProgress::where('user_id', Auth::id())
            ->where('episode_id', $request->episode_id)
            ->value('progress');

        if (is_null($currentProgress) || $request->progress > $currentProgress) {
            VideoProgress::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'episode_id' => $request->episode_id,
                ],
                [
                    'progress' => $request->progress,
                ]
            );
        }

        return response()->json(['message' => 'Progress saved successfully']);
    }
    
    public function resetProgress($episodeId)
    {
        $progress = VideoProgress::where('episode_id', $episodeId)
            ->where('user_id', Auth::id())
            ->first();

        if ($progress) {
            $progress->update(['progress' => 0]);
        }

        return response()->json(['message' => 'Progress reset successfully']);
    }
}
