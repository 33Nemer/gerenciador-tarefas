<?php
 
namespace App\Http\Controllers;
 
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
 
class AuthController extends Controller
{
    // ── Cadastro ─────────────────────────────────────────────
 
    public function showRegister()
    {
        return view('auth.register');
    }
 
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required'       => 'O nome é obrigatório.',
            'email.required'      => 'O e-mail é obrigatório.',
            'email.unique'        => 'Este e-mail já está cadastrado.',
            'password.required'   => 'A senha é obrigatória.',
            'password.min'        => 'A senha deve ter no mínimo 6 caracteres.',
            'password.confirmed'  => 'As senhas não conferem.',
        ]);
 
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);
 
        Auth::login($user);
 
        return redirect()->route('tasks.index')
            ->with('success', 'Bem-vindo(a), ' . $user->name . '! Conta criada com sucesso.');
    }
 
    // ── Login ─────────────────────────────────────────────────
 
    public function showLogin()
    {
        return view('auth.login');
    }
 
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'O e-mail é obrigatório.',
            'password.required' => 'A senha é obrigatória.',
        ]);
 
        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('tasks.index'))
                ->with('success', 'Login realizado com sucesso!');
        }
 
        return back()->withErrors(['email' => 'E-mail ou senha incorretos.'])->onlyInput('email');
    }
 
    // ── Logout ────────────────────────────────────────────────
 
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Você saiu do Gerenciador.');
    }
}