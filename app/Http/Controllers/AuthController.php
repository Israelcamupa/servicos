<?php

// ================================================
// CONTROLADOR DE AUTENTICAÇÃO
// ================================================

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\RecuperacaoLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // ================================================
    // EXIBIR FORMULÁRIO DE LOGIN
    // ================================================
    public function showLogin()
    {
        // Se já estiver logado, redireciona para dashboard
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        
        // Retornar view de login
        return view('auth.login');
    }

    // ================================================
    // PROCESSAR LOGIN
    // ================================================
    public function login(Request $request)
    {
        // Validar dados do formulário
        $credentials = $request->validate([
            'email' => 'required|email',
            'senha' => 'required',
        ]);

        // Tentar autenticar
        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['senha']])) {
            // Verificar se usuário está ativo
            if (Auth::user()->ativo) {
                // Regenerar sessão para segurança
                $request->session()->regenerate();
                
                // Redirecionar para dashboard
                return redirect()->intended(route('dashboard'));
            } else {
                // Usuário inativo
                Auth::logout();
                return back()->withErrors(['email' => 'Conta desativada. Contate o administrador.']);
            }
        }

        // Falha na autenticação
        return back()->withErrors([
            'email' => 'Email ou senha incorretos.',
        ])->onlyInput('email');
    }

    // ================================================
    // EXIBIR FORMULÁRIO DE CADASTRO
    // ================================================
    public function showRegistro()
    {
        return view('auth.registro');
    }

    // ================================================
    // PROCESSAR CADASTRO
    // ================================================
    public function registro(Request $request)
    {
        // Validar dados
        $validated = $request->validate([
            'nome' => 'required|string|max:100',
            'sobrenome' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'telefone' => 'nullable|string|max:20',
            'senha' => 'required|min:8|confirmed',
        ]);

        // Criar usuário
        $user = User::create([
            'name' => $validated['nome'] . ' ' . $validated['sobrenome'],
            'email' => $validated['email'],
            'telefone' => $validated['telefone'],
            'password' => Hash::make($validated['senha']),
            'ativo' => true,
        ]);

        // Logar automaticamente após cadastro
        Auth::login($user);

        // Redirecionar para dashboard
        return redirect()->route('dashboard')->with('success', 'Conta criada com sucesso!');
    }

    // ================================================
    // PROCESSAR LOGOUT
    // ================================================
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    // ================================================
    // SOLICITAR RECUPERAÇÃO DE SENHA
    // ================================================
    public function showRecuperacao()
    {
        return view('auth.recuperacao');
    }

    public function enviarRecuperacao(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->where('ativo', true)->first();

        if ($user) {
            // Gerar token
            $token = Str::random(64);
            $user->token_recuperacao = hash('sha256', $token);
            $user->token_expiracao = now()->addHour();
            $user->save();

            // Log da solicitação
            RecuperacaoLog::create([
                'user_id' => $user->id,
                'email_enviado' => $user->email,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            // Enviar email (simulado ou real)
            // Mail::to($user->email)->send(new ResetPasswordMail($token));
            
            return back()->with('success', 'Se o email existir, você receberá as instruções.');
        }

        return back()->with('success', 'Se o email existir, você receberá as instruções.');
    }
}