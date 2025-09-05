<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\Usuario;

class AuthController extends Controller{
    /**
     * Lista de middlewares associados a este controller.
     * Aplica 'auth' em todas as rotas exceto a 'login'.
     */
    protected array $middleware = [
        ['auth', ['except' => ['login','votacao','get.login','post.login']]]
    ];

    protected $username = 'email';
    protected $password = 'senha';

    /**
     * Processa o login do usuário.
     */
    public function login(Request $request): RedirectResponse {
        $credentials = $request->only(['email', 'senha']);

        $validator = $this->validator($credentials);

        if (!$validator->fails()) {
            $user = Usuario::where('email', $request->email)->first();

            if ($user !== null && Hash::check($request->senha, $user->senha)) {
                Auth::login($user, false);
                $request->session()->regenerate();

                // Redireciona para a dashboard do admin após login bem-sucedido
                return redirect()->route('dashboard')->with('sucesso', 'Login efetuado com sucesso!');
            }

            $validator->errors()->add('erro-autenticacao', 'Login e/ou senha informados estão errados.');
        }

        return redirect()->route('get.login')
            ->withErrors($validator)
            ->withInput();
    }

    /**
     * Realiza logout do usuário logado.
     */
    public function sair(Request $request): RedirectResponse{
        Session::flush();

            Auth::logout();

            Session::invalidate();
            Session::regenerateToken();

        return redirect()->route('get.login');
    }

    /**
     * Método opcional para futuros guard customizados.
     */
    public function refresh():Usuario{
        return $this->guard()->user(); // ou qualquer lógica com o guard
    }

    /**
     * Retorna o guard padrão do Laravel.
     */
    protected function guard(): StatefulGuard{
        return Auth::guard(); // Usa o guard padrão
    }

    /**
     * Valida os dados de entrada do formulário de login.
     */
    protected function validator(array $data){
        return Validator::make($data,
        rules: [
            'email' => ['required', 'email'],
            'senha' => ['required', 'min:4']
        ],
        messages: [
            'email.email' => 'Formato inválido',
            'email.required' => 'Necessário digitar o login',
            'senha.min' => 'Tamanho inválido',
            'senha.required' => 'Necessário informar a senha'
        ]);
    }
}
