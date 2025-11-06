<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Podcast;
use Illuminate\Http\Request;

class HomeController extends Controller
{

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $banners = Banner::where('company_id', 1)
            ->where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('valid_until')
                    ->orWhere('valid_until', '>=', now());
            })
            ->get();
        $podcasts = Podcast::with(['episodes.mediaDesktop'])
            ->where('company_id', 1)
            ->where('status', 'active')
            ->has('episodes')
            ->get();

        return view('pages.index', compact('banners', 'podcasts'));
    }
}
