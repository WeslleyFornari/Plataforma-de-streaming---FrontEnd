<?php

namespace App\Http\Controllers;

use App\Models\Podcast;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PodcastController extends Controller
{
    public function index($slug)
    {
        $podcast = Podcast::with('episodes')->where('slug', $slug)->first();
        
        if (!$podcast) {
            abort(404, 'Podcast não encontrado');
        }
        return view('pages.PodcastDetails.PodcastDetails', compact('podcast'));
    }
}
