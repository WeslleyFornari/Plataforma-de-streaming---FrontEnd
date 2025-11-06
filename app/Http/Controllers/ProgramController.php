<?php

namespace App\Http\Controllers;

use App\Models\Episode;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProgramController extends Controller
{
    public function index($slug)
    {
        $episode = Episode::where('slug', $slug)->first();
        
        if (!$episode) {
            abort(404, 'Programa não encontrado');
        }
        return view('pages.ProgramDetails.ProgramDetails', compact('episode'));
    }
    
    public function getProgramDetails($slug){
        $episode = Episode::with('video')->where('slug', $slug)->first();        
        if (!$episode) {
            abort(404, 'Programa não encontrado');
        }

        if (Auth::check()) {
            $user = Auth::user();
            if ($user->acessPermit($episode) || $user->hasActiveSignature()) {
                return view('Components.ProgramDetails.BoughtProgram.BoughtProgram', compact('episode'));
            }
        }
        return view ('Components.ProgramDetails.BuyProgram.BuyProgram', compact('episode'));
    }

    public function getProgramVideo($slug)  {
        $episode = Episode::with('video')->where('slug', $slug)->first();
        
        if (!$episode) {
            abort(404, 'Programa não encontrado');
        }
        return view('pages.ProgramDetails.video', compact('episode'));

    }
}
