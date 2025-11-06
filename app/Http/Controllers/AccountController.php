<?php

namespace App\Http\Controllers;

use App\Http\Requests\AlterPasswordRequest;
use App\Mail\alter_password;
use App\Mail\Alter_Password as MailAlter_Password;
use App\Mail\AlterPassword;
use App\Models\Episode;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserDetails;
use App\Models\VideoProgress;
use Auth;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AccountController extends Controller
{
    public function profile()
    {
        $user = Auth::user();
        return view('pages.MyAccount.Profile.Profile', compact('user'));
    }
    public function my_purchases()
    {
        $purchases = Transaction::where('user_id', Auth::id())->where('status', 'completed')->get();
        return view('pages.MyAccount.MyPurchases.MyPurchases', compact('purchases'));
    }
    public function alter_password()
    {
        return view('pages.MyAccount.AlterPassword.AlterPassword');
    }
    public function history()
    {
        $videosWatched = VideoProgress::where('user_id', Auth::id())->get();
        return view('pages.MyAccount.History.History', compact('videosWatched'));
    }

    public function update(Request $request)
    {
        $data = $request->except('_token'); //dd($data);
        $user = User::find(Auth::user()->id);

        if ($user->email != $data['email']) {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
            ]);
        } else {
            $request->validate([
                'name' => 'required|string|max:255',
            ]);
        }

        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'document' => $data['document'],
            'mobile_phone' => $data['mobile_phone']
        ]);

        $user_details = UserDetails::where('user_id', $user->id)->first();

        $user_details->update([
            'date_of_birth' => $data['date_of_birth'] ?? null,
            'gender' => $data['gender'] ?? null,
            'city' => $data['city'] ?? null,
            'state' => $data['state'] ?? null,
            'country' => $data['country'] ?? null,
            'language' => $data['language'] ?? null,
            'timezone' => $data['timezone'] ?? null,
        ]);
        return response()->json(['status' => 'ok']);
    }

    public function updatePassword(AlterPasswordRequest $request)
    {
        $request->validate([
            'actual_password' => 'required|string',
            'confirm_new_password' => 'required|string|min:8',
        ]);

        if (!Hash::check($request->actual_password, Auth::user()->password)) {

            return response()->json([
                'errors' => [
                    'actual_password' => ['A senha atual está incorreta.'],
                ],
            ], 422);
        }
        if ($request->new_password !== $request->confirm_new_password) {
            return response()->json([
                'errors' => [
                    'confirm_new_password' => ['A confirmação da nova senha não corresponde.'],
                ],
            ], 422);
        }

        Auth::user()->update([
            'password' => Hash::make($request->new_password),
        ]);

        //ENvio de Email
        $cliente = Auth::user();
        Mail::to($cliente->email)->send(
            (new AlterPassword)->with(['clienteName' => $cliente->name])
        );

        return response()->json(['success' => 'Senha alterada com sucesso.']);
    }

    public function delete(Request $request)
    {
        $request->validate([
            'password' => 'required|string|min:8',
        ]);

        if (!Hash::check($request->password, Auth::user()->password)) {
            return response()->json(['error' => 'senha_incorreta'], 400);
        }

        $user = Auth::user();

        $user->update([
            'name' => 'usuário deletado',
            'email' => 'usuário deletado',
            'password' => Hash::make('usuário deletado'),

        ]);

        $user_details = UserDetails::where('user_id', $user->id)->first();

        $user_details->update([
            'date_of_birth' => null,
            'gender' => null,
            'city' => null,
            'state' => null,
            'country' => null,
            'language' => null,
            'timezone' => null,
        ]);

        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();


        return response()->json(['success' => 'Senha alterada com sucesso.']);
    }
}
