namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('Components.Auth.signIn');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        return back()->with('error', 'Credenciais inválidas.');
    }

    public function showRegister()
    {
        return view('Components.Auth.signUp'); // Criar página de cadastro
    }

    public function showForgot()
    {
        return view('Components.Auth.forgot'); // Criar página de recuperação de senha
    }
}
