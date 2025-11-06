<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\UserDetails;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\User;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function authenticated(Request $request, $user)
    {
        if ($user->role !== 'user') {
            Auth::logout();
            return redirect()->route('login')->with('error', 'Acesso negado. Você não possui permissão para acessar este sistema.');
        }

        return redirect()->intended($this->redirectPath());
    }
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        $user = Socialite::driver('google')->stateless()->user();
        $existingUser = User::where('email', $user->getEmail())->first();

        if ($existingUser) {
            auth()->login($existingUser);
        } else {
            $newUser = new User();
            $newUser->name = $user->getName();
            $newUser->role = 'user';
            $newUser->company_id = '1';
            $newUser->email = $user->getEmail();
            $randomPassword = Str::random(10);
            $newUser->password = bcrypt($randomPassword);
            $newUser->save();

            auth()->login($newUser);

            $user_details = New UserDetails();
            $user_details->user_id = $newUser->id;
            $user_details->save();
        }

        return redirect()->route('home');
    }

}
